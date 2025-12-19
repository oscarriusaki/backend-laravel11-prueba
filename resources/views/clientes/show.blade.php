@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Detalle Cliente</h1>

    <div class="card">
        <div class="card-body">
            <p><strong>Nombre:</strong> {{ $cliente->nombre }}</p>
            <p><strong>Apellido:</strong> {{ $cliente->apellido }}</p>
            <p><strong>Carnet:</strong> {{ $cliente->carnet }}</p>
            <p><strong>Correo:</strong> {{ $cliente->correo }}</p>
            <p><strong>Telefono:</strong> {{ $cliente->telefono }}</p>
            <p><strong>Terminos:</strong> {{ $cliente->terminos ? 'Sí' : 'No' }}</p>
        </div>
    </div>

    <a href="{{ route('clientes.index') }}" class="btn btn-secondary mt-3">Volver</a>
</div>
@endsection
