<?php

namespace App\Mail;

use App\Models\Training;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TrainingScheduleNotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Training $training,
        public User $member,
        public bool $isUpdate = false,
        public bool $isReminder = false
    ) {
    }

    public function envelope(): Envelope
    {
        $typeLabel = $this->training->tipe === 'online' ? 'Online' : 'Offline';
        $prefix = match (true) {
            $this->isReminder => 'Reminder Jadwal ',
            $this->isUpdate => 'Pembaruan Jadwal ',
            default => 'Jadwal Pelatihan ',
        };

        return new Envelope(
            subject: '[' . $prefix . $this->training->display_code . '] ' . $this->training->judul . ' (' . $typeLabel . ')',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.training-schedule-notification',
            with: [
                'training' => $this->training,
                'member' => $this->member,
                'isUpdate' => $this->isUpdate,
                'isReminder' => $this->isReminder,
                'scheduleUrl' => route('member.jadwal-pelatihan'),
            ],
        );
    }
}
