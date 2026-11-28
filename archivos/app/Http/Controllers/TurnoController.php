<?php

namespace App\Http\Controllers;

use App\Models\Turno;
use Illuminate\Http\Request;

class TurnoController extends Controller
{
    public function crear()
    {
        return view('turnos.crear');
    }

    public function guardar(Request $request)
    {
        $datos = $request->validate([
            'cliente' => ['required', 'string', 'max:100'],
            'servicio' => ['required', 'string', 'max:150'],
            'estado' => ['nullable', 'string', 'max:50'],
        ], [
            'cliente.required' => 'Debes ingresar el nombre del cliente o usuario.',
            'cliente.string' => 'El nombre del cliente debe ser un texto.',
            'cliente.max' => 'El nombre del cliente no puede superar los 100 caracteres.',
            'servicio.required' => 'Debes ingresar el servicio o fila.',
            'servicio.string' => 'El servicio debe ser un texto.',
            'servicio.max' => 'El servicio no puede superar los 150 caracteres.',
        ]);

        $datos['estado'] = $datos['estado'] ?? 'pendiente';

        Turno::create($datos);

        return redirect('/turnos');
    }

    public function listar()
    {
        $turnos = Turno::orderByDesc('id')->get();

        return view('turnos.index', [
            'turnos' => $turnos,
        ]);
    }

    public function editar($id)
    {
        $turno = Turno::findOrFail($id);

        return view('turnos.editar', [
            'turno' => $turno,
        ]);
    }

    public function actualizar(Request $request, $id)
    {
        $turno = Turno::findOrFail($id);

        $datos = $request->validate([
            'cliente' => ['required', 'string', 'max:100'],
            'servicio' => ['required', 'string', 'max:150'],
            'estado' => ['nullable', 'string', 'max:50'],
        ], [
            'cliente.required' => 'Debes ingresar el nombre del cliente o usuario.',
            'cliente.string' => 'El nombre del cliente debe ser un texto.',
            'cliente.max' => 'El nombre del cliente no puede superar los 100 caracteres.',
            'servicio.required' => 'Debes ingresar el servicio o fila.',
            'servicio.string' => 'El servicio debe ser un texto.',
            'servicio.max' => 'El servicio no puede superar los 150 caracteres.',
        ]);

        $turno->update($datos);

        return redirect('/turnos');
    }
}