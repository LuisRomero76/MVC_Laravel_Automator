<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cuentas_conceptos extends Model
{
    use HasFactory;

    protected $table = 'cuentas_conceptos';
    public $timestamps = false;

    protected $primaryKey = 'id_cuenta_concepto';

    protected $fillable = [
        'nombre',
        'descripcion',
        'estado',
    ];
}
