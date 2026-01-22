<?php

namespace App\Models;

use App\Policies\ActivityPolicy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

#[UsePolicy(ActivityPolicy::class)]
class Activity extends Model
{
     use HasFactory;

    protected $fillable = [
        'title', 'description', 'activity_type_id', 
        'schedule_from', 'schedule_to', 'location', 
        'user_id', 'status','activitable_id','activitable_type',
    ];

    public function type()
    {
        return $this->belongsTo(ActivityType::class, 'activity_type_id');
    }
    /**
     * Get the parent activitable model (Lead or Person).
     */
    public function activitable(): MorphTo
    {
        return $this->morphTo();
    }


    public function user()
    {
        return $this->belongsTo(User::class, 'participant_user_id');
    }
}
