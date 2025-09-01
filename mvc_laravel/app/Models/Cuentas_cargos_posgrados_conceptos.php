<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Cuentas_cargos_posgrados;
use App\Models\Cuentas_conceptos;

class Cuentas_cargos_posgrados_conceptos extends Model
{
    use HasFactory;

    protected $table = 'cuentas_cargos_posgrados_conceptos';
    public $timestamps = false;

    protected $primaryKey = 'id_cuenta_cargo_posgrado_concepto';

    protected $fillable = [
        'id_cuenta_cargo_posgrado',
        'id_cuenta_concepto',
        'tiene_descuento',
        'estado',
    ];

                                                 
    // Relaciones
    
    public function cuentas_cargos_posgrados()
    {
        return $this->belongsTo(Cuentas_cargos_posgrados::class, 'id_cuenta_cargo_posgrado');
    }

                                                 
    // Relaciones
    
    public function cuentas_conceptos()
    {
        return $this->belongsTo(Cuentas_conceptos::class, 'id_cuenta_concepto');
    }
}
