<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Campus;

class Edificios extends Model
{
    use HasFactory;

    protected $table = 'edificios';
    public $timestamps = false;

    protected $primaryKey = 'id_edificio';

    protected $fillable = [
        'id_campu',
        'nombre',
        'direccion',
        'latitud',
        'longitud',
        'imagen',
        'estado',
    ];

                                                 
    // Relaciones
    
    public function campus()
    {
        return $this->belongsTo(Campus::class, 'id_campu');
    }
}
