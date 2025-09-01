<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Posgrado_niveles extends Model
{
    use HasFactory;

    protected $table = 'posgrado_niveles';
    public $timestamps = false;

    protected $primaryKey = 'id_posgrado_nivel';

    protected $fillable = [
        'nombre',
        'descripcion',
        'estado',
    ];
}
