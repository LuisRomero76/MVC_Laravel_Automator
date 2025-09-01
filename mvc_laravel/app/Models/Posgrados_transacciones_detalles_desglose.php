<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Posgrados_contratos_detalles;
use App\Models\Posgrados_transacciones_detalles;

class Posgrados_transacciones_detalles_desglose extends Model
{
    use HasFactory;

    protected $table = 'posgrados_transacciones_detalles_desglose';
    public $timestamps = false;

    protected $primaryKey = 'id_transaccion_desglose';

    protected $fillable = [
        'id_posgrado_contrato_detalle',
        'id_posgrado_transaccion_detalle',
        'monto_desglosado',
        'descripcion',
        'estado',
    ];

                                                 
    // Relaciones
    
    public function posgrados_contratos_detalles()
    {
        return $this->belongsTo(Posgrados_contratos_detalles::class, 'id_posgrado_contrato_detalle');
    }

                                                 
    // Relaciones
    
    public function posgrados_transacciones_detalles()
    {
        return $this->belongsTo(Posgrados_transacciones_detalles::class, 'id_posgrado_transaccion_detalle');
    }
}
