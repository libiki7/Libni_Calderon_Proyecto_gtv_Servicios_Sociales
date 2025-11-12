@extends('layouts.app')

@section('title', 'Servicio')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col">
            <h2>Lista de Servicios</h2>
        </div>
        <div class="col text-end">
            <a href="{{ route('servicio.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Nuevo Servicio
            </a>
        </div>
    </div>

    <!-- Mensajes de éxito/error -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Tabla de servicios -->
    <div class="card">
        <div class="card-body">
            @if(isset($servicio) && $servicio->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>No. Control</th>
                                <th>Periodo</th>
                                <th>Dependencia</th>
                                <th>Titular</th>
                                <th>Modalidad</th>
                                <th>Fecha Inicio</th>
                                <th>Fecha Término</th>
                                <th>Ciudad</th>
                                <th>Estado</th>
                                <th>Folio</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($servicio as $item)
                                <tr>
                                    <td>{{ $item->no_de_control }}</td>
                                    <td>{{ $item->periodo }}</td>
                                    <td>{{ $item->dependencia }}</td>
                                    <td>{{ $item->titular }}</td>
                                    <td>{{ $item->modalidad }}</td>
                                    <td>{{ $item->fecha_inicio ? $item->fecha_inicio->format('d/m/Y') : 'N/A' }}</td>
                                    <td>{{ $item->fecha_termino ? $item->fecha_termino->format('d/m/Y') : 'N/A' }}</td>
                                    <td>{{ $item->ciudad }}</td>
                                    <td>{{ $item->estado }}</td>
                                    <td>{{ $item->folio }}</td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('servicio.show', $item->id) }}" class="btn btn-sm btn-info">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="{{ route('servicio.edit', $item->id) }}" class="btn btn-sm btn-warning">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <form action="{{ route('servicio.destroy', $item->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" 
                                                    onclick="return confirm('¿Está seguro de eliminar este servicio?')">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="alert alert-info">
                    <i class="bi bi-info-circle"></i> No hay servicios registrados.
                    <a href="{{ route('servicio.create') }}">Crear el primero</a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection