<?php

namespace App\Services;

use App\Mail\TrainingScheduleNotificationMail;
use App\Models\Notification;
use App\Models\Training;
use App\Models\TrainingAttendance;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class TrainingReminderService
{
    /**
     * Resolve members eligible to receive notifications/reminders for a training session.
     *
     * @return EloquentCollection<int, User>
     */
    public function resolveEligibleMembers(Training $training, bool $skipRejected = false): EloquentCollection
    {
        if ($training->is_invite_only) {
            return User::where('role', 'member')
                ->with('profile')
                ->whereHas('attendances', function ($q) use ($training, $skipRejected) {
                    $q->where('training_id', $training->id);
                    if ($skipRejected) {
                        $q->where('status_kehadiran', '!=', 'ditolak');
                    }
                })
                ->get();
        }

        return User::where('role', 'member')
            ->with('profile')
            ->where(function ($query) use ($training, $skipRejected) {
                $query->whereHas('attendances', function ($q) use ($training, $skipRejected) {
                    $q->where('training_id', $training->id);
                    if ($skipRejected) {
                        $q->where('status_kehadiran', '!=', 'ditolak');
                    }
                })->orWhereHas('profile', function ($q) {
                    $q->whereIn('tahap_saat_ini', ['pelatihan', 'evaluasi', 'interview', 'penempatan_kerja']);
                });
            })
            ->when($skipRejected, function ($query) use ($training) {
                $query->whereDoesntHave('attendances', function ($q) use ($training) {
                    $q->where('training_id', $training->id)
                        ->where('status_kehadiran', 'ditolak');
                });
            })
            ->get();
    }

    /**
     * Gather deduplicated valid linked emails for a member (account email + active profile email).
     *
     * @return array<int, string>
     */
    public function resolveLinkedEmails(User $member): array
    {
        return collect([$member->email, $member->profile?->email_aktif])
            ->filter(fn ($email) => filled($email) && filter_var($email, FILTER_VALIDATE_EMAIL))
            ->map(fn ($email) => strtolower(trim((string) $email)))
            ->unique()
            ->values()
            ->all();
    }

    /**
     * Send schedule notification or reminder emails and return delivery diagnostics.
     *
     * @return array{sent: int, failed: int, skipped_no_email: int, last_error: ?string}
     */
    public function sendScheduleEmails(
        Training $training,
        iterable $members,
        bool $isUpdate = false,
        bool $isReminder = false
    ): array {
        $sent = 0;
        $failed = 0;
        $skippedNoEmail = 0;
        $lastError = null;
        $transportAborted = false;

        foreach ($members as $member) {
            $emails = $this->resolveLinkedEmails($member);
            if (empty($emails)) {
                $skippedNoEmail++;
                continue;
            }

            if ($transportAborted) {
                $failed++;
                continue;
            }

            try {
                Mail::to($emails)->send(new TrainingScheduleNotificationMail($training, $member, $isUpdate, $isReminder));
                $sent++;
            } catch (TransportExceptionInterface $e) {
                report($e);
                $failed++;
                $lastError = $this->sanitizeMailError($e->getMessage());
                $transportAborted = true;
            } catch (\Throwable $e) {
                report($e);
                $failed++;
                $lastError = $this->sanitizeMailError($e->getMessage());
            }
        }

        return [
            'sent' => $sent,
            'failed' => $failed,
            'skipped_no_email' => $skippedNoEmail,
            'last_error' => $lastError,
        ];
    }

    /**
     * Send a training reminder (email + optional in-app notification) to eligible participants.
     *
     * @return array{total_members: int, sent: int, failed: int, skipped_no_email: int, last_error: ?string}
     */
    public function sendReminderForTraining(Training $training, bool $createInAppNotification = true): array
    {
        $members = $this->resolveEligibleMembers($training, true);

        if ($createInAppNotification) {
            foreach ($members as $member) {
                TrainingAttendance::firstOrCreate([
                    'training_id' => $training->id,
                    'member_id' => $member->id,
                ], [
                    'status_kehadiran' => 'belum_mulai',
                ]);

                Notification::create([
                    'user_id' => $member->id,
                    'judul' => 'Reminder Jadwal Pelatihan (' . $training->display_code . ')',
                    'pesan' => 'Pengingat pelatihan ' . $training->display_code . ': ' . $training->judul
                        . ' pada ' . $training->tanggal->format('d M Y')
                        . ' pukul ' . substr((string) $training->jam_mulai, 0, 5) . ' WIB.',
                    'is_read' => false,
                ]);
            }
        }

        $result = $this->sendScheduleEmails($training, $members, false, true);

        if ($result['sent'] > 0) {
            $training->forceFill(['reminder_sent_at' => now()])->save();
        }

        return array_merge([
            'total_members' => $members->count(),
        ], $result);
    }

    private function sanitizeMailError(string $raw): string
    {
        $clean = trim(preg_replace('/\s+/', ' ', strip_tags($raw)) ?? '');

        return mb_substr($clean ?: 'Gagal terhubung ke server SMTP.', 0, 220);
    }
}
