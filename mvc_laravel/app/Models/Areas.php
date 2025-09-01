<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Universidades;

class Areas extends Model
{
    use HasFactory;

    protected $table = 'areas';
    public $timestamps = false;

    protected $primaryKey = 'id_area';

    protected $fillable = [
        'id_universidad',
        'nombre',
        'nombre_abreviado',
        'estado',
    ];

                                                 
    // Relaciones
    
    public function universidades()
    {
        return $this->belongsTo(Universidades::class, 'id_universidad');
    }
}
