<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Carreras;
use App\Models\Personas;

class Personas_directores_carreras extends Model
{
    use HasFactory;

    protected $table = 'personas_directores_carreras';
    public $timestamps = false;

    protected $primaryKey = 'id_persona_director_carrera';

    protected $fillable = [
        'id_carrera',
        'id_persona',
        'fecha_inicio',
        'fecha_fin',
        'resolucion',
        'firma_digital',
        'observacion',
        'estado',
    ];

                                                 
    // Relaciones
    
    public function carreras()
    {
        return $this->belongsTo(Carreras::class, 'id_carrera');
    }

                                                 
    // Relaciones
    
    public function personas()
    {
        return $this->belongsTo(Personas::class, 'id_persona');
    }
}
