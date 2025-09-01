<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Personas;
use App\Models\Roles;

class Tipos_personas extends Model
{
    use HasFactory;

    protected $table = 'tipos_personas';
    public $timestamps = false;

    protected $primaryKey = 'id_tipo_persona';

    protected $fillable = [
        'id_persona',
        'id_rol',
        'tipo',
        'estado',
    ];

                                                 
    // Relaciones
    
    public function personas()
    {
        return $this->belongsTo(Personas::class, 'id_persona');
    }

                                                 
    // Relaciones
    
    public function roles()
    {
        return $this->belongsTo(Roles::class, 'id_rol');
    }
}
