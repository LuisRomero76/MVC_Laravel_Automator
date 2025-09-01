<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Extractos_bancarios extends Model
{
    use HasFactory;

    protected $table = 'extractos_bancarios';
    public $timestamps = false;

    protected $primaryKey = 'id_extracto_bancario';

    protected $fillable = [
        'nombre_completo',
        'carnet_identidad',
        'numero_codigo',
        'monto',
        'fecha',
        'hora',
        'procesando',
        'estado',
    ];
}
