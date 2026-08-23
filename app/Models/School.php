<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class School extends Model
{
    use HasFactory;

    protected $fillable = [
        'number', 'name', 'region', 'language', 'status', 'custom_fields_config'
    ];

    protected $casts = [
        'custom_fields_config' => 'array', // Важно!
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }
}