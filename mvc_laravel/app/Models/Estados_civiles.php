<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Estados_civiles extends Model
{
    use HasFactory;

    protected $table = 'estados_civiles';
    public $timestamps = false;

    protected $primaryKey = 'id_estado_civil';

    protected $fillable = [
        'nombre',
        'estado',
    ];
}
