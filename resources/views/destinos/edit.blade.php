@extends('layouts.app')
@section('content')
<div class="container py-4">
    <h1 class="mb-4">Editar Destino</h1>

    <form action="/destinos/update/{{ $destino->id }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="mb-3">
            <label for="nombre_destino" class="form-label">Nombre del Destino</label>
            <input type="text" class="form-control" name="nombre_destino" value="{{ $destino->nombre_destino }}" required>
        </div>  

        <div class="mb-3">
            <label for="pais" class="form-label">País</label>
            <input type="text" class="form-control" name="pais" value="{{ $destino->pais }}" required>
        </div>

        <div class="mb-3">
            <label for="precio_base" class="form-label">Precio Base</label>
            <input type="number" step="0.01" class="form-control" name="precio_base" value="{{ $destino->precio_base }}" required>
        </div>

        <button type="submit" class="btn btn-primary px-4">Actualizar Destino</button>
        <a href="/destinos" class="btn btn-light">Cancelar</a>
    </form>
</div>
@endsection