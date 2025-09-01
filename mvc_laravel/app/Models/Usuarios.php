<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Personas;

class Usuarios extends Model
{
    use HasFactory;

    protected $table = 'usuarios';
    public $timestamps = false;

    protected $primaryKey = 'id_usuario';

    protected $fillable = [
        'id_persona',
        'nombreemail',
        'password',
        'tipo',
        'fecha',
        'fecha_finalizacion',
        'observacion',
        'estado',
    ];

                                                 
    // Relaciones
    
    public function personas()
    {
        return $this->belongsTo(Personas::class, 'id_persona');
    }
}
