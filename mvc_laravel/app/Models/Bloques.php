<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Edificios;

class Bloques extends Model
{
    use HasFactory;

    protected $table = 'bloques';
    public $timestamps = false;

    protected $primaryKey = 'id_bloque';

    protected $fillable = [
        'id_edificio',
        'nombre',
        'imagen',
        'estado',
    ];

                                                 
    // Relaciones
    
    public function edificios()
    {
        return $this->belongsTo(Edificios::class, 'id_edificio');
    }
}
