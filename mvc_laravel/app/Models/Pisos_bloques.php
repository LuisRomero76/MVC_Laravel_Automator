<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Bloques;
use App\Models\Pisos;

class Pisos_bloques extends Model
{
    use HasFactory;

    protected $table = 'pisos_bloques';
    public $timestamps = false;

    protected $primaryKey = 'id_piso_bloque';

    protected $fillable = [
        'id_bloque',
        'id_piso',
        'nombre',
        'cantidad_ambientes',
        'imagen',
        'estado',
    ];

                                                 
    // Relaciones
    
    public function bloques()
    {
        return $this->belongsTo(Bloques::class, 'id_bloque');
    }

                                                 
    // Relaciones
    
    public function pisos()
    {
        return $this->belongsTo(Pisos::class, 'id_piso');
    }
}
