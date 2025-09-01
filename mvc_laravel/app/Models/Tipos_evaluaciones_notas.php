<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tipos_evaluaciones_notas extends Model
{
    use HasFactory;

    protected $table = 'tipos_evaluaciones_notas';
    public $timestamps = false;

    protected $primaryKey = 'id_tipo_evaluacion_nota';

    protected $fillable = [
        'nombre',
        'parcial',
        'practica',
        'laboratorio',
        'examen_final',
        'nota_minima_aprobacion',
        'estado',
    ];
}
