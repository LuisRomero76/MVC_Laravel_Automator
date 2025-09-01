<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Cuentas_cargos_posgrados;
use App\Models\Personas_alumnos_posgrados;
use App\Models\Personas_directores_posgrados;
use App\Models\Personas_facultades_administradores;
use App\Models\Personas_decanos;

class Posgrados_contratos extends Model
{
    use HasFactory;

    protected $table = 'posgrados_contratos';
    public $timestamps = false;

    protected $primaryKey = 'id_posgrado_contrato';

    protected $fillable = [
        'id_cuenta_cargo_posgrado',
        'id_persona_alumno_posgrado',
        'numero_cuotas',
        'id_persona_director_posgrado',
        'id_persona_facultad_administrador',
        'id_persona_decano',
        'estado',
    ];

                                                 
    // Relaciones
    
    public function cuentas_cargos_posgrados()
    {
        return $this->belongsTo(Cuentas_cargos_posgrados::class, 'id_cuenta_cargo_posgrado');
    }

                                                 
    // Relaciones
    
    public function personas_alumnos_posgrados()
    {
        return $this->belongsTo(Personas_alumnos_posgrados::class, 'id_persona_alumno_posgrado');
    }

                                                 
    // Relaciones
    
    public function personas_directores_posgrados()
    {
        return $this->belongsTo(Personas_directores_posgrados::class, 'id_persona_director_posgrado');
    }

                                                 
    // Relaciones
    
    public function personas_facultades_administradores()
    {
        return $this->belongsTo(Personas_facultades_administradores::class, 'id_persona_facultad_administrador');
    }

                                                 
    // Relaciones
    
    public function personas_decanos()
    {
        return $this->belongsTo(Personas_decanos::class, 'id_persona_decano');
    }
}
