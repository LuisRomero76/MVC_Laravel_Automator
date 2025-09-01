<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Posgrados_programas;

class Cuentas_cargos_posgrados extends Model
{
    use HasFactory;

    protected $table = 'cuentas_cargos_posgrados';
    public $timestamps = false;

    protected $primaryKey = 'id_cuenta_cargo_posgrado';

    protected $fillable = [
        'id_posgrado_programa',
        'nombre',
        'numero_formulario',
        'estado',
    ];

                                                 
    // Relaciones
    
    public function posgrados_programas()
    {
        return $this->belongsTo(Posgrados_programas::class, 'id_posgrado_programa');
    }
}
