@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Editar Cliente</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('clientes.update', $cliente) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nombre</label>
            <input type="text" name="nombre" class="form-control" value="{{ old('nombre', $cliente->nombre) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Apellido</label>
            <input type="text" name="apellido" class="form-control" value="{{ old('apellido', $cliente->apellido) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Carnet</label>
            <input type="text" name="carnet" class="form-control" value="{{ old('carnet', $cliente->carnet) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Correo</label>
            <input type="email" name="correo" class="form-control" value="{{ old('correo', $cliente->correo) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Telefono</label>
            <input type="text" name="telefono" class="form-control" value="{{ old('telefono', $cliente->telefono) }}" required>
        </div>

        <div class="mb-3 form-check">
            <input type="checkbox" name="terminos" class="form-check-input" id="terminos" value="1" {{ old('terminos', $cliente->terminos) ? 'checked' : '' }}>
            <label class="form-check-label" for="terminos">Acepto términos y condiciones</label>
        </div>

        <button class="btn btn-primary">Actualizar</button>
    </form>
</div>
@endsection
