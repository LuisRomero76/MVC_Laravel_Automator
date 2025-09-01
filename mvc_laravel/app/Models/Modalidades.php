<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Modalidades extends Model
{
    use HasFactory;

    protected $table = 'modalidades';
    public $timestamps = false;

    protected $primaryKey = 'id_modalidad';

    protected $fillable = [
        'nombre',
        'descripcion',
        'estado',
    ];
}
