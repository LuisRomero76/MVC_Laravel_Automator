<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Posgrado_tipos_evaluaciones_notas extends Model
{
    use HasFactory;

    protected $table = 'posgrado_tipos_evaluaciones_notas';
    public $timestamps = false;

    protected $primaryKey = 'id_posgrado_tipo_evaluacion_nota';

    protected $fillable = [
        'nombre',
        'configuracion',
        'nota_minima_aprobacion',
        'estado',
    ];
}
