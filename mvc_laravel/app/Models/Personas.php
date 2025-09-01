<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Localidades;
use App\Models\Sexos;
use App\Models\Grupos_sanguineos;
use App\Models\Estados_civiles;
use App\Models\Emision_cedulas;

class Personas extends Model
{
    use HasFactory;

    protected $table = 'personas';
    public $timestamps = false;

    protected $primaryKey = 'id_persona';

    protected $fillable = [
        'id_localidad',
        'numero_identificacion_personal',
        'id_emision_cedula',
        'paterno',
        'materno',
        'nombres',
        'id_sexo',
        'id_grupo_sanguineo',
        'fecha_nacimiento',
        'direccion',
        'latitud',
        'longitud',
        'telefono_celular',
        'telefono_fijo',
        'zona',
        'id_estado_civil',
        'email',
        'fotografia',
        'abreviacion_titulo',
        'estado',
    ];

                                                 
    // Relaciones
    
    public function localidades()
    {
        return $this->belongsTo(Localidades::class, 'id_localidad');
    }

                                                 
    // Relaciones
    
    public function sexos()
    {
        return $this->belongsTo(Sexos::class, 'id_sexo');
    }

                                                 
    // Relaciones
    
    public function grupos_sanguineos()
    {
        return $this->belongsTo(Grupos_sanguineos::class, 'id_grupo_sanguineo');
    }

                                                 
    // Relaciones
    
    public function estados_civiles()
    {
        return $this->belongsTo(Estados_civiles::class, 'id_estado_civil');
    }

                                                 
    // Relaciones
    
    public function emision_cedulas()
    {
        return $this->belongsTo(Emision_cedulas::class, 'id_emision_cedula');
    }
}
