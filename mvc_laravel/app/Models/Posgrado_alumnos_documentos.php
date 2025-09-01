<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Personas_alumnos_posgrados;
use App\Models\Niveles_academicos_tramites_documentos;

class Posgrado_alumnos_documentos extends Model
{
    use HasFactory;

    protected $table = 'posgrado_alumnos_documentos';
    public $timestamps = false;

    protected $primaryKey = 'id_posgrado_alumno_documento';

    protected $fillable = [
        'id_persona_alumno_posgrado',
        'id_nivel_academico_tramite_documento',
        'fecha_subida',
        'archivo',
        'verificado',
        'fecha_verificacion',
        'estado',
    ];

                                                 
    // Relaciones
    
    public function personas_alumnos_posgrados()
    {
        return $this->belongsTo(Personas_alumnos_posgrados::class, 'id_persona_alumno_posgrado');
    }

                                                 
    // Relaciones
    
    public function niveles_academicos_tramites_documentos()
    {
        return $this->belongsTo(Niveles_academicos_tramites_documentos::class, 'id_nivel_academico_tramite_documento');
    }
}
