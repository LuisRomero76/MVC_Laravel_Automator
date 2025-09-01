<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Paises;

class Departamentos extends Model
{
    use HasFactory;

    protected $table = 'departamentos';
    public $timestamps = false;

    protected $primaryKey = 'id_departamento';

    protected $fillable = [
        'id_pais',
        'nombre',
        'estado',
    ];

                                                 
    // Relaciones
    
    public function paises()
    {
        return $this->belongsTo(Paises::class, 'id_pais');
    }
}
