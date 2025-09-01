<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Niveles_academicos;
use App\Models\Carreras;
use App\Models\Modalidades;

class Posgrados_programas extends Model
{
    use HasFactory;

    protected $table = 'posgrados_programas';
    public $timestamps = false;

    protected $primaryKey = 'id_posgrado_programa';

    protected $fillable = [
        'id_nivel_academico',
        'id_carrera',
        'gestion',
        'nombre',
        'id_modalidad',
        'fecha_inicio',
        'fecha_fin',
        'fecha_inicio_inscrito',
        'fecha_fin_inscrito',
        'numero_max_cuotas',
        'documento',
        'costo_total',
        'formato_contrato',
        'formato_contrato_docente',
        'estado',
    ];

                                                 
    // Relaciones
    
    public function niveles_academicos()
    {
        return $this->belongsTo(Niveles_academicos::class, 'id_nivel_academico');
    }

                                                 
    // Relaciones
    
    public function carreras()
    {
        return $this->belongsTo(Carreras::class, 'id_carrera');
    }

                                                 
    // Relaciones
    
    public function modalidades()
    {
        return $this->belongsTo(Modalidades::class, 'id_modalidad');
    }
}
