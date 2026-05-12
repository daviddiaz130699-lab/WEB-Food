@extends('layouts.app')

@section('title', 'Inicio')

@section('content')
    <!-- HERO -->
    <div class="text-center py-5">
        <h1 class="display-3 fw-bold" style="color:#e74c3c; text-shadow: 0 0 20px rgba(231,76,60,0.5);">
            🔥 Brasa Food
        </h1>
        <p class="lead fs-4 mt-3" style="color:#f0e6d3;">
            El mejor sabor a las brasas de la ciudad
        </p>
        <p style="color:#aaa;">Carnes y pollos asados con la tradición de siempre</p>
        <div class="mt-4 d-flex justify-content-center gap-3">
            <a href="{{ route('menu') }}" class="btn btn-danger btn-lg">
                🍽️ Ver Menú
            </a>
            <a href="{{ route('contacto') }}" class="btn btn-outline-danger btn-lg">
                📬 Contáctanos
            </a>
        </div>
    </div>

    <hr style="border-color:#c0392b; margin: 40px 0;">

    <!-- CATEGORIAS -->
    <div class="col-md-4">
    <a href="{{ route('menu') }}#carnes" style="text-decoration:none;">
        <div class="card text-center p-4">
            <div style="font-size:3rem;">🥩</div>
            <h3 class="mt-3">Carnes</h3>
            <p style="color:#aaa;">Las mejores carnes a la brasa seleccionadas para ti.</p>
        </div>
    </a>
</div>
<div class="col-md-4">
    <a href="{{ route('menu') }}#pollos" style="text-decoration:none;">
        <div class="card text-center p-4">
            <div style="font-size:3rem;">🍗</div>
            <h3 class="mt-3">Pollos</h3>
            <p style="color:#aaa;">Pollos asados con nuestro toque especial de la casa.</p>
        </div>
    </a>
</div>
<div class="col-md-4">
    <a href="{{ route('menu') }}#bebidas" style="text-decoration:none;">
        <div class="card text-center p-4">
            <div style="font-size:3rem;">🌽</div>
            <h3 class="mt-3">Acompañantes</h3>
            <p style="color:#aaa;">Deliciosos acompañantes para completar tu experiencia.</p>
        </div>
    </a>
</div>
    </div>

    <hr style="border-color:#c0392b; margin: 40px 0;">

    <!-- POR QUE ELEGIRNOS -->
    <div class="text-center mb-4">
        <h2 style="color:#e74c3c;">¿Por qué elegirnos?</h2>
    </div>
    <div class="row g-4 text-center">
        <div class="col-md-3">
            <div style="font-size:2.5rem;">⭐</div>
            <h5 class="mt-2">Calidad Premium</h5>
            <p style="color:#aaa;">Ingredientes frescos cada día</p>
        </div>
        <div class="col-md-3">
            <div style="font-size:2.5rem;">🔥</div>
            <h5 class="mt-2">Brasa Auténtica</h5>
            <p style="color:#aaa;">Sabor tradicional inigualable</p>
        </div>
        <div class="col-md-3">
            <div style="font-size:2.5rem;">🚀</div>
            <h5 class="mt-2">Servicio Rápido</h5>
            <p style="color:#aaa;">Tu pedido listo en minutos</p>
        </div>
        <div class="col-md-3">
            <div style="font-size:2.5rem;">❤️</div>
            <h5 class="mt-2">Con Amor</h5>
            <p style="color:#aaa;">Cocinamos con pasión</p>
        </div>
    </div>
@endsection