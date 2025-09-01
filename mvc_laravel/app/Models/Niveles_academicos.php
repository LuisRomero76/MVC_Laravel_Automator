<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Niveles_academicos extends Model
{
    use HasFactory;

    protected $table = 'niveles_academicos';
    public $timestamps = false;

    protected $primaryKey = 'id_nivel_academico';

    protected $fillable = [
        'nombre',
        'descripcion',
        'estado',
    ];
}
