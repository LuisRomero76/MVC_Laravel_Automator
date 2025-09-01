<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Menus_principales;

class Menus extends Model
{
    use HasFactory;

    protected $table = 'menus';
    public $timestamps = false;

    protected $primaryKey = 'id_menu';

    protected $fillable = [
        'id_menu_principal',
        'nombre',
        'directorio',
        'icono',
        'imagen',
        'color',
        'orden',
        'estado',
    ];

                                                 
    // Relaciones
    
    public function menus_principales()
    {
        return $this->belongsTo(Menus_principales::class, 'id_menu_principal');
    }
}
