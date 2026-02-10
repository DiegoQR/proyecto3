<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VPersonaUsuario extends Model
{
    protected $table = 'vpersonausuario';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $fillable = [
        'dni',
        'paterno',
        'materno',
        'nombre',
        'nombre_corto',
        'Website',
        'Twitter',
        'fecha_nacimiento',
        'direccion',
        'telefono_celular',
        'telefono_fijo',
        'zona',
        'email_persona',
        'fotografia',
        'estado_persona',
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
        'estado_usuario',
        'id_usuario',
        'nombre_rol',
    ];
}
