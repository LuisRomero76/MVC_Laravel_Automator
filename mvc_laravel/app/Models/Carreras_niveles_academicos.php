<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Carreras_niveles_academicos extends Model
{
    use HasFactory;

    protected $table = 'carreras_niveles_academicos';
    public $timestamps = false;

    protected $primaryKey = 'id_carrera_nivel_academico';

    protected $fillable = [
        'nombre',
        'descripcion',
        'estado',
    ];
}
