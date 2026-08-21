<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LibraryProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'data'
    ];

    protected $casts = [
        'data' => 'array', // Важно! Чтобы обращаться как $profile->data['key']
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}