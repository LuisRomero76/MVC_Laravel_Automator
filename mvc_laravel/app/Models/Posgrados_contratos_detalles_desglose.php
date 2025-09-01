<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Posgrados_contratos_detalles;

class Posgrados_contratos_detalles_desglose extends Model
{
    use HasFactory;

    protected $table = 'posgrados_contratos_detalles_desglose';
    public $timestamps = false;

    protected $primaryKey = 'id_posgrado_desglose';

    protected $fillable = [
        'id_posgrado_contrato_detalle',
        'monto',
        'descripcion',
        'pagado',
        'estado',
    ];

                                                 
    // Relaciones
    
    public function posgrados_contratos_detalles()
    {
        return $this->belongsTo(Posgrados_contratos_detalles::class, 'id_posgrado_contrato_detalle');
    }
}
