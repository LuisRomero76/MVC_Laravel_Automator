<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Emision_cedulas extends Model
{
    use HasFactory;

    protected $table = 'emision_cedulas';
    public $timestamps = false;

    protected $primaryKey = 'id_emision_cedula';

    protected $fillable = [
        'nombre',
        'descripcion',
        'estado',
    ];
}
