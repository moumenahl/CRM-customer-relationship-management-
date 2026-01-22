<?php

namespace App\Models;

use App\Policies\PersonPolicy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Model;

#[UsePolicy(PersonPolicy::class)]
class Person extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'job_title', 'sales_owner_id'];

    public function emails()
    {
        return $this->hasMany(PersonEmail::class,'person_id');
    }

    public function phones()
    {
        return $this->hasMany(PersonPhone::class,'person_id');
    }

    public function leads()
    {
        return $this->hasMany(Lead::class);
    }

    public function activities()
    {
        return $this->morphMany(Activity::class, 'activitable');

    }

    public function salesOwner()
    {
        return $this->belongsTo(User::class, 'sales_owner_id');
    }
}
