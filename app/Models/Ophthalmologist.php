<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Laravel\Sanctum\HasApiTokens;

class Oftalmologo extends Authenticatable
{
    use HasApiTokens,Notifiable, SoftDeletes;

    protected $table = 'oftalmologos';

    protected $fillable = [
        'nombre',
        'email',
        'password',
        'telefono',
        'especialidad',
        'cedula',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];
}
