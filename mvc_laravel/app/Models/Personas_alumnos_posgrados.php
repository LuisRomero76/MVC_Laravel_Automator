<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Personas;
use App\Models\Posgrados_programas;

class Personas_alumnos_posgrados extends Model
{
    use HasFactory;

    protected $table = 'personas_alumnos_posgrados';
    public $timestamps = false;

    protected $primaryKey = 'id_persona_alumno_posgrado';

    protected $fillable = [
        'id_persona',
        'id_posgrado_programa',
        'fecha',
        'inscrito',
        'estado',
    ];

                                                 
    // Relaciones
    
    public function personas()
    {
        return $this->belongsTo(Personas::class, 'id_persona');
    }

                                                 
    // Relaciones
    
    public function posgrados_programas()
    {
        return $this->belongsTo(Posgrados_programas::class, 'id_posgrado_programa');
    }
}
