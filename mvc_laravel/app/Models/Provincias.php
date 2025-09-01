<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Departamentos;

class Provincias extends Model
{
    use HasFactory;

    protected $table = 'provincias';
    public $timestamps = false;

    protected $primaryKey = 'id_provincia';

    protected $fillable = [
        'id_departamento',
        'nombre',
        'estado',
    ];

                                                 
    // Relaciones
    
    public function departamentos()
    {
        return $this->belongsTo(Departamentos::class, 'id_departamento');
    }
}
