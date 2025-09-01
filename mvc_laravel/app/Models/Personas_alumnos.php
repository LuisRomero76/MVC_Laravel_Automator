<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Personas;
use App\Models\Carreras;

class Personas_alumnos extends Model
{
    use HasFactory;

    protected $table = 'personas_alumnos';
    public $timestamps = false;

    protected $primaryKey = 'id_persona_alumno';

    protected $fillable = [
        'id_persona',
        'id_carrera',
        'fecha',
        'estado',
    ];

                                                 
    // Relaciones
    
    public function personas()
    {
        return $this->belongsTo(Personas::class, 'id_persona');
    }

                                                 
    // Relaciones
    
    public function carreras()
    {
        return $this->belongsTo(Carreras::class, 'id_carrera');
    }
}
