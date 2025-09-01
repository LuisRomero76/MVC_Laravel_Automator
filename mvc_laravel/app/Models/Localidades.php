<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Provincias;

class Localidades extends Model
{
    use HasFactory;

    protected $table = 'localidades';
    public $timestamps = false;

    protected $primaryKey = 'id_localidad';

    protected $fillable = [
        'id_provincia',
        'nombre',
        'estado',
    ];

                                                 
    // Relaciones
    
    public function provincias()
    {
        return $this->belongsTo(Provincias::class, 'id_provincia');
    }
}
