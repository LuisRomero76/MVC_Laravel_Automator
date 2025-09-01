<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Posgrados_programas;
use App\Models\Posgrado_niveles;

class Posgrado_materias extends Model
{
    use HasFactory;

    protected $table = 'posgrado_materias';
    public $timestamps = false;

    protected $primaryKey = 'id_posgrado_materia';

    protected $fillable = [
        'id_posgrado_programa',
        'id_posgrado_nivel',
        'sigla',
        'nombre',
        'nivel_curso',
        'cantidad_hora_teorica',
        'cantidad_hora_practica',
        'cantidad_hora_laboratorio',
        'cantidad_hora_plataforma',
        'cantidad_hora_virtual',
        'cantidad_credito',
        'color',
        'icono',
        'imagen',
        'estado',
    ];

                                                 
    // Relaciones
    
    public function posgrados_programas()
    {
        return $this->belongsTo(Posgrados_programas::class, 'id_posgrado_programa');
    }

                                                 
    // Relaciones
    
    public function posgrado_niveles()
    {
        return $this->belongsTo(Posgrado_niveles::class, 'id_posgrado_nivel');
    }
}
