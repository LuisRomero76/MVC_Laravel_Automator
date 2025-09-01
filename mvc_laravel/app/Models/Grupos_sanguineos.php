<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Grupos_sanguineos extends Model
{
    use HasFactory;

    protected $table = 'grupos_sanguineos';
    public $timestamps = false;

    protected $primaryKey = 'id_grupo_sanguineo';

    protected $fillable = [
        'nombre',
        'estado',
    ];
}
