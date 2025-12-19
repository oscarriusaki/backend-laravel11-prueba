<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    public function index()
    {
        $clientes = Cliente::paginate(10);
        if (request()->wantsJson()) {
            return response()->json($clientes);
        }
        return view('clientes.index', compact('clientes'));
    }

    public function create()
    {
        return view('clientes.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'carnet' => 'nullable|string|max:255',
            'correo' => 'required|email|unique:clientes,correo',
            'telefono' => 'required|string|max:50',
            'terminos' => 'nullable|boolean',
        ]);

        if (!$request->has('terminos')) {
            $data['terminos'] = false;
        }

        $cliente = Cliente::create($data);

        if ($request->wantsJson()) {
            return response()->json($cliente, 201);
        }

        return redirect()->route('clientes.index')->with('success', 'Cliente creado correctamente.');
    }

    public function show(Cliente $cliente)
    {
        if (request()->wantsJson()) {
            return response()->json($cliente);
        }
        return view('clientes.show', compact('cliente'));
    }

    public function edit(Cliente $cliente)
    {
        return view('clientes.edit', compact('cliente'));
    }

    public function update(Request $request, Cliente $cliente)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'carnet' => 'nullable|string|max:255',
            'correo' => 'required|email|unique:clientes,correo,' . $cliente->id,
            'telefono' => 'required|string|max:50',
            'terminos' => 'nullable|boolean',
        ]);

        if (!$request->has('terminos')) {
            $data['terminos'] = false;
        }

        $cliente->update($data);

        if (request()->wantsJson()) {
            return response()->json($cliente);
        }

        return redirect()->route('clientes.index')->with('success', 'Cliente actualizado correctamente.');
    }

    public function destroy(Cliente $cliente)
    {
        $cliente->delete();
        if (request()->wantsJson()) {
            return response()->json(null, 204);
        }
        return redirect()->route('clientes.index')->with('success', 'Cliente eliminado correctamente.');
    }
}
