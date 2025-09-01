<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Universidades;

class Configuraciones extends Model
{
    use HasFactory;

    protected $table = 'configuraciones';
    public $timestamps = false;

    protected $primaryKey = 'id_configuracion';

    protected $fillable = [
        'id_universidad',
        'tipo',
        'descripcion',
        'estado',
    ];

                                                 
    // Relaciones
    
    public function universidades()
    {
        return $this->belongsTo(Universidades::class, 'id_universidad');
    }
}
