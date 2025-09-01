<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tipos_ambientes extends Model
{
    use HasFactory;

    protected $table = 'tipos_ambientes';
    public $timestamps = false;

    protected $primaryKey = 'id_tipo_ambiente';

    protected $fillable = [
        'nombre',
        'estado',
    ];
}
