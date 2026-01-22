<?php

namespace App\Observers;

use App\Models\Activity;
use App\Models\Person;
use Illuminate\Support\Facades\Notification;
use App\Notifications\ActivityNotification;

class ActivityObserver
{
    public function created(Activity $activity): void
    {
        $this->notifyPerson($activity, 'created');
    }

    public function updated(Activity $activity): void
    {
        $this->notifyPerson($activity, 'updated');
    }

    protected function notifyPerson(Activity $activity, string $action): void
    {
        $person = $this->resolvePerson($activity);

        if (!$person) {
            return;
        }

        foreach ($person->emails as $email) {
            Notification::route('mail', $email->email)
                ->notify(new ActivityNotification($activity, $action));
        }
    }

    protected function resolvePerson(Activity $activity): ?Person
    {
        if ($activity->activitable_type === Person::class) {
            return $activity->activitable;
        }

        if ($activity->activitable_type === \App\Models\Lead::class) {
            return $activity->activitable->person;
        }

        return null;
    }
}
