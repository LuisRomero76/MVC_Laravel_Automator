<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Roles;
use App\Models\Menus_principales;

class Roles_menus_principales extends Model
{
    use HasFactory;

    protected $table = 'roles_menus_principales';
    public $timestamps = false;

    protected $primaryKey = 'id_rol_menu_principal';

    protected $fillable = [
        'id_rol',
        'id_menu_principal',
        'estado',
    ];

                                                 
    // Relaciones
    
    public function roles()
    {
        return $this->belongsTo(Roles::class, 'id_rol');
    }

                                                 
    // Relaciones
    
    public function menus_principales()
    {
        return $this->belongsTo(Menus_principales::class, 'id_menu_principal');
    }
}
