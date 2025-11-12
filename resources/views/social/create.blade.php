@extends('layouts.app')

@section('title', 'Nuevo Servicio')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Nuevo Servicio</h4>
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
                    <form action="{{ route('servicio.store') }}" method="POST">
                        @csrf
                        
                        <!-- No_de_control -->
                        <div class="mb-3">
                            <label for="no_de_control" class="form-label">
                                Clave del numero de control <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="string" 
                                class="form-control @error('no_de_control') is-invalid @enderror" 
                                id="no_de_control" 
                                name="no_de_control" 
                                value="{{ old('no_de_control') }}"
                                placeholder="Ej: 23930012"
                                required>
                            @error('no_de_control')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <!-- Periodo -->
                        <div class="mb-3">
                            <label for="periodo" class="form-label">
                                Nombre del periodo <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="string" 
                                class="form-control @error('nombre') is-invalid @enderror" 
                                id="periodo" 
                                name="periodo" 
                                value="{{ old('periodo') }}"  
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
                                type="string" 
                                class="form-control @error('dependencia') is-invalid @enderror" 
                                id="dependencia" 
                                name="dependencia" 
                                value="{{ old('dependencia') }}"
                                required>
                                @error('dependencia')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Titular -->
                        <div class="mb-3">
                            <label for="titular" class="form-label">
                                Nombre del titular <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="string" 
                                class="form-control @error('titular') is-invalid @enderror" 
                                id="titular" 
                                name="titular" 
                                value="{{ old('titular') }}"
                                placeholder="Ej: 50"
                                required>
                            @error('titular')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                         <!-- Puesto-->
                         <div class="mb-3">
                            <label for="puesto" class="form-label">
                                Número de puesto <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="string" 
                                class="form-control @error('puesto') is-invalid @enderror" 
                                id="puesto" 
                                name="puesto" 
                                value="{{ old('puesto') }}"
                                placeholder="Ej: 50"
                                required>
                            @error('puesto')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <!-- Programa-->
                        <div class="mb-3">
                            <label for="programa" class="form-label">
                                Programa <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="string" 
                                class="form-control @error('programa') is-invalid @enderror" 
                                id="programa" 
                                name="programa" 
                                value="{{ old('programa') }}"
                                required>
                            @error('programa')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <!-- Modalidad-->
                        <div class="mb-3">
                            <label for="modalidad" class="form-label">
                                Modalildad <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="string" 
                                class="form-control @error('modalidad') is-invalid @enderror" 
                                id="modalidad" 
                                name="modalidad" 
                                value="{{ old('modalidad') }}"
                                required>
                            @error('modalidad')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <!-- fecha_inicio-->
                        <div class="mb-3">
                            <label for="fecha_inicio" class="form-label">
                                fecha de inicio <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="date" 
                                class="form-control @error('fecha_inicio') is-invalid @enderror" 
                                id="fecha_inicio" 
                                name="fecha_inicio" 
                                value="{{ old('fecha_inicio') }}"
                                required>
                            @error('fecha_inicio')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <!-- fecha_termino-->
                        <div class="mb-3">
                            <label for="fecha_termino" class="form-label">
                                fecha de termino <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="date" 
                                class="form-control @error('fecha_termino') is-invalid @enderror" 
                                id="fecha_termino" 
                                name="fecha_termino" 
                                value="{{ old('fecha_termino') }}"
                                required>
                            @error('fecha_termino')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                         <!-- Actividades-->
                         <div class="mb-3">
                            <label for="actividades" class="form-label">
                                Actividades <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="string" 
                                class="form-control @error('actividades') is-invalid @enderror" 
                                id="actividades" 
                                name="actividades" 
                                value="{{ old('actividades') }}"
                                required>
                            @error('actividades')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <!-- Tipo programa-->
                        <div class="mb-3">
                            <label for="tipo_programa" class="form-label">
                                Tipo de programa <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="text" 
                                class="form-control @error('tipo_programa') is-invalid @enderror" 
                                id="tipo_programa" 
                                name="tipo_programa" 
                                value="{{ old('tipo_programa') }}"
                                required>
                            @error('tipo_programa')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <!-- domicilio_dependencia-->
                        <div class="mb-3">
                            <label for="domicilio_dependencia" class="form-label">
                                Domicilio de la dependencia <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="string" 
                                class="form-control @error('domicilio_dependencia') is-invalid @enderror" 
                                id="domicilio_dependencia" 
                                name="domicilio_dependencia" 
                                value="{{ old('domicilio_dependencia') }}"
                                required>
                            @error('domicilio_dependencia')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <!-- responsable-->
                        <div class="mb-3">
                            <label for="responsable" class="form-label">
                                responsable <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="string" 
                                class="form-control @error('responsable') is-invalid @enderror" 
                                id="responsable" 
                                name="responsable" 
                                value="{{ old('responsable') }}"
                                required>
                            @error('responsable')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
