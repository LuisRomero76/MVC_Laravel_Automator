<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Facultades;
use App\Models\Carreras_niveles_academicos;
use App\Models\Sedes;
use App\Models\Modalidades;

class Carreras extends Model
{
    use HasFactory;

    protected $table = 'carreras';
    public $timestamps = false;

    protected $primaryKey = 'id_carrera';

    protected $fillable = [
        'id_facultad',
        'id_modalidad',
        'id_carrera_nivel_academico',
        'id_sede',
        'nombre',
        'nombre_abreviado',
        'fecha_aprobacion_curriculo',
        'fecha_creacion',
        'resolucion',
        'direccion',
        'latitud',
        'longitud',
        'fax',
        'telefono',
        'telefono_interno',
        'casilla',
        'email',
        'sitio_web',
        'estado',
    ];

                                                 
    // Relaciones
    
    public function facultades()
    {
        return $this->belongsTo(Facultades::class, 'id_facultad');
    }

                                                 
    // Relaciones
    
    public function carreras_niveles_academicos()
    {
        return $this->belongsTo(Carreras_niveles_academicos::class, 'id_carrera_nivel_academico');
    }

                                                 
    // Relaciones
    
    public function sedes()
    {
        return $this->belongsTo(Sedes::class, 'id_sede');
    }

                                                 
    // Relaciones
    
    public function modalidades()
    {
        return $this->belongsTo(Modalidades::class, 'id_modalidad');
    }
}
