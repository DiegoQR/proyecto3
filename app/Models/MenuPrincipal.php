<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuPrincipal extends Model
{
    protected $table = 'menus_principales';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $fillable = [
        'id_modulo',
        'nombre',
        'icono',
        'orden',
        'estado',
    ];
}
