@extends('layouts.app')

@section('title', 'Nosotros')

@section('content')
    <div class="text-center mb-5">
        <h1 style="color:#e74c3c;">🔥 Sobre Brasa Food</h1>
        <p style="color:#aaa;">Conoce nuestra historia y valores</p>
    </div>

    <!-- HISTORIA -->
    <div class="row align-items-center mb-5">
        <div class="col-md-6">
            <h2 style="color:#e74c3c;">Nuestra Historia</h2>
            <p style="color:#f0e6d3; line-height:1.8;">
                Brasa Food nació hace más de 10 años con una simple misión: 
                llevar el auténtico sabor de las brasas a cada mesa. 
                Comenzamos como un pequeño local familiar y hoy somos 
                referente de la gastronomía a la brasa en la ciudad.
            </p>
            <p style="color:#aaa; line-height:1.8;">
                Cada plato que preparamos lleva consigo años de tradición, 
                técnica y sobre todo, mucho amor por la buena comida.
            </p>
        </div>
        <div class="col-md-6 text-center">
            <div style="font-size:8rem;">🔥</div>
        </div>
    </div>

    <hr style="border-color:#c0392b; margin: 40px 0;">

    <!-- VALORES -->
    <div class="text-center mb-4">
        <h2 style="color:#e74c3c;">Nuestros Valores</h2>
    </div>
    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card p-4 text-center">
                <div style="font-size:3rem;">🏆</div>
                <h4 class="mt-3">Calidad</h4>
                <p style="color:#aaa;">Usamos solo los mejores ingredientes frescos del mercado cada día.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-4 text-center">
                <div style="font-size:3rem;">❤️</div>
                <h4 class="mt-3">Pasión</h4>
                <p style="color:#aaa;">Cocinamos con amor y dedicación cada uno de nuestros platos.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-4 text-center">
                <div style="font-size:3rem;">😊</div>
                <h4 class="mt-3">Servicio</h4>
                <p style="color:#aaa;">Nuestro equipo está siempre listo para darte la mejor atención.</p>
            </div>
        </div>
    </div>

    <hr style="border-color:#c0392b; margin: 40px 0;">

    <!-- ESTADISTICAS -->
    <div class="row text-center g-4">
        <div class="col-md-3">
            <h2 style="color:#e74c3c; font-size:3rem;">10+</h2>
            <p style="color:#aaa;">Años de experiencia</p>
        </div>
        <div class="col-md-3">
            <h2 style="color:#e74c3c; font-size:3rem;">5K+</h2>
            <p style="color:#aaa;">Clientes satisfechos</p>
        </div>
        <div class="col-md-3">
            <h2 style="color:#e74c3c; font-size:3rem;">20+</h2>
            <p style="color:#aaa;">Platos en el menú</p>
        </div>
        <div class="col-md-3">
            <h2 style="color:#e74c3c; font-size:3rem;">3</h2>
            <p style="color:#aaa;">Sedes en la ciudad</p>
        </div>
    </div>

    <div class="text-center mt-5">
        <a href="{{ route('contacto') }}" class="btn btn-danger btn-lg">
            📬 Contáctanos
        </a>
    </div>
@endsection