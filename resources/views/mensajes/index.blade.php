@extends('layouts.app')

@section('title', 'Mensajes PQRS')

@section('content')
    <div class="text-center mb-5">
        <h1 style="color:#e74c3c;">📋 Mensajes PQRS</h1>
        <p style="color:#aaa;">Gestiona los mensajes de tus clientes</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            ✅ {{ session('success') }}
        </div>
    @endif

    @if($mensajes->isEmpty())
        <div class="text-center py-5">
            <div style="font-size:4rem;">📭</div>
            <h4 class="mt-3" style="color:#aaa;">No hay mensajes aún</h4>
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Nombre</th>
                        <th>Correo</th>
                        <th>Tipo</th>
                        <th>Mensaje</th>
                        <th>Fecha</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($mensajes as $mensaje)
                    <tr>
                        <td>{{ $mensaje->id }}</td>
                        <td>{{ $mensaje->nombre }}</td>
                        <td>{{ $mensaje->correo }}</td>
                        <td>
                            <span class="badge bg-danger">
                                {{ ucfirst($mensaje->tipo) }}
                            </span>
                        </td>
                        <td>{{ Str::limit($mensaje->mensaje, 50) }}</td>
                        <td style="color:#aaa;">
                            {{ $mensaje->created_at->format('d/m/Y') }}
                        </td>
                        <td>
                            <a href="{{ route('mensajes.edit', $mensaje->id) }}" 
                               class="btn btn-sm btn-warning mb-1">
                                ✏️ Editar
                            </a>
                            <form method="POST" 
                                  action="{{ route('mensajes.destroy', $mensaje->id) }}" 
                                  style="display:inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger mb-1"
                                    onclick="return confirm('¿Eliminar este mensaje?')">
                                    🗑️ Eliminar
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    <div class="text-center mt-4">
        <a href="{{ route('dashboard') }}" class="btn btn-outline-danger">
            ⬅️ Volver al Dashboard
        </a>
    </div>
@endsection