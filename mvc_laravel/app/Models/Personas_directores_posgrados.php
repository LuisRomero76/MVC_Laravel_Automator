<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Personas;

class Personas_directores_posgrados extends Model
{
    use HasFactory;

    protected $table = 'personas_directores_posgrados';
    public $timestamps = false;

    protected $primaryKey = 'id_persona_director_posgrado';

    protected $fillable = [
        'id_persona',
        'fecha_inicio',
        'fecha_fin',
        'firma_digital',
        'estado',
    ];

                                                 
    // Relaciones
    
    public function personas()
    {
        return $this->belongsTo(Personas::class, 'id_persona');
    }
}
