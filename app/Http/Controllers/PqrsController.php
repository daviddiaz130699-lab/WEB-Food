<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pqrs;

class PqrsController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required',
            'correo' => 'required|email',
            'tipo'   => 'required',
            'mensaje'=> 'required',
        ]);

        Pqrs::create([
            'nombre'  => $request->nombre,
            'correo'  => $request->correo,
            'tipo'    => $request->tipo,
            'mensaje' => $request->mensaje,
        ]);

        return redirect()->route('contacto')
            ->with('success', '¡Mensaje enviado correctamente!');
    }

    public function index()
    {
        $mensajes = Pqrs::orderBy('created_at', 'desc')->get();
        return view('mensajes.index', compact('mensajes'));
    }

    public function edit($id)
    {
        $mensaje = Pqrs::findOrFail($id);
        return view('mensajes.edit', compact('mensaje'));
    }

    public function update(Request $request, $id)
    {
        $mensaje = Pqrs::findOrFail($id);
        $mensaje->update([
            'nombre'  => $request->nombre,
            'correo'  => $request->correo,
            'tipo'    => $request->tipo,
            'mensaje' => $request->mensaje,
        ]);
        return redirect()->route('mensajes')
            ->with('success', '¡Mensaje actualizado correctamente!');
    }

    public function destroy($id)
    {
        $mensaje = Pqrs::findOrFail($id);
        $mensaje->delete();
        return redirect()->route('mensajes')
            ->with('success', '¡Mensaje eliminado correctamente!');
    }
}