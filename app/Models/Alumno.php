<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Alumno extends Model
{
    use HasFactory;

    protected $table = 'servicios';

    protected $primaryKey = 'no_de_control';

    protected $keyType = 'string';

    protected $fillable = [
'carrera',
'reticula',
'especialidad',
'nivel_escolar',
'semestre',
'clave_interna',
'estatus_alumno',
'plan_de_estudios',
'apellido_paterno',
'apellido_materno',
'nombre_alumno',
'curp_alumno',
'fecha_nacimiento',
'sexo',
'estado_civil',
'tipo_ingreso',
'periodo_ingreso_it',
'ultimo_periodo_inscrito',
'promedio_periodo_anterior',
'promedio_aritmetico_acumulado',
'creditos_aprobados',
'creditos_cursados',
'promedio_final_alcanzado',
'tipo_servicio_medico',
'clave_servicio_medico',
'escuela_procedencia',
'tipo_escuela',
'domicilio_escuela',
'entidad_procedencia',
'ciudad_procedencia',
'correo_electronico',
'periodos_revalidacion',
'indice_reprobacion_acumulado',
'becado_por',
'nip',
'tipo_alumno',
'nacionalidad',
'usuario',
'fecha_actualizacion',
'folio',
'fecha_titulacion',
'opcion_titulacion',
'estatus_alumno_fecha',
'estatus_alumno_usuario',
'estatus_alumno_anterior',
'periodo_titulacion',
    ];
}
