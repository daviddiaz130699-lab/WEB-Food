@extends('layouts.app')

@section('title', 'Editar Mensaje')

@section('content')
    <div class="row">
        <div class="col-md-8 mx-auto">
            <h1 class="text-center mb-4">✏️ Editar Mensaje</h1>

            <form method="POST" action="{{ route('mensajes.update', $mensaje->id) }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nombre</label>
                    <input type="text" name="nombre" class="form-control" 
                           value="{{ $mensaje->nombre }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Correo</label>
                    <input type="email" name="correo" class="form-control" 
                           value="{{ $mensaje->correo }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tipo</label>
                    <select name="tipo" class="form-control">
                        <option value="peticion" {{ $mensaje->tipo == 'peticion' ? 'selected' : '' }}>Petición</option>
                        <option value="queja" {{ $mensaje->tipo == 'queja' ? 'selected' : '' }}>Queja</option>
                        <option value="reclamo" {{ $mensaje->tipo == 'reclamo' ? 'selected' : '' }}>Reclamo</option>
                        <option value="sugerencia" {{ $mensaje->tipo == 'sugerencia' ? 'selected' : '' }}>Sugerencia</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Mensaje</label>
                    <textarea name="mensaje" class="form-control" rows="4" required>{{ $mensaje->mensaje }}</textarea>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-warning w-100">
                        💾 Actualizar mensaje
                    </button>
                    <a href="{{ route('mensajes') }}" class="btn btn-secondary w-100">
                        ❌ Cancelar
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection