<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Areas;

class Facultades extends Model
{
    use HasFactory;

    protected $table = 'facultades';
    public $timestamps = false;

    protected $primaryKey = 'id_facultad';

    protected $fillable = [
        'id_area',
        'nombre',
        'nombre_abreviado',
        'direccion',
        'telefono',
        'telefono_interno',
        'fax',
        'email',
        'latitud',
        'longitud',
        'fecha_creacion',
        'escudo',
        'imagen',
        'estado_virtual',
        'estado',
    ];

                                                 
    // Relaciones
    
    public function areas()
    {
        return $this->belongsTo(Areas::class, 'id_area');
    }
}
