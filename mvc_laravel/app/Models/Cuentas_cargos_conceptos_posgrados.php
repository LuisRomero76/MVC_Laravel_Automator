<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Cuentas_cargos_posgrados_conceptos;

class Cuentas_cargos_conceptos_posgrados extends Model
{
    use HasFactory;

    protected $table = 'cuentas_cargos_conceptos_posgrados';
    public $timestamps = false;

    protected $primaryKey = 'id_cuenta_cargo_concepto_posgrado';

    protected $fillable = [
        'id_cuenta_cargo_posgrado_concepto',
        'costo',
        'porcentaje',
        'descuento',
        'monto_pagar',
        'fecha',
        'desglose',
        'estado',
    ];

                                                 
    // Relaciones
    
    public function cuentas_cargos_posgrados_conceptos()
    {
        return $this->belongsTo(Cuentas_cargos_posgrados_conceptos::class, 'id_cuenta_cargo_posgrado_concepto');
    }
}
