<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LeadSource extends Model
{
    use SoftDeletes;
    use HasFactory;

    protected $fillable = ['name', 'code' , 'description'];

    public function leads()
    {
        return $this->hasMany(Lead::class, 'source_id');
    }
}
