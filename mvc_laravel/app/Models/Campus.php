<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Campus extends Model
{
    use HasFactory;

    protected $table = 'campus';
    public $timestamps = false;

    protected $primaryKey = 'id_campu';

    protected $fillable = [
        'nombre',
        'direccion',
        'poligono',
        'latitud',
        'longitud',
        'imagen',
        'estado',
    ];
}
