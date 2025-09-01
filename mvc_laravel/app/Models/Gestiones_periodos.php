<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gestiones_periodos extends Model
{
    use HasFactory;

    protected $table = 'gestiones_periodos';
    public $timestamps = false;

    protected $primaryKey = 'id_gestion_periodo';

    protected $fillable = [
        'gestion',
        'periodo',
        'tipo',
        'estado',
    ];
}
