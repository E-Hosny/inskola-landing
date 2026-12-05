<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    protected $fillable = [
        'name',
        'phone',
        'grade',
        'subject',
        'message',
        'source_page',
        'form_page',
        'is_marked',
        'admin_note',
    ];

    protected $casts = [
        'is_marked' => 'boolean',
    ];
}

