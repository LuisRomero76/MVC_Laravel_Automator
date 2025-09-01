<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tramites_documentos extends Model
{
    use HasFactory;

    protected $table = 'tramites_documentos';
    public $timestamps = false;

    protected $primaryKey = 'id_tramite_documento';

    protected $fillable = [
        'nombre',
        'descripcion',
        'estado',
    ];
}
