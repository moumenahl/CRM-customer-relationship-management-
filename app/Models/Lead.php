<?php

namespace App\Models;

use App\Policies\LeadPolicy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Model;

#[UsePolicy(LeadPolicy::class)]
class Lead extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'description', 'source_id', 'type_id', 
        'expected_close_date', 'lead_value', 'sales_owner_id', 'person_id', 'pipeline_id',
        'stage_id',
    ];

    
    protected $casts = [
        'expected_close_date' => 'date',
        'lead_value' => 'decimal:2',
    ];

    public function source()
    {
        return $this->belongsTo(LeadSource::class, 'source_id');
    }

    public function type()
    {
        return $this->belongsTo(LeadType::class, 'type_id');
    }

    public function salesOwner()
    {
        return $this->belongsTo(User::class, 'sales_owner_id');
    }

    public function person()
    {
        return $this->belongsTo(Person::class, 'person_id');
    }

    public function activities()
    {
        return $this->morphMany(Activity::class, 'activitable');
    }
        public function pipeline()
    {
        return $this->belongsTo(Pipeline::class);
    }
    public function stage()
    {
        return $this->belongsTo(Stage::class);
    }
}
