<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Facultades;
use App\Models\Edificios;

class Facultades_edificios extends Model
{
    use HasFactory;

    protected $table = 'facultades_edificios';
    public $timestamps = false;

    protected $primaryKey = 'id_facultad_edificio';

    protected $fillable = [
        'id_facultad',
        'id_edificio',
        'fecha_asignacion',
        'estado',
    ];

                                                 
    // Relaciones
    
    public function facultades()
    {
        return $this->belongsTo(Facultades::class, 'id_facultad');
    }

                                                 
    // Relaciones
    
    public function edificios()
    {
        return $this->belongsTo(Edificios::class, 'id_edificio');
    }
}
