@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Detalle de la Reserva</h1>

    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
            Reserva #{{ $reserva->id }}
        </div>

        <div class="card-body">
            <table class="table table-bordered mb-0">
                <tbody>
                    <tr>
                        <th style="width: 30%;">Cliente</th>
                        <td>{{ $reserva->nombre_cliente }} {{ $reserva->apellido_cliente }}</td>
                    </tr>

                    <tr>
                        <th>Correo</th>
                        <td>{{ $reserva->email }}</td>
                    </tr>

                    <tr>
                        <th>Teléfono</th>
                        <td>{{ $reserva->telefono }}</td>
                    </tr>

                    <tr>
                        <th>Destino</th>
                        <td>
                            @if($reserva->destino)
                                {{ $reserva->destino->nombre_destino }} - {{ $reserva->destino->pais }}
                            @else
                                No disponible
                            @endif
                        </td>
                    </tr>

                    <tr>
                        <th>Fecha de Salida</th>
                        <td>{{ \Carbon\Carbon::parse($reserva->fecha_salida)->format('d/m/Y') }}</td>
                    </tr>

                    <tr>
                        <th>Fecha de Regreso</th>
                        <td>{{ \Carbon\Carbon::parse($reserva->fecha_regreso)->format('d/m/Y') }}</td>
                    </tr>

                    <tr>
                        <th>Cantidad de Personas</th>
                        <td>{{ $reserva->cantidad_personas }}</td>
                    </tr>

                    <tr>
                        <th>Método de Pago</th>
                        <td>{{ $reserva->metodo_pago }}</td>
                    </tr>

                    <tr>
                        <th>Estado</th>
                        <td>{{ ucfirst($reserva->estado_reserva) }}</td>
                    </tr>

                    <tr>
                        <th>Total</th>
                        <td>
                            @if($reserva->destino)
                                ${{ number_format($reserva->destino->precio_base * $reserva->cantidad_personas, 2) }}
                            @else
                                No disponible
                            @endif
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="card-footer text-center">
            <a href="/reservas" class="btn btn-secondary">Volver al listado</a>
            <a href="/reservas/edit/{{ $reserva->id }}" class="btn btn-warning">Editar</a>
            <button type="button" class="btn btn-primary" onclick="window.print()">Imprimir</button>
        </div>
    </div>
</div>
@endsection