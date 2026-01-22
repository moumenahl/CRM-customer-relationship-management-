<?php

namespace App\Console\Commands;

use App\Models\Activity;
use App\Models\Person;
use App\Models\Lead;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Notification;
use App\Notifications\ActivityNotification;

class SendActivityReminders extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'activities:send-reminders';

    /**
     * The console command description.
     */
    protected $description = 'Send reminder emails for upcoming activities';

    public function handle(): int
    {
        /**
         * Configuration:
         * Send reminder 30 minutes before activity start time
         */
        $reminderWindowStart = now();
        $reminderWindowEnd   = now()->addMinutes(30);

        $activities = Activity::query()
            ->where('status', 'Pending')
            ->where('reminder_sent', false)
            ->whereBetween('schedule_from', [
                $reminderWindowStart,
                $reminderWindowEnd
            ])
            ->with(['activitable'])
            ->get();

        foreach ($activities as $activity) {
            $person = $this->resolvePerson($activity);

            if (!$person || $person->emails->isEmpty()) {
                continue;
            }

            foreach ($person->emails as $email) {
                Notification::route('mail', $email->email)
                    ->notify(new ActivityNotification($activity, 'reminder'));
            }

            // Mark reminder as sent
            $activity->update([
                'reminder_sent'    => true,
                'reminder_sent_at' => now(),
            ]);
        }

        $this->info('Activity reminders sent successfully.');

        return Command::SUCCESS;
    }

    /**
     * Resolve the Person related to the activity
     * via polymorphic relation.
     */
    protected function resolvePerson(Activity $activity): ?Person
    {
        if ($activity->activitable_type === Person::class) {
            return $activity->activitable;
        }

        if ($activity->activitable_type === Lead::class) {
            return $activity->activitable->person;
        }

        return null;
    }
}
