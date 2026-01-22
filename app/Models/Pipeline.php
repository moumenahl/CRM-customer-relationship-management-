<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pipeline extends Model
{
    protected $fillable = [
        'name',
        'is_default',
    ];

    public function stages()
    {
        return $this->hasMany(Stage::class)->orderBy('order_index');
    }
    public function leads()
    {
        return $this->hasMany(Lead::class);
    }
}
