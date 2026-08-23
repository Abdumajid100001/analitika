<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomFormField extends Model
{
    use HasFactory;

    /** Формы библиотекаря, куда можно добавлять поля */
    public const FORMS = [
        'anketa' => 'Анкета библиотекаря',
        'materials' => 'Эҳтиёҷоти маводҳо',
    ];

    protected $fillable = [
        'form_key',
        'label',
        'type',
        'options',
        'required',
        'order',
    ];

    protected $casts = [
        'options' => 'array',
        'required' => 'boolean',
    ];
}