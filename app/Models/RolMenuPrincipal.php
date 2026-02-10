<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RolMenuPrincipal extends Model
{
    protected $table = 'roles_menus_principales';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $fillable = [
        'id_rol',
        'id_menu_principal',
        'fecha_asignacion',
        'estado',
    ];
}
