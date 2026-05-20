<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    use HasFactory;

    protected $fillable = [
        'nome',
        'whatsapp',
        'email',
        'cidade',
        'estado',
        'perfil',
        'consent',
        'ip',
        'user_agent',
    ];

    protected $casts = [
        'consent'    => 'boolean',
        'ip'         => 'encrypted',
        'user_agent' => 'encrypted',
    ];
}
