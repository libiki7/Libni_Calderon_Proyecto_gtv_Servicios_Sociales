<?php

namespace App\Http\Controllers;

use App\Models\Servicio;
use Illuminate\Http\Request;
use Livewire\Attributes\Validate;

class ServicioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $servicio = Servicio::orderBy('id')->get();

        return view('social.index', compact('servicio'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('social.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        
       $ValidatedData = $request->validate([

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
       ],[

       'no_de_control'=>'El número de control es obligatorio',
        'dependencia'=> 'El nombre de la dependencia es obligatorio',
        'titular' => 'El nombre del titular es obligatorio',
        'puesto' =>'El número de puesto es obligatorio',
        'programa'=> 'El programa es obligatorio',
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
     try {
        // Crear el nueva servicio
        Servicio::create($ValidatedData);

        // Redireccionar con mensaje de éxito
        return redirect()
            ->route('servicio.index')
            ->with('success', 'servicio creado exitosamente');
            
    } catch (\Exception $e) {
        // Redireccionar con mensaje de error
        return redirect()
            ->back()
            ->withInput()
            ->with('error', 'Error al crear el servicio: ' . $e->getMessage());
    }

        
    }

    /**
     * Display the specified resource.
     */
    public function show(Servicio $servicio)
{
    return view('social.show', compact('servicio'));
}


    

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $servicio= Servicio::findOrFail($id);
        return view('social.edit', compact('servicio'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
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
            'acreditado'=>'string|max:5',
            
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

        try {
            // Actualizar el servicio
            $servicio->update($validatedData);

            return redirect()
                ->route('servicio.index')
                ->with('success', 'El servicio fue actualizado exitosamente');
                
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Error al actualizar el servicio: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     * Función DELETE - Eliminar servicio
     */
    public function destroy ($id)
    {
        try {
            $servicio = Servicio::findOrFail($id);
            $nombre = $servicio->nombre;
            
            $servicio->delete();

            return redirect()
                ->route('servicio.index')
                ->with('success', "El servicio '$nombre' fue eliminado exitosamente");
                
        } catch (\Exception $e) {
            return redirect()
                ->route('servicio.index')
                ->with('error', 'Error al eliminar el servicio: ' . $e->getMessage());
                
        }
    }


}