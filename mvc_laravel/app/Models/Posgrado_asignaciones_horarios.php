<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Posgrado_asignaciones_docentes;
use App\Models\Ambientes;
use App\Models\Dias;
use App\Models\Horas_clases;

class Posgrado_asignaciones_horarios extends Model
{
    use HasFactory;

    protected $table = 'posgrado_asignaciones_horarios';
    public $timestamps = false;

    protected $primaryKey = 'id_posgrado_asignacion_horario';

    protected $fillable = [
        'id_posgrado_asignacion_docente',
        'id_ambiente',
        'id_dia',
        'id_hora_clase',
        'clase_link',
        'clase_descripcion',
        'fecha_registro',
        'estado',
    ];

                                                 
    // Relaciones
    
    public function posgrado_asignaciones_docentes()
    {
        return $this->belongsTo(Posgrado_asignaciones_docentes::class, 'id_posgrado_asignacion_docente');
    }

                                                 
    // Relaciones
    
    public function ambientes()
    {
        return $this->belongsTo(Ambientes::class, 'id_ambiente');
    }

                                                 
    // Relaciones
    
    public function dias()
    {
        return $this->belongsTo(Dias::class, 'id_dia');
    }

                                                 
    // Relaciones
    
    public function horas_clases()
    {
        return $this->belongsTo(Horas_clases::class, 'id_hora_clase');
    }
}
