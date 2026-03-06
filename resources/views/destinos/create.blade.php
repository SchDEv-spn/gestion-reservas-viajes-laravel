@extends('layouts.app')

@section('content')
<h1>Agregar Nuevo destino</h1>

<!-- //formulario para agregar destinos -->
<form action="/destinos" method="POST" class="mt-4">
    @csrf
    <div class="mb-3">
        <label for="nombre_destino" class="form-label">Nombre del Destino</label>
        <input type="text" class="form-control" id="nombre_destino" name="nombre_destino" required>
    </div>
    <div class="mb-3">
        <label for="pais" class="form-label ">País</label>
        <input type="text" class="form-control" id="pais" name="pais" required>
    </div>
    <div class="mb-3">
        <label for="precio_base" class="form-label">Precio Base</label>
        <input type="number" step="0.01" class="form-control" id="precio_base" name="precio_base" required>
    </div>
    <button type="submit" class="btn btn-success">Guardar Destino</button>
    <a href="/destinos" class="btn btn-secondary">Cancelar</a>
</form>

@endsection