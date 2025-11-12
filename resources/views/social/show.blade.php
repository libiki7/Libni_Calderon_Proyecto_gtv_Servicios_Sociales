@extends('layouts.app')

@section('title', 'Detalle servicio')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Detalle de Servicio</h4>
                    <div>
                        <a href="{{ route('servicio.edit', $servicio->id) }}"
                           class="btn btn-sm btn-warning"
                            <i class="bi bi-pencil"></i> Editar
                        </a>
                        <a href="{{ route('servicio.index') }}" 
                           class="btn btn-sm btn-secondary">
                            <i class="bi bi-arrow-left"></i> Volver
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tbody>
                            <tr>
                                <th width="30%" class="bg-light">id</th>
                                <td>{{ $servicio->id }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">No de control</th>
                                <td>{{ $servicio->no_de_control }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Periodo</th>
                                <td>
                                    {{ $servicio->periodo}}
                                    
                                </td>
                            </tr>
                            <tr>
                                <th class="bg-light">Dependencia</th>
                                <td>
                                    {{ $servicio->dependencia}}
                                   
                                </td>
                            </tr>
                            <tr>
                                <th class="bg-light">Titular</th>
                                <td>{{ $servicio->titular }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Puesto</th>
                                <td>{{ $servicio->puesto}}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Programa</th>
                                <td>{{ $servicio->programa}}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Modalidad</th>
                                <td>{{ $servicio->modalidad}}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Fecha de inicio</th>
                                <td>{{ $servicio->fecha_inicio}}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Fecha de termino</th>
                                <td>{{ $servicio->fecha_termino}}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Actividades</th>
                                <td>{{ $servicio->actividades}}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Tipo de programa</th>
                                <td>{{ $servicio->tipo_programa}}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Domicilio de la dependencia</th>
                                <td>{{ $servicio->domicilio_dependencia}}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Responsable</th>
                                <td>{{ $servicio->responsable}}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Ciudad</th>
                                <td>{{ $servicio->ciudad}}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Estado</th>
                                <td>{{ $servicio->estado}}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Folio</th>
                                <td>{{ $servicio->folio}}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Aceptado</th>
                                <td>{{ $servicio->aceptado}}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Motivo</th>
                                <td>{{ $servicio->motivo}}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Observaciones</th>
                                <td>{{ $servicio->observaciones}}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Acreditado</th>
                                <td>{{ $servicio->acreditado}}</td>
                            </tr>
                        </tbody>
                    </table>

                    <!-- Botón de eliminar -->
                    <div class="mt-3">
                        <form action="{{ route('servicio.destroy', $servicio->id) }}" 
                              method="POST" 
                              onsubmit="return confirm('¿Está seguro de eliminar este servicio?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="bi bi-trash"></i> Eliminar servicio
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
