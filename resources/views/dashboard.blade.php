@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="text-center py-4">
        <div style="font-size:4rem;">👨‍🍳</div>
        <h1 class="mt-3" style="color:#e74c3c;">
            Bienvenido, {{ Auth::user()->name }}
        </h1>
        <p style="color:#aaa;">Panel de administración de Brasa Food</p>
    </div>

    <hr style="border-color:#c0392b; margin: 30px 0;">

    <div class="row g-4 text-center">
        <div class="col-md-4">
            <div class="card p-4">
                <div style="font-size:3rem;">📋</div>
                <h4 class="mt-3">Mensajes PQRS</h4>
                <p style="color:#aaa;">Gestiona los mensajes de tus clientes</p>
                <a href="{{ route('mensajes') }}" class="btn btn-danger mt-2">
                    Ver mensajes
                </a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-4">
                <div style="font-size:3rem;">🍽️</div>
                <h4 class="mt-3">Menú</h4>
                <p style="color:#aaa;">Revisa los platos disponibles</p>
                <a href="{{ route('menu') }}" class="btn btn-danger mt-2">
                    Ver menú
                </a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-4">
                <div style="font-size:3rem;">👤</div>
                <h4 class="mt-3">Mi Perfil</h4>
                <p style="color:#aaa;">Administra tu cuenta</p>
                <a href="/profile" class="btn btn-danger mt-2">
                    Ver perfil
                </a>
            </div>
        </div>
    </div>
@endsection
