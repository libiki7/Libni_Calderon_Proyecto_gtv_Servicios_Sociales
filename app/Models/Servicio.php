<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Servicio extends Model
{
    use HasFactory;

    protected $table = 'servicio';

    protected $primaryKey = 'id';

    public $incrementing = true;

    protected $keyType = 'integer';
    
    protected $fillable = [ 
        'no_de_control',
        'periodo',
        'dependencia',
        'titular',
        'puesto',
        'programa',
        'modalidad',
        'fecha_inicio',
        'fecha_termino',
        'actividades',
        'tipo_programa',
        'domicilio_dependencia',
        'responsable',
        'ciudad',
        'estado',
        'folio',
        'aceptado',
        'motivo',
        'observaciones',
        'acreditado',
    ];
    
    protected $casts = [
        'fecha_inicio' => 'date',  // Corregido
        'fecha_termino'=> 'date',
    ];
}

