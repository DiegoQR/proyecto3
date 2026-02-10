<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Usuario extends Model
{
    protected $table = 'usuarios';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $fillable = [
        'id_persona',
        'id_rol',
        'username',
        'email',
        'clave_inicial',
        'password',
        'email_verified_at',
        'remember_token',
        'ultimo_acceso',
        'intentos_fallidos',
        'bloqueado_hasta',
        'debe_cambiar_password',
        'password_temporal',
        'created_at',
        'updated_at',
        'estado',
    ];
}
