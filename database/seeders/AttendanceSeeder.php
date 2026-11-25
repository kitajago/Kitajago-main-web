<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\Batch;
use App\Models\User;
use Illuminate\Database\Seeder;

class AttendanceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $participants = User::where('role', 'participant')->get();

        if ($participants->isEmpty()) {
            for ($i = 1; $i <= 10; $i++) {
                $participants->push(User::factory()->create([
                    'role' => 'participant',
                    'email' => "participant{$i}@kitajago.id",
                    'name' => "Siswa Peserta {$i}",
                ]));
            }
        }

        $batches = Batch::with('sessions')->get();

        foreach ($batches as $batch) {
            // Enroll students into batch
            $enrollments = [];
            foreach ($participants as $idx => $participant) {
                $nisNumber = sprintf('JK-%d-%03d', date('Y'), $participant->id * 7 + $idx);
                $enrollments[$participant->id] = [
                    'student_id_number' => $nisNumber,
                    'status' => 'active',
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
            $batch->students()->syncWithoutDetaching($enrollments);

            // Seed attendances for sessions
            $sessions = $batch->sessions()->orderBy('session_number')->get();

            foreach ($sessions as $index => $session) {
                // If it's earlier sessions (e.g. session 1..4), fill attendance
                if ($session->status === 'completed' && $index < 4) {
                    $session->update([
                        'attendance_status' => 'filled',
                        'attendance_filled_at' => now()->subDays(max(1, 5 - $index)),
                    ]);

                    foreach ($participants as $student) {
                        $statuses = ['hadir', 'hadir', 'hadir', 'hadir', 'izin', 'sakit', 'alpa'];
                        $chosenStatus = $statuses[array_rand($statuses)];

                        Attendance::updateOrCreate(
                            [
                                'course_session_id' => $session->id,
                                'user_id' => $student->id,
                            ],
                            [
                                'batch_id' => $batch->id,
                                'status' => $chosenStatus,
                                'notes' => $chosenStatus !== 'hadir' ? 'Keterangan berhalangan hadir sesi ini' : null,
                                'recorded_by' => $session->teacher_id ?? $batch->teacher_id,
                                'recorded_at' => now()->subDays(max(1, 5 - $index)),
                            ]
                        );
                    }
                } elseif ($session->status === 'completed' && $index === 4) {
                    // Leave unfilled to demonstrate SLA warning
                    $session->update([
                        'attendance_status' => 'unfilled',
                    ]);
                }
            }
        }
    }
}
