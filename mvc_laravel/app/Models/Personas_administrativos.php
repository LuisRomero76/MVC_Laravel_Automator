<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Personas;

class Personas_administrativos extends Model
{
    use HasFactory;

    protected $table = 'personas_administrativos';
    public $timestamps = false;

    protected $primaryKey = 'id_persona_administrativo';

    protected $fillable = [
        'id_persona',
        'cargo',
        'fecha',
        'estado',
    ];

                                                 
    // Relaciones
    
    public function personas()
    {
        return $this->belongsTo(Personas::class, 'id_persona');
    }
}
