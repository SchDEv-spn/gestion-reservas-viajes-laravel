@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Detalle del Destino</h1>

    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
            Destino #{{ $destino->id }}
        </div>

        <div class="card-body">
            <table class="table table-bordered mb-0">
                <tbody>
                    <tr>
                        <th style="width: 30%;">Nombre del destino</th>
                        <td>{{ $destino->nombre_destino }}</td>
                    </tr>

                    <tr>
                        <th>País</th>
                        <td>{{ $destino->pais }}</td>
                    </tr>

                    <tr>
                        <th>Precio base</th>
                        <td>${{ number_format($destino->precio_base, 2) }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="card-footer text-center">
            <a href="/destinos" class="btn btn-secondary">Volver al listado</a>
            <a href="/destinos/edit/{{ $destino->id }}" class="btn btn-warning">Editar</a>
            <button type="button" class="btn btn-primary" onclick="window.print()">Imprimir</button>
        </div>
    </div>
</div>
@endsection