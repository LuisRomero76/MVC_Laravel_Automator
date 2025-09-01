<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Posgrados_contratos;
use App\Models\Personas_alumnos_posgrados;

class Posgrados_transacciones extends Model
{
    use HasFactory;

    protected $table = 'posgrados_transacciones';
    public $timestamps = false;

    protected $primaryKey = 'id_posgrado_transaccion';

    protected $fillable = [
        'id_posgrado_contrato',
        'id_persona_alumno_posgrado',
        'fecha_transaccion',
        'estado',
    ];

                                                 
    // Relaciones
    
    public function posgrados_contratos()
    {
        return $this->belongsTo(Posgrados_contratos::class, 'id_posgrado_contrato');
    }

                                                 
    // Relaciones
    
    public function personas_alumnos_posgrados()
    {
        return $this->belongsTo(Personas_alumnos_posgrados::class, 'id_persona_alumno_posgrado');
    }
}
