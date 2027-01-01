<?php

namespace App\Http\Controllers;

use App\Models\Batch;
use App\Models\CourseMaterial;
use App\Models\CourseSession;
use App\Models\Order;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LearningDocumentController extends Controller
{
    public function invoice(Request $request, Order $order): View
    {
        abort_unless($order->user_id === $request->user()->id || $request->user()->hasRole('admin', 'operator'), 403);

        return view('components.learning-document', [
            'title' => 'Invoice '.$order->reference(),
            'details' => ['Peserta' => $order->user->name, 'Program' => $order->course_name, 'Batch' => $order->batch_name,
                'Tanggal pesanan' => $order->created_at->format('d/m/Y'), 'Total' => 'Rp '.number_format($order->amount, 0, ',', '.'),
                'Status' => $order->statusLabel(), 'Tanggal lunas' => $order->paid_at?->format('d/m/Y H:i') ?? '—'],
        ]);
    }

    public function certificate(Request $request, Batch $batch): View
    {
        abort_unless($batch->status === 'completed' && $request->user()->enrolledBatches()->whereKey($batch->id)->exists(), 403);

        return view('components.learning-document', ['title' => 'Sertifikat Penyelesaian Kelas', 'details' => [
            'Diberikan kepada' => $request->user()->name, 'Program' => $batch->course->name, 'Batch' => $batch->name,
            'Periode' => $batch->formattedPeriod(), 'Pengajar' => $batch->teacher?->name ?? '—',
            'Nomor sertifikat' => 'KJ-'.$batch->id.'-'.$request->user()->id,
        ]]);
    }

    public function transcript(Request $request): View
    {
        $batches = $request->user()->enrolledBatches()->where('batches.status', 'completed')->with('course')
            ->withCount(['sessions as finished' => fn ($q) => $q->where('status', 'completed'),
                'attendances as present' => fn ($q) => $q->where('user_id', $request->user()->id)->where('status', 'hadir')])->get();
        $details = ['Peserta' => $request->user()->name];
        foreach ($batches as $batch) {
            $details[$batch->course->name.' · '.$batch->name.' (#'.$batch->id.')'] = $batch->finished.' sesi selesai · '.$batch->present.' presensi hadir · nilai akhir: '.($batch->pivot->final_score ?? 'Belum dinilai');
        }

        return view('components.learning-document', ['title' => 'Rekap belajar', 'details' => $details]);
    }

    public function material(Request $request, CourseMaterial $material): StreamedResponse
    {
        $user = $request->user();
        $hasParticipantAccess = $material->status === 'approved' && (
            ($material->batch_id && $user->enrolledBatches()->whereKey($material->batch_id)->exists())
            || ($material->course_id && $user->enrolledBatches()->where('batches.course_id', $material->course_id)->exists())
        );
        $hasTeacherAccess = $user->hasRole('teacher') && (
            $material->teacher_id === $user->id
            || ($material->course_id && Batch::where('teacher_id', $user->id)->where('course_id', $material->course_id)->exists())
        );
        abort_unless($user->hasRole('operator', 'admin') || $hasTeacherAccess || $hasParticipantAccess, 403);
        abort_unless($material->file_path && Storage::disk('local')->exists($material->file_path), 404);

        return Storage::disk('local')->download($material->file_path, $material->file_name);
    }

    public function archive(Request $request, Batch $batch): BinaryFileResponse
    {
        abort_unless($request->user()->enrolledBatches()->whereKey($batch->id)->exists(), 403);
        $files = CourseMaterial::query()
            ->where('status', 'approved')
            ->where(function ($query) use ($batch) {
                $query->where('batch_id', $batch->id)
                    ->orWhere(function ($classQuery) use ($batch) {
                        $classQuery->whereNull('batch_id')->where('course_id', $batch->course_id);
                    });
            })
            ->get();
        $disk = Storage::disk('local');
        $path = tempnam(sys_get_temp_dir(), 'kitajago-');
        $zip = new \ZipArchive;
        try {
            if ($zip->open($path, \ZipArchive::OVERWRITE) !== true) {
                throw new \RuntimeException('Arsip materi tidak dapat dibuat.');
            }
            $links = [$batch->course->name.' · '.$batch->name];
            foreach ($files as $material) {
                if ($material->file_path && $disk->exists($material->file_path)) {
                    $name = basename(str_replace('\\', '/', $material->file_name ?: $material->file_path));
                    $zip->addFile($disk->path($material->file_path), $material->id.'-'.$name);
                }
                if ($material->external_link) {
                    $links[] = $material->title.' — '.$material->external_link;
                }
            }
            foreach ($batch->sessions()->whereNotNull('recording_link')->get() as $session) {
                $links[] = $session->title.' — '.$session->recording_link;
            }
            $zip->addFromString('Daftar tautan.txt', implode("\r\n", $links));
            if (! $zip->close()) {
                throw new \RuntimeException('Arsip materi tidak dapat disimpan.');
            }

            return response()->download($path, 'materi-batch-'.$batch->id.'.zip')->deleteFileAfterSend();
        } catch (\Throwable $error) {
            if (is_file($path)) {
                unlink($path);
            }
            throw $error;
        }
    }

    public function avatar(Request $request): StreamedResponse
    {
        $path = $request->user()->avatar_path;
        abort_unless($path && Storage::disk('local')->exists($path), 404);

        return Storage::disk('local')->response($path);
    }

    public function calendar(Request $request): Response
    {
        $user = $request->user();
        $sessions = CourseSession::where('status', '!=', 'cancelled')
            ->when($user->hasRole('teacher'), fn ($q) => $q->whereHas('batch', fn ($q) => $q->where('teacher_id', $user->id)))
            ->when($user->hasRole('participant'), fn ($q) => $q->whereIn('batch_id', $user->enrolledBatches()->select('batches.id')))
            ->orderBy('date')->get();
        $lines = ['BEGIN:VCALENDAR', 'VERSION:2.0', 'PRODID:-//Kitajago//Kelas//ID'];
        foreach ($sessions as $session) {
            $date = $session->date->format('Y-m-d');
            $start = CarbonImmutable::parse($date.' '.$session->start_time, 'Asia/Jakarta')->utc();
            $end = CarbonImmutable::parse($date.' '.$session->end_time, 'Asia/Jakarta')->utc();
            $summary = str_replace(['\\', "\r", "\n", ',', ';'], ['\\\\', '', '\\n', '\\,', '\\;'], $session->title);
            array_push($lines, 'BEGIN:VEVENT', 'UID:sesi-'.$session->id.'@kitajago',
                'DTSTAMP:'.$session->updated_at->utc()->format('Ymd\THis\Z'),
                'DTSTART:'.$start->format('Ymd\THis\Z'), 'DTEND:'.$end->format('Ymd\THis\Z'), 'SUMMARY:'.$summary, 'END:VEVENT');
        }
        $lines[] = 'END:VCALENDAR';

        return response(implode("\r\n", $lines)."\r\n", 200, ['Content-Type' => 'text/calendar; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="kitajago.ics"']);
    }

    /** @param iterable<array<int, mixed>> $rows */
    public static function csv(string $name, array $headings, iterable $rows): StreamedResponse
    {
        return response()->streamDownload(function () use ($headings, $rows) {
            $stream = fopen('php://output', 'w');
            fwrite($stream, "\xEF\xBB\xBF");
            fputcsv($stream, $headings, escape: '');
            foreach ($rows as $row) {
                $cells = array_map(fn ($value) => preg_match('/^\s*[=+@\-\t\r]/', (string) $value) ? "'".$value : $value, $row);
                fputcsv($stream, $cells, escape: '');
            }
            fclose($stream);
        }, $name.'.csv', ['Content-Type' => 'text/csv; charset=utf-8']);
    }
}
