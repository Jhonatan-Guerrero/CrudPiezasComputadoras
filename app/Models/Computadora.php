<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Computadora extends Model
{
    use HasFactory;

    protected $table = 'computadoras';

    protected $fillable = [
        'nombre_equipo',
        'procesador',
        'tarjeta_madre',
        'memoria_ram',
        'tarjeta_grafica',
        'almacenamiento_principal',
        'almacenamiento_secundario',
        'fuente_poder',
        'refrigeracion',
        'gabinete',
        'sistema_operativo',

    ];
}
