<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Servicio;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ServivieController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        $Servicio = Servicio::all();
        return response()->json($Servicio);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Tomar datos en JSON o form-data
        $data = $request->json()->all() ?: $request->all();

        $validator = Validator::make($data, [

            'no_de_control'=> 'required|string|max:10',
            'periodo'=> 'required|string|max:50',
            'dependencia' =>'required|string|max:100',
            'titular' =>'required|string|max:50',
            'puesto' =>'string|max:50',
            'programa'=>'required|string|max:250',
            'modalidad' =>'nullable|string|max:50',
            'fecha_inicio' =>'required|date',
            'fecha_termino' =>'required|date',
            'actividades' =>'string|max:255',
            'tipo_programa' =>'required|string|max:10',
            'domicilio_dependencia' =>'required|string|max:100',
            'responsable' =>'string|max:50',
            'ciudad' =>'required|string|max:50',
            'estado'=>'required|string|max:50',
            'folio' =>'required|string|max:20',
            'aceptado'=>'nullable|string|max:2',
            'motivo'=>'string|max:250',
            'observaciones' =>'string|max:255',
            'acreditado'=>'string|max:5',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $Servicio = Servicio::create($validator->validated());
        return response()->json($Servicio, 201);
    }
    

    /**
     * Display the specified resource.
     */
    public function show(string $id): JsonResponse
    {
        try {
            $Servicio = Servicio::findOrFail($id);
            return response()->json($Servicio);
        } catch (ModelNotFoundException $e) {
            return response()->json(['error' => 'Servicio no encontrado'], 404);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $servicio= Servicio::findOrFail($id);
        //validar datos
        //dd($request);
        $validatedData = $request->validate([
            'no_de_control'=> 'required|string|max:10',
            'periodo'=> 'required|string|max:50',
            'dependencia' =>'required|string|max:100',
            'titular' =>'required|string|max:50',
            'puesto' =>'string|max:50',
            'programa'=>'string|max:250',
            'modalidad' =>'nullable|string|max:50',
            'fecha_inicio' =>'required|date',
            'fecha_termino' =>'required|date',
            'actividades' =>'string|max:255',
            'tipo_programa' =>'string|max:10',
            'domicilio_dependencia' =>'required|string|max:100',
            'responsable' =>'string|max:50',
            'ciudad' =>'required|string|max:50',
            'estado'=>'required|string|max:50',
            'folio' =>'required|string|max:20',
            'aceptado'=>'nullable|string|max:2',
            'motivo'=>'string|max:250',
            'observaciones' =>'string|max:255',
            'acreditado'=>'string|max:5'
            
        ], [
            'no_de_control'=>'El número de control es obligatorio',
            'dependencia'=> 'El nombre de la dependencia es obligatorio',
            'titular' => 'El nombre del titular es obligatorio',
            'puesto' =>'El número de puesto es obligatorio',
            'programa'=> 'El nombre del programa es obligatorio',
            'modalidad' => 'La modalidad es obligatoria',
            'fecha_inicio' => 'La fecha inicio es obligatoria',
            'fecha_termino' => 'La fecha termino es obligatoria',
            'actividades' => 'Las actividades son obligatorias',
            'tipo_programa' => 'El tipo de programa es obligatorio',
            'domicilio_dependencia' => 'El domicilio de la dependencia es obligatoria',
            'responsable'=> 'El nombre responsable es obligatorio',
            'ciudad' => 'La ciudad es obligatoria',
            'estado'=> 'El estado es obligatorio',
            'folio' => 'El folio es obligatorio',
            'aceptado'=> 'Aceptado es obligatorio',
            'motivo'=> 'El motivo es obligatorio',
            'observaciones' => 'Las observaciones son obligatorias',
            'acreditado'=> 'El acreditado es obligatorio',
        ]);
        $servicio = Servicio::findOrFail($id);
        $servicio->update($request->all());
        return response()->json($servicio);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): JsonResponse
    {
        Servicio::findOrFail($id)->delete();
        return response()->json(null, 204);
    }

}
