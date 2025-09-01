<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Posgrados_transacciones;
use App\Models\Posgrados_contratos_detalles;

class Posgrados_transacciones_detalles extends Model
{
    use HasFactory;

    protected $table = 'posgrados_transacciones_detalles';
    public $timestamps = false;

    protected $primaryKey = 'id_posgrado_transaccion_detalle';

    protected $fillable = [
        'id_posgrado_transaccion',
        'id_posgrado_contrato_detalle',
        'fecha_deposito',
        'numero_deposito',
        'monto_deposito',
        'fotografia_deposito',
        'usado_transaccion',
        'estado',
    ];

                                                 
    // Relaciones
    
    public function posgrados_transacciones()
    {
        return $this->belongsTo(Posgrados_transacciones::class, 'id_posgrado_transaccion');
    }

                                                 
    // Relaciones
    
    public function posgrados_contratos_detalles()
    {
        return $this->belongsTo(Posgrados_contratos_detalles::class, 'id_posgrado_contrato_detalle');
    }
}
