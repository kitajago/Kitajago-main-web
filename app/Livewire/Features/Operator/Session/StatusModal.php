<?php

namespace App\Livewire\Features\Operator\Session;

use App\Models\CourseSession;
use Illuminate\View\View;
use Livewire\Component;

class StatusModal extends Component
{
    public ?int $sessionId = null;

    public string $targetStatus = 'completed';

    public string $statusNote = '';

    public bool $confirmHostClosed = false;

    public bool $confirmMaterialFinished = false;

    public bool $confirmAttendanceNotified = false;

    public function mount(): void
    {
        $id = request('session_id');
        if ($id) {
            $session = CourseSession::find($id);
        } else {
            $session = CourseSession::whereIn('status', ['ongoing', 'scheduled'])->first()
                ?? CourseSession::latest()->first();
        }

        if ($session) {
            $this->sessionId = $session->id;
            $this->targetStatus = match ($session->status) {
                'scheduled' => 'ongoing',
                'ongoing' => 'completed',
                default => 'completed',
            };
        }
    }

    public function selectTargetStatus(string $status): void
    {
        if (in_array($status, ['scheduled', 'ongoing', 'completed', 'cancelled'], true)) {
            $this->targetStatus = $status;
        }
    }

    public function confirmUpdate(): void
    {
        if (! $this->sessionId) {
            $this->redirect(route(auth()->user()->managementRoute('session.index')), navigate: true);

            return;
        }

        $this->validate([
            'targetStatus' => ['required', 'in:scheduled,ongoing,completed,cancelled'],
            'statusNote' => ['nullable', 'string', 'max:2000'],
            'confirmHostClosed' => ['accepted_if:targetStatus,completed'],
            'confirmMaterialFinished' => ['accepted_if:targetStatus,completed'],
            'confirmAttendanceNotified' => ['accepted_if:targetStatus,completed'],
        ]);
        $session = CourseSession::find($this->sessionId);
        if ($session) {
            $notes = $session->internal_notes ?? '';
            if (trim($this->statusNote) !== '') {
                $time = now()->format('d M H:i');
                $user = auth()->user()?->name ?? 'Operator';
                $notes .= "\n[{$time} - {$user}]: ".trim($this->statusNote);
            }

            $session->update([
                'status' => $this->targetStatus,
                'internal_notes' => trim($notes),
            ]);

            session()->flash('message', "Status sesi \"{$session->title}\" berhasil diperbarui menjadi {$session->statusLabel()}.");
        }

        $this->redirect(route(auth()->user()->managementRoute('session.index')), navigate: true);
    }

    public function cancel(): void
    {
        $this->redirect(route(auth()->user()->managementRoute('session.index')), navigate: true);
    }

    public function render(): View
    {
        $session = $this->sessionId ? CourseSession::with(['batch.course', 'teacher'])->find($this->sessionId) : null;

        return view('livewire.features.operator.session.status-modal', [
            'session' => $session,
        ])->layout('layouts.'.auth()->user()->activeRole(), [
            'title' => 'Update Status Sesi | Kitajago',
            'headerTitle' => 'Update Status Sesi Webinar',
        ]);
    }
}
