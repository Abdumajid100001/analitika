<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolForm extends Model
{
    protected $fillable = ['school_id', 'type', 'data', 'submitted_at'];

    protected function casts(): array
    {
        return ['data' => 'array', 'submitted_at' => 'datetime'];
    }

    public function school()
    {
        return $this->belongsTo(School::class);
    }
}
