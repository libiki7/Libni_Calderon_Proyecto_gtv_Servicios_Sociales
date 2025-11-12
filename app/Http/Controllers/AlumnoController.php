<?php

namespace App\Http\Controllers;

use App\Models\Alumno;
use Illuminate\Http\Request;

class AlumnoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $alumno = Alumno::all();

        return view('alumno.index', compact('Alumno'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('alumno.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $ValidatedData = $request->validate([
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
],
        
);
    
}

    /**
     * Display the specified resource.
     */
    public function show(Alumno $alumno)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Alumno $alumno)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Alumno $alumno)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Alumno $alumno)
    {
        //
    }
}
