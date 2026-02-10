<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VMenuPrincipal extends Model
{
    protected $table = 'vmenuprincipal';
    public $timestamps = false;
    protected $fillable = [
        'id_modulo',
        'nombre_modulo',
        'id_menu_principal',
        'nombre_menu_principal',
        'id_menu',
        'nombre_menu',
        'directorio',
        'icono',
        'imagen',
        'color',
        'orden',
        'id_rol_menu_principal',
        'id_rol',
        'nombre_rol',
        'estado',
    ];
}
