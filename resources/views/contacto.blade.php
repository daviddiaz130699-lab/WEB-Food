@extends('layouts.app')

@section('title', 'Contacto')

@section('content')
    <div class="text-center mb-5">
        <h1 style="color:#e74c3c;">📬 Contáctanos</h1>
        <p style="color:#aaa;">Envíanos tu PQRS o haz tu pedido especial</p>
    </div>

    <div class="row g-5">
        <!-- FORMULARIO -->
        <div class="col-md-7">
            <div class="card p-4">
                <h4 class="mb-4" style="color:#e74c3c;">📝 Enviar mensaje</h4>

                @if(session('success'))
                    <div class="alert alert-success">
                        ✅ {{ session('success') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('pqrs.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">👤 Nombre</label>
                        <input type="text" name="nombre" class="form-control" 
                               placeholder="Tu nombre completo" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">📧 Correo</label>
                        <input type="email" name="correo" class="form-control" 
                               placeholder="tu@correo.com" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">📋 Tipo de mensaje</label>
                        <select name="tipo" class="form-control">
                            <option value="peticion">📌 Petición</option>
                            <option value="queja">😤 Queja</option>
                            <option value="reclamo">⚠️ Reclamo</option>
                            <option value="sugerencia">💡 Sugerencia</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">💬 Mensaje</label>
                        <textarea name="mensaje" class="form-control" rows="5" 
                                  placeholder="Escribe tu mensaje aquí..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-danger w-100 py-3">
                        🚀 Enviar mensaje
                    </button>
                </form>
            </div>
        </div>

        <!-- INFO DE CONTACTO -->
        <div class="col-md-5">
            <div class="card p-4 mb-4">
                <h4 style="color:#e74c3c;">📍 Encuéntranos</h4>
                <hr style="border-color:#c0392b;">
                <p>📍 <strong>Dirección:</strong><br>
                <span style="color:#aaa;">Calle 10 #15-20, Centro</span></p>
                <p>📞 <strong>Teléfono:</strong><br>
                <span style="color:#aaa;">+57 300 123 4567</span></p>
                <p>📧 <strong>Email:</strong><br>
                <span style="color:#aaa;">info@brasafood.com</span></p>
            </div>

            <div class="card p-4">
                <h4 style="color:#e74c3c;">🕐 Horarios</h4>
                <hr style="border-color:#c0392b;">
                <p>🗓️ <strong>Lunes a Viernes</strong><br>
                <span style="color:#aaa;">12:00pm - 10:00pm</span></p>
                <p>🗓️ <strong>Sábados y Domingos</strong><br>
                <span style="color:#aaa;">11:00am - 11:00pm</span></p>
            </div>
        </div>
    </div>
@endsection