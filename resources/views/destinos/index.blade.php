@extends('layouts.app')

@section('content')
@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif
<div class="container">
    <h1 class="mb-4">Lista de Destinos Turísticos</h1>
    
    <a href="/destinos/create" class="btn btn-primary mb-4">Añadir Nuevo Destino</a>

    <table class="table table-striped table-bordered shadow-sm">
        <thead class="table-dark">
            <tr>
                <th>Destino</th>
                <th>País</th>
                <th>Precio Base</th>
                <th class="text-center">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($destinos as $destino)
            <tr>
                <td>{{ $destino->nombre_destino }}</td>
                <td>{{ $destino->pais }}</td>
                <td>${{ number_format($destino->precio_base, 2) }}</td>
                <td class="text-center">
                    <a href="/destinos/show/{{ $destino->id }}" class="btn btn-info btn-sm text-white">Ver</a>
                    <a href="/destinos/edit/{{ $destino->id }}" class="btn btn-warning btn-sm">Editar</a>

                    <form action="/destinos/delete/{{ $destino->id }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Seguro que deseas eliminar este destino?')">Eliminar</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection