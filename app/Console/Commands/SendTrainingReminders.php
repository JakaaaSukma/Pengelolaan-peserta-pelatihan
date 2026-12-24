<?php

namespace App\Console\Commands;

use App\Models\Training;
use App\Services\TrainingReminderService;
use Illuminate\Console\Command;

class SendTrainingReminders extends Command
{
    protected $signature = 'training:send-reminders
                            {--days=1 : Rentang hari ke depan dari hari ini yang dikirimkan reminder}
                            {--force : Kirim ulang meskipun reminder sudah pernah terkirim sebelumnya}';

    protected $description = 'Kirim pengingat email & notifikasi aplikasi untuk jadwal pelatihan yang akan datang';

    public function handle(TrainingReminderService $reminderService): int
    {
        $days = max(0, min(14, (int) $this->option('days')));
        $force = (bool) $this->option('force');

        $startDate = now()->startOfDay()->toDateString();
        $endDate = now()->addDays($days)->endOfDay()->toDateString();

        $query = Training::whereDate('tanggal', '>=', $startDate)
            ->whereDate('tanggal', '<=', $endDate)
            ->orderBy('tanggal')
            ->orderBy('jam_mulai');

        if (! $force) {
            $query->whereNull('reminder_sent_at');
        }

        $trainings = $query->get();

        if ($trainings->isEmpty()) {
            $this->info('Tidak ada jadwal pelatihan yang perlu dikirimkan reminder.');

            return self::SUCCESS;
        }

        $totalSent = 0;
        $totalFailed = 0;

        foreach ($trainings as $training) {
            $result = $reminderService->sendReminderForTraining($training, true);
            $totalSent += $result['sent'];
            $totalFailed += $result['failed'];

            $this->line(sprintf(
                '[%s] %s (%s): terkirim=%d, gagal=%d, tanpa_email=%d%s',
                $training->display_code,
                $training->judul,
                $training->tanggal->format('Y-m-d'),
                $result['sent'],
                $result['failed'],
                $result['skipped_no_email'],
                $result['last_error'] ? ' | error: ' . $result['last_error'] : ''
            ));
        }

        $this->info("Selesai memproses {$trainings->count()} sesi. Email terkirim: {$totalSent}, gagal: {$totalFailed}.");

        return $totalFailed > 0 && $totalSent === 0 ? self::FAILURE : self::SUCCESS;
    }
}
