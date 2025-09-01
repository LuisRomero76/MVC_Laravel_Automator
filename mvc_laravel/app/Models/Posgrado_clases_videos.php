<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Posgrado_asignaciones_horarios;

class Posgrado_clases_videos extends Model
{
    use HasFactory;

    protected $table = 'posgrado_clases_videos';
    public $timestamps = false;

    protected $primaryKey = 'id_posgrado_clase_video';

    protected $fillable = [
        'id_posgrado_asignacion_horario',
        'clase_link',
        'clase_fecha',
        'clase_hora_inicio',
        'clase_hora_fin',
        'clase_duracion',
        'fecha_registro',
        'estado',
    ];

                                                 
    // Relaciones
    
    public function posgrado_asignaciones_horarios()
    {
        return $this->belongsTo(Posgrado_asignaciones_horarios::class, 'id_posgrado_asignacion_horario');
    }
}
