<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Facultades;
use App\Models\Personas;

class Personas_decanos extends Model
{
    use HasFactory;

    protected $table = 'personas_decanos';
    public $timestamps = false;

    protected $primaryKey = 'id_persona_decano';

    protected $fillable = [
        'id_facultad',
        'id_persona',
        'fecha_inicio',
        'fecha_fin',
        'resolucion',
        'firma_digital',
        'observacion',
        'estado',
    ];

                                                 
    // Relaciones
    
    public function facultades()
    {
        return $this->belongsTo(Facultades::class, 'id_facultad');
    }

                                                 
    // Relaciones
    
    public function personas()
    {
        return $this->belongsTo(Personas::class, 'id_persona');
    }
}
