<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Brasa Food</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Raleway:wght@400;600&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Raleway', sans-serif; background-color: #0d0d0d; color: #f0e6d3; min-height: 100vh; }
        h1, h2, h3, h4 { font-family: 'Playfair Display', serif; }
        .navbar { background: linear-gradient(90deg, #0d0d0d, #1a0000) !important; border-bottom: 2px solid #c0392b; padding: 15px 0; position: sticky; top: 0; z-index: 9999; }
        .navbar-brand { font-family: 'Playfair Display', serif; font-size: 1.8rem; color: #e74c3c !important; letter-spacing: 2px; }
        .nav-link { color: #f0e6d3 !important; font-weight: 600; letter-spacing: 1px; transition: color 0.3s; }
        .nav-link:hover { color: #e74c3c !important; }
       .page-wrapper {
    background: linear-gradient(rgba(0,0,0,0.75), rgba(0,0,0,0.75)),
    url('https://images.unsplash.com/photo-1466978913421-dad2ebd01d17?w=1600&q=80') center/cover fixed;
    min-height: calc(100vh - 80px);
    padding: 40px 0;
}
        .card { background: rgba(255,255,255,0.05); border: 1px solid #c0392b; border-radius: 12px; transition: transform 0.3s, box-shadow 0.3s; color: #f0e6d3; }
        .card:hover { transform: translateY(-8px); box-shadow: 0 10px 30px rgba(231,76,60,0.4); }
        .menu-card { background: rgba(255,255,255,0.05); border: 1px solid #c0392b; border-radius: 12px; overflow: hidden; transition: transform 0.3s, box-shadow 0.3s; color: #f0e6d3; }
        .menu-card:hover { transform: translateY(-8px); box-shadow: 0 10px 30px rgba(231,76,60,0.4); }
        .menu-card img { width: 100%; height: 200px; object-fit: cover; }
        .menu-card-body { padding: 15px; text-align: center; }
        .menu-card-body h4 { color: #f0e6d3; margin-bottom: 8px; }
        .menu-card-body p { color: #aaa; font-size: 0.9rem; }
        .btn-danger { background: linear-gradient(135deg, #c0392b, #e74c3c); border: none; border-radius: 25px; padding: 10px 30px; font-weight: 600; letter-spacing: 1px; transition: all 0.3s; }
        .btn-danger:hover { background: linear-gradient(135deg, #e74c3c, #c0392b); transform: scale(1.05); box-shadow: 0 5px 20px rgba(231,76,60,0.5); }
        .form-control, .form-select { background: rgba(255,255,255,0.08); border: 1px solid #c0392b; color: #f0e6d3; border-radius: 8px; }
        .form-control:focus, .form-select:focus { background: rgba(255,255,255,0.12); border-color: #e74c3c; color: #f0e6d3; box-shadow: 0 0 10px rgba(231,76,60,0.3); }
        .form-label { color: #e74c3c; font-weight: 600; }
        .table { color: #f0e6d3; }
        .table-dark th { background: #1a0000; border-color: #c0392b; }
        .table-striped > tbody > tr:nth-of-type(odd) { background: rgba(255,255,255,0.05); color: #f0e6d3; }
        .table-striped > tbody > tr:nth-of-type(even) { background: rgba(192,57,43,0.1); color: #f0e6d3; }
        .fade-in { animation: fadeIn 0.8s ease-in-out; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        footer { background: #0d0d0d; border-top: 2px solid #c0392b; color: #f0e6d3; text-align: center; padding: 20px; margin-top: 40px; }
        .alert-success { background: rgba(39,174,96,0.2); border: 1px solid #27ae60; color: #2ecc71; }
        select option { background: #1a0000; color: #f0e6d3; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="{{ route('inicio') }}">🔥 Brasa Food</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menuNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="{{ route('inicio') }}">Inicio</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('menu') }}">Menú</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('nosotros') }}">Nosotros</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('contacto') }}">Contacto</a></li>
                @guest
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">Registro</a></li>
                @endguest
                @auth
                    <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('mensajes') }}">Mensajes</a></li>
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-link nav-link" style="color:#e74c3c !important;">Cerrar sesión</button>
                        </form>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

<div class="page-wrapper">
    <div class="container fade-in">
        @yield('content')
    </div>
</div>

<footer>
    <p>🔥 Brasa Food © {{ date('Y') }} — Todos los derechos reservados</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3