<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Posgrados_transacciones_detalles;

class Montos_excedentes extends Model
{
    use HasFactory;

    protected $table = 'montos_excedentes';
    public $timestamps = false;

    protected $primaryKey = 'id_monto_exedente';

    protected $fillable = [
        'id_posgrado_transaccion_detalle',
        'monto_excedente',
        'procesando',
        'estado',
    ];

                                                 
    // Relaciones
    
    public function posgrados_transacciones_detalles()
    {
        return $this->belongsTo(Posgrados_transacciones_detalles::class, 'id_posgrado_transaccion_detalle');
    }
}
