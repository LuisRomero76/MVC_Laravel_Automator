<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Pisos_bloques;
use App\Models\Tipos_ambientes;

class Ambientes extends Model
{
    use HasFactory;

    protected $table = 'ambientes';
    public $timestamps = false;

    protected $primaryKey = 'id_ambiente';

    protected $fillable = [
        'id_piso_bloque',
        'id_tipo_ambiente',
        'nombre',
        'codigo',
        'capacidad',
        'metro_cuadrado',
        'imagen_exterior',
        'imagen_interior',
        'estado',
    ];

                                                 
    // Relaciones
    
    public function pisos_bloques()
    {
        return $this->belongsTo(Pisos_bloques::class, 'id_piso_bloque');
    }

                                                 
    // Relaciones
    
    public function tipos_ambientes()
    {
        return $this->belongsTo(Tipos_ambientes::class, 'id_tipo_ambiente');
    }
}
