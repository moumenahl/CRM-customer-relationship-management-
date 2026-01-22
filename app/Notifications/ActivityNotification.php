<?php

namespace App\Notifications;

use App\Models\Activity;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ActivityNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected Activity $activity;
    protected string $action; // created | updated | reminder

    public function __construct(Activity $activity, string $action)
    {
        $this->activity = $activity;
        $this->action   = $action;
    }

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject($this->getSubject())
            ->greeting('Hello there')
            ->line($this->getMessage())
            ->line('Activity: ' . $this->activity->title)
            ->line('Scheduled From: ' . $this->activity->schedule_from)
            ->line('Scheduled To: ' . $this->activity->schedule_to)
            ->line('Thank you.');
    }

    protected function getSubject(): string
    {
        return match ($this->action) {
            'created'  => 'New Activity Created',
            'updated'  => 'Activity Updated',
            'reminder' => 'Activity Reminder',
            default    => 'Activity Notification',
        };
    }

    protected function getMessage(): string
    {
        return match ($this->action) {
            'created'  => 'A new activity has been scheduled for you.',
            'updated'  => 'An activity has been updated.',
            'reminder' => 'This is a reminder for your upcoming activity.',
            default    => 'Activity notification.',
        };
    }
}
