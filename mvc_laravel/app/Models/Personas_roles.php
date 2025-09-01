<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Personas;
use App\Models\Roles;

class Personas_roles extends Model
{
    use HasFactory;

    protected $table = 'personas_roles';
    public $timestamps = false;

    protected $primaryKey = 'id_persona_rol';

    protected $fillable = [
        'id_persona',
        'id_rol',
        'fecha_asignacion',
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
