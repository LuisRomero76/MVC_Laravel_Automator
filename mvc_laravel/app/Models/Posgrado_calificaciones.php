<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Personas_alumnos_posgrados;
use App\Models\Posgrado_asignaciones_docentes;

class Posgrado_calificaciones extends Model
{
    use HasFactory;

    protected $table = 'posgrado_calificaciones';
    public $timestamps = false;

    protected $primaryKey = 'id_postgrado_calificacion';

    protected $fillable = [
        'id_persona_alumno_posgrado',
        'id_posgrado_asignacion_docente',
        'tipo_programacion',
        'control_asistencia',
        'configuracion',
        'calificacion1',
        'calificacion2',
        'calificacion3',
        'calificacion4',
        'calificacion5',
        'calificacion6',
        'calificacion7',
        'calificacion8',
        'calificacion9',
        'calificacion10',
        'calificacion11',
        'calificacion12',
        'calificacion13',
        'calificacion14',
        'calificacion15',
        'calificacion16',
        'calificacion17',
        'calificacion18',
        'calificacion19',
        'calificacion20',
        'nota_final',
        'nota_2da_instancia',
        'nota_examen_mesa',
        'observacion',
        'tipo',
        'estado',
    ];

                                                 
    // Relaciones
    
    public function personas_alumnos_posgrados()
    {
        return $this->belongsTo(Personas_alumnos_posgrados::class, 'id_persona_alumno_posgrado');
    }

                                                 
    // Relaciones
    
    public function posgrado_asignaciones_docentes()
    {
        return $this->belongsTo(Posgrado_asignaciones_docentes::class, 'id_posgrado_asignacion_docente');
    }
}
