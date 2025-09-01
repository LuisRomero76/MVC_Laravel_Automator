<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Horas_clases extends Model
{
    use HasFactory;

    protected $table = 'horas_clases';
    public $timestamps = false;

    protected $primaryKey = 'id_hora_clase';

    protected $fillable = [
        'numero',
        'hora_inicio',
        'hora_fin',
        'estado',
    ];
}
