<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LibraryReport extends Model
{
    protected $fillable = ['user_id', 'step', 'data', 'submitted_at'];
    protected function casts(): array { return ['data' => 'array', 'submitted_at' => 'datetime']; }
    public function user() { return $this->belongsTo(User::class); }
}