<!-- Ciudad -->
<div class="mb-3">
    <label for="ciudad" class="form-label">
        Ciudad <span class="text-danger">*</span>
    </label>
    <select 
        class="form-control @error('ciudad') is-invalid @enderror" 
        id="ciudad" 
        name="ciudad" 
        required
    >
        <option value="">Seleccione una ciudad</option>
        <option value="Ciudad Altamirano" {{ old('ciudad') == 'Ciudad Altamirano' ? 'selected' : '' }}>Ciudad Altamirano</option>
        <option value="Coyuca" {{ old('ciudad') == 'Coyuca' ? 'selected' : '' }}>Coyuca</option>
        <option value="Pungarabato" {{ old('ciudad') == 'Pungarabato' ? 'selected' : '' }}>Pungarabato</option>
        <option value="Arcelia" {{ old('ciudad') == 'Arcelia' ? 'selected' : '' }}>Arcelia</option>
        <option value="Tlapehuala" {{ old('ciudad') == 'Tlapehuala' ? 'selected' : '' }}>Tlapehuala</option>
        <option value="Cutzamala" {{ old('ciudad') == 'Cutzamala' ? 'selected' : '' }}>Cutzamala</option>
        <option value="Michoacan" {{ old('ciudad') == 'Michoacan' ? 'selected' : '' }}>Michoacan</option>
        <option value="Riva Palacio" {{ old('ciudad') == 'Riva Palacio' ? 'selected' : '' }}>Riva Palacio</option>
    </select>
    @error('ciudad')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<!-- Estado -->
<div class="mb-3">
    <label for="estado" class="form-label">
        Estado <span class="text-danger">*</span>
    </label>
    <select 
        class="form-control @error('estado') is-invalid @enderror" 
        id="estado" 
        name="estado" 
        required
    >
        <option value="">Seleccione un estado</option>
        <option value="Estado de México" {{ old('estado') == 'Estado de México' ? 'selected' : '' }}>Estado de México</option>
        <option value="Coahuila" {{ old('estado') == 'Coahuila' ? 'selected' : '' }}>Coahuila</option>
        <option value="Colima" {{ old('estado') == 'Colima' ? 'selected' : '' }}>Colima</option>
        <option value="Durango" {{ old('estado') == 'Durango' ? 'selected' : '' }}>Durango</option>
        <option value="Guanajuato" {{ old('estado') == 'Guanajuato' ? 'selected' : '' }}>Guanajuato</option>
        <option value="Guerrero" {{ old('estado') == 'Guerrero' ? 'selected' : '' }}>Guerrero</option>
        <option value="Michoacan" {{ old('estado') == 'Michoacan' ? 'selected' : '' }}>Michoacan</option>
        <option value="Morelos" {{ old('estado') == 'Morelos' ? 'selected' : '' }}>Morelos</option>
    </select>
    @error('estado')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
                        <!-- folio-->
                        <div class="mb-3">
                            <label for="folio" class="form-label">
                                folio <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="string" 
                                class="form-control @error('folio') is-invalid @enderror" 
                                id="folio" 
                                name="folio" 
                                value="{{ old('folio') }}"
                                placeholder="Ej: 1254"
                                required>
                            @error('folio')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <!-- aceptado-->
                        <div class="mb-3">
                            <label for="aceptado" class="form-label">
                                Aceptado <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="integer" 
                                class="form-control @error('aceptado') is-invalid @enderror" 
                                id="aceptado" 
                                name="aceptado" 
                                value="{{ old('aceptado') }}"
                                required>
                            @error('aceptado')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <!-- motivo-->
                        <div class="mb-3">
                            <label for="motivo" class="form-label">
                                motivo <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="string" 
                                class="form-control @error('motivo') is-invalid @enderror" 
                                id="motivo" 
                                name="motivo" 
                                value="{{ old('motivo') }}"
                                required>
                            @error('motivo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <!-- observaciones-->
                        <div class="mb-3">
                            <label for="observaciones" class="form-label">
                                observaciones <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="text" 
                                class="form-control @error('observaciones') is-invalid @enderror" 
                                id="observaciones" 
                                name="observaciones" 
                                value="{{ old('observaciones') }}"
                                required>
                            @error('observaciones')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                         <!-- acreditado-->
                         <div class="mb-3">
                            <label for="acreditado" class="form-label">
                                acreditado <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="string" 
                                class="form-control @error('acreditado') is-invalid @enderror" 
                                id="acreditado" 
                                name="acreditado" 
                                value="{{ old('acreditado') }}"
                                required>
                            @error('acreditado')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                         <!-- Botones -->
                         <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="{{ route('servicio.index') }}" class="btn btn-secondary">
                                <i class="bi bi-x-circle"></i> Cancelar
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i> Guardar servicio
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection






