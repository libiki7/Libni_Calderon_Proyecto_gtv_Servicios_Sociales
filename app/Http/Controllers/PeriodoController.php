<?php

namespace App\Http\Controllers;
use App\Models\PeriodoEscolar;
use Illuminate\Http\Request;

class PeriodoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $periodo = PeriodoEscolar::all();

        return view('periodo.index', compact('periodoEscolar'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('PeriodoEscolar.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $ValidatedData = $request->validate([
        'periodo',
        'identificacion_larga', 
        'identificacion_corta',
        'fecha_inicio',
        'fecha_termino',
        'inicio_vacacional_ss',
        'termino_vacacional_ss',
        'num_dias_clase',
        'inicio_especial',
        'fin_especial',
        'cierre_horarios',
        'cierre_seleccion',
        'inicio_enc_estudiantil',
        'fin_enc_estudiantil',
        'inicio_sele_alumnos',
        'fin_sele_alumnos',
        'inicio_vacacional',
        'termino_vacacional',
        'parcial1_inicio',
        'parcial1_fin',
        'parcial2_inicio',
        'parcial2_fin',
        'parcial3_inicio',
        'parcial3_fin',
        'filtro',
        'nota_resp',
        'nota',
        'inicio_cal_docentes',
        'fin_cal_docentes',  
    ],        
      );

     }

    /**
     * Display the specified resource.
     */
    public function show(PeriodoEscolar $periodo)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PeriodoEscolar $periodo)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PeriodoEscolar $periodo)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PeriodoEscolar $periodo)
    {
        //
    }
}
