<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Niveles_academicos;
use App\Models\Tramites_documentos;

class Niveles_academicos_tramites_documentos extends Model
{
    use HasFactory;

    protected $table = 'niveles_academicos_tramites_documentos';
    public $timestamps = false;

    protected $primaryKey = 'id_nivel_academico_tramite_documento';

    protected $fillable = [
        'id_nivel_academico',
        'id_tramite_documento',
        'fecha',
        'estado',
    ];

                                                 
    // Relaciones
    
    public function niveles_academicos()
    {
        return $this->belongsTo(Niveles_academicos::class, 'id_nivel_academico');
    }

                                                 
    // Relaciones
    
    public function tramites_documentos()
    {
        return $this->belongsTo(Tramites_documentos::class, 'id_tramite_documento');
    }
}
