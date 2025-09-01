<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Personas;

class Personas_docentes extends Model
{
    use HasFactory;

    protected $table = 'personas_docentes';
    public $timestamps = false;

    protected $primaryKey = 'id_persona_docente';

    protected $fillable = [
        'id_persona',
        'fecha_ingreso',
        'fecha',
        'estado',
    ];

                                                 
    // Relaciones
    
    public function personas()
    {
        return $this->belongsTo(Personas::class, 'id_persona');
    }
}
