<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Modulos;

class Menus_principales extends Model
{
    use HasFactory;

    protected $table = 'menus_principales';
    public $timestamps = false;

    protected $primaryKey = 'id_menu_principal';

    protected $fillable = [
        'id_modulo',
        'nombre',
        'icono',
        'orden',
        'estado',
    ];

                                                 
    // Relaciones
    
    public function modulos()
    {
        return $this->belongsTo(Modulos::class, 'id_modulo');
    }
}
