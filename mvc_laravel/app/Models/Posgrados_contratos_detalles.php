<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Posgrados_contratos;
use App\Models\Cuentas_cargos_conceptos_posgrados;

class Posgrados_contratos_detalles extends Model
{
    use HasFactory;

    protected $table = 'posgrados_contratos_detalles';
    public $timestamps = false;

    protected $primaryKey = 'id_posgrado_contrato_detalle';

    protected $fillable = [
        'id_posgrado_contrato',
        'id_cuenta_cargo_concepto_posgrado',
        'pagado',
        'monto_pagado',
        'monto_adeudado',
        'estado',
    ];

                                                 
    // Relaciones
    
    public function posgrados_contratos()
    {
        return $this->belongsTo(Posgrados_contratos::class, 'id_posgrado_contrato');
    }

                                                 
    // Relaciones
    
    public function cuentas_cargos_conceptos_posgrados()
    {
        return $this->belongsTo(Cuentas_cargos_conceptos_posgrados::class, 'id_cuenta_cargo_concepto_posgrado');
    }
}
