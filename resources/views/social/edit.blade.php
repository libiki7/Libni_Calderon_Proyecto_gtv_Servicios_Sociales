@extends('layouts.app')

@section('title', 'Editar servicio')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <h4 class="mb-0">Editar servicio</h4>
                </div>
                <div class="card-body">
                    
                    <!-- Mostrar errores de validación -->
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <strong>¡Error!</strong> Por favor corrija los siguientes errores:
                            <ul class="mb-0 mt-2">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Formulario -->
                    <form action="{{ route('servicio.update', $servicio->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <!-- id servicio (Solo lectura) -->
                        <div class="mb-3">
                            <label for="id" class="form-label">
                                Id <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="text" 
                                class="form-control bg-light" 
                                id="id"
                                name="id" 
                                value="{{ $servicio->id }}"
                                readonly
                                disabled>
                            <small class="text-muted">_El id no se puede modificar</small>
                        </div>

                        <!-- Numero de control -->
                        <div class="mb-3">
                            <label for="no_de_control" class="form-label">
                                Numero de control <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="text" 
                                class="form-control @error('no_de_control') is-invalid @enderror" 
                                id="no_de_control" 
                                name="no_de_control" 
                                value="{{ old('no_de_control', $servicio->no_de_control) }}"
                                required>
                            @error('no_de_control')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <!-- Periodo -->
                        <div class="mb-3">
                            <label for="periodo" class="form-label">
                                periodo <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="text" 
                                class="form-control @error('periodo') is-invalid @enderror" 
                                id="periodo" 
                                name="periodo" 
                                value="{{ old('periodo', $servicio->periodo) }}"
                                required>
                            @error('periodo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Dependencia -->
                        <div class="mb-3">
                            <label for="dependencia" class="form-label">
                                Dependencia <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="text" 
                                class="form-control @error('dependencia') is-invalid @enderror" 
                                id="dependencia" 
                                name="dependencia" 
                                value="{{ old('dependencia', $servicio->dependencia) }}"
                                required>
                            @error('dependencia')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Titular -->
                        <div class="mb-3">
                            <label for="titular" class="form-label">
                                Titular <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="text" 
                                class="form-control @error('titular') is-invalid @enderror" 
                                id="titular" 
                                name="titular" 
                                value="{{ old('titular', $servicio->titular) }}"
                                required>
                            @error('titular')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Puesto-->
                        <div class="mb-3">
                            <label for="puesto" class="form-label">
                                Puesto <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="text" 
                                class="form-control @error('puesto') is-invalid @enderror" 
                                id="puesto" 
                                name="puesto" 
                                value="{{ old('puesto', $servicio->puesto) }}"
                                required>
                            @error('puesto')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <!-- Modalidad-->
                        <div class="mb-3">
                            <label for="modalidad" class="form-label">
                                Modalidad <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="text" 
                                class="form-control @error('modalidad') is-invalid @enderror" 
                                id="modalidad" 
                                name="modalidad" 
                                value="{{ old('modalidad', $servicio->modalidad) }}"
                                required>
                            @error('modalidad')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <!-- fecha_incio-->
                        <div class="mb-3">
                            <label for=fecha_incio" class="form-label">
                                fecha_incio <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="date" 
                                class="form-control @error('fecha_incio') is-invalid @enderror" 
                                id="fecha_inicio" 
                                name="fecha_inicio" 
                                value="{{ old('fecha_inicio', $servicio->fecha_inicio->format('d/m/Y')) }}"
                                required>
                            @error('fecha_inicio')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <!-- ficha termino-->
                        <div class="mb-3">
                            <label for=fecha_termino" class="form-label">
                                fecha_termino <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="date" 
                                class="form-control @error('fecha_termino') is-invalid @enderror" 
                                id="fecha_termino" 
                                name="fecha_termino" 
                                value="{{ old('fecha_termino', $servicio->fecha_termino->format('d/m/Y')) }}"
                                required>
                            @error('fecha_termino')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <!-- Actividades-->
                        <div class="mb-3">
                            <label for="actividades" class="form-label">
                                actividades <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="text" 
                                class="form-control @error('actividades') is-invalid @enderror" 
                                id="actividades" 
                                name="actividades" 
                                value="{{ old('actividades', $servicio->actividades) }}"
                                required>
                            @error('actividades')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                       <!-- tipo de programa --> 
                       <div class="mb-3">
                        <label for="tipo_programa" class="form-label">
                            Tipo de programa <span class="text-danger">*</span>
                        </label>
                        <input 
                            type="text" 
                            class="form-control @error('tipo_programa') is-invalid @enderror" 
                            id="tipo_programa" 
                            name="tipo_programa" 
                            value="{{ old('tipo_programa', $servicio->tipo_programa) }}"
                            required>
                        @error('tipo_programa')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                        <!-- domicilio_dependencia --> 
                        <div class="mb-3">
                            <label for="domicilio_dependencia" class="form-label">
                                Domicilio de la dependencia <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="text" 
                                class="form-control @error('domicilio_dependencia') is-invalid @enderror" 
                                id="domicilio_dependencia" 
                                name="domicilio_dependencia" 
                                value="{{ old('domicilio_dependencia', $servicio->domicilio_dependencia) }}"
                                required>
                            @error('domicilio_dependencia')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                         <!-- Responsable-->
                         <div class="mb-3">
                            <label for="responsable" class="form-label">
                                responsable <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="text" 
                                class="form-control @error('responsable') is-invalid @enderror" 
                                id="responsable" 
                                name="responsable" 
                                value="{{ old('responsable', $servicio->responsable) }}"
                                required>
                            @error('responsable')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <!-- Ciudad-->
                        <div class="mb-3">
                            <label for="ciudad" class="form-label">
                                ciudad <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="text" 
                                class="form-control @error('ciudad') is-invalid @enderror" 
                                id="ciudad" 
                                name="ciudad" 
                                value="{{ old('ciudad', $servicio->ciudad) }}"
                                required>
                            @error('ciudad')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <!-- Estado-->
                        <div class="mb-3">
                            <label for="estado" class="form-label">
                                estado <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="text" 
                                class="form-control @error('estado') is-invalid @enderror" 
                                id="estado" 
                                name="estado" 
                                value="{{ old('estado', $servicio->estado) }}"
                                required>
                            @error('estado')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <!-- Folio-->
                        <div class="mb-3">
                            <label for="folio" class="form-label">
                                folio <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="text" 
                                class="form-control @error('folio') is-invalid @enderror" 
                                id="folio" 
                                name="folio" 
                                value="{{ old('folio', $servicio->folio) }}"
                                required>
                            @error('folio')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <!-- Aceptado-->
                        <div class="mb-3">
                            <label for="aceptado" class="form-label">
                                aceptado <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="text" 
                                class="form-control @error('aceptado') is-invalid @enderror" 
                                id="aceptado" 
                                name="aceptado" 
                                value="{{ old('aceptado', $servicio->aceptado) }}"
                                required>
                            @error('aceptado')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <!-- Motivo-->
                        <div class="mb-3">
                            <label for="motivo" class="form-label">
                                motivo <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="text" 
                                class="form-control @error('motivo') is-invalid @enderror" 
                                id="motivo" 
                                name="motivo" 
                                value="{{ old('motivo', $servicio->motivo) }}"
                                required>
                            @error('motivo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <!-- Observaciones-->
                        <div class="mb-3">
                            <label for="observaciones" class="form-label">
                                observaciones <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="text" 
                                class="form-control @error('observaciones') is-invalid @enderror" 
                                id="observaciones" 
                                name="observaciones" 
                                value="{{ old('observaciones', $servicio->observaciones) }}"
                                required>
                            @error('observaciones')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <!-- Acreditado-->
                        <div class="mb-3">
                            <label for="acreditado" class="form-label">
                                acreditado <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="text" 
                                class="form-control @error('acreditado') is-invalid @enderror" 
                                id="acreditado" 
                                name="acreditado" 
                                value="{{ old('acreditado', $servicio->acreditado) }}"
                                required>
                            @error('acreditado')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        
                    

                        <!-- Información adicional -->
                        <div class="alert alert-info">
                            <small>
                                <strong>Fecha de creación:</strong> {{ $servicio->created_at->format('d/m/Y') }}<br>
                                <strong>Última actualización:</strong> {{ $servicio->updated_at->format('d/m/Y') }}

                            </small>
                        </div>

                        <!-- Botones -->
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="{{ route('servicio.index') }}" class="btn btn-secondary">
                                <i class="bi bi-x-circle"></i> Cancelar
                            </a>
                            <button type="submit" class="btn btn-warning">
                                <i class="bi bi-save"></i> Actualizar Servicio
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
