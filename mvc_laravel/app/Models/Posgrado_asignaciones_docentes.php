<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Personas_docentes;
use App\Models\Posgrado_materias;
use App\Models\Posgrado_tipos_evaluaciones_notas;
use App\Models\Gestiones_periodos;

class Posgrado_asignaciones_docentes extends Model
{
    use HasFactory;

    protected $table = 'posgrado_asignaciones_docentes';
    public $timestamps = false;

    protected $primaryKey = 'id_posgrado_asignacion_docente';

    protected $fillable = [
        'id_persona_docente',
        'id_posgrado_materia',
        'id_posgrado_tipo_evaluacion_nota',
        'id_gestion_periodo',
        'tipo_calificacion',
        'grupo',
        'cupo_maximo_estudiante',
        'finaliza_planilla_calificacion',
        'fecha_limite_examen_final',
        'fecha_limite_nota_2da_instancia',
        'fecha_limite_nota_examen_mesa',
        'fecha_finalizacion_planilla',
        'hash',
        'codigo_barras',
        'codigo_qr',
        'estado',
    ];

                                                 
    // Relaciones
    
    public function personas_docentes()
    {
        return $this->belongsTo(Personas_docentes::class, 'id_persona_docente');
    }

                                                 
    // Relaciones
    
    public function posgrado_materias()
    {
        return $this->belongsTo(Posgrado_materias::class, 'id_posgrado_materia');
    }

                                                 
    // Relaciones
    
    public function posgrado_tipos_evaluaciones_notas()
    {
        return $this->belongsTo(Posgrado_tipos_evaluaciones_notas::class, 'id_posgrado_tipo_evaluacion_nota');
    }

                                                 
    // Relaciones
    
    public function gestiones_periodos()
    {
        return $this->belongsTo(Gestiones_periodos::class, 'id_gestion_periodo');
    }
}
