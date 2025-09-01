<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sexos extends Model
{
    use HasFactory;

    protected $table = 'sexos';
    public $timestamps = false;

    protected $primaryKey = 'id_sexo';

    protected $fillable = [
        'nombre',
        'estado',
    ];
}
