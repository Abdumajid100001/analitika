<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Statistic extends Model
{
    protected $table = 'statistics';

    protected $fillable = [
        'organization_id',
        'user_id',
        'school_number',
        'stats',
    ];

    protected $casts = [
        'stats' => 'array',
    ];
}