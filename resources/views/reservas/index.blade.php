@extends('layouts.app')

@section('content')
<div class="container-fluid py-4 px-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold text-dark">
            <i class="bi bi-calendar-check-fill text-primary"></i> Gestión de Reservas
        </h1>

        <a href="/reservas/create" class="btn btn-success shadow-sm rounded-pill px-4">
            <i class="bi bi-plus-lg"></i> Nueva Reserva
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow border-0 rounded-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th>Destino</th>
                        <th>Cliente</th>
                        <th>Contacto</th>
                        <th>Fechas</th>
                        <th class="text-center">Personas</th>
                        <th>Método de Pago</th>
                        <th>Estado</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($reservas as $reserva)
                        <tr>
                            <td>
                                @if($reserva->destino)
                                    <div class="fw-bold text-dark">{{ $reserva->destino->nombre_destino }}</div>
                                    <small class="text-muted">{{ $reserva->destino->pais }}</small>
                                @else
                                    <span class="text-muted">Destino no disponible</span>
                                @endif
                            </td>

                            <td>
                                <div class="fw-bold">
                                    {{ $reserva->nombre_cliente }} {{ $reserva->apellido_cliente }}
                                </div>
                                <small class="text-muted d-block">
                                    {{ $reserva->email }}
                                </small>
                            </td>

                            <td>
                                <span class="text-secondary small">
                                    <i class="bi bi-telephone"></i> {{ $reserva->telefono }}
                                </span>
                            </td>

                            <td>
                                <div class="small">
                                    <span class="text-success">
                                        <i class="bi bi-airplane-engines"></i>
                                        {{ \Carbon\Carbon::parse($reserva->fecha_salida)->format('d/m/Y') }}
                                    </span>
                                    <br>
                                    <span class="text-danger">
                                        <i class="bi bi-airplane-landing"></i>
                                        {{ \Carbon\Carbon::parse($reserva->fecha_regreso)->format('d/m/Y') }}
                                    </span>
                                </div>
                            </td>

                            <td class="text-center">
                                <span class="badge rounded-pill bg-light text-dark border">
                                    <i class="bi bi-people-fill"></i> {{ $reserva->cantidad_personas }}
                                </span>
                            </td>

                            <td>
                                <span class="badge bg-info text-dark">
                                    {{ $reserva->metodo_pago }}
                                </span>
                            </td>

                            <td>
                                @php
                                    $estado = strtolower(trim($reserva->estado_reserva));

                                    $color = [
                                        'pendiente' => 'warning',
                                        'confirmada' => 'success',
                                        'confirmado' => 'success',
                                        'cancelada' => 'danger',
                                        'cancelado' => 'danger',
                                    ][$estado] ?? 'secondary';
                                @endphp

                                <span class="badge bg-{{ $color }} text-uppercase" style="font-size: 0.75rem;">
                                    {{ $reserva->estado_reserva }}
                                </span>
                            </td>

                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    <a href="/reservas/show/{{ $reserva->id }}" class="btn btn-sm btn-outline-secondary">
                                        <i class="bi bi-eye"></i> Ver
                                    </a>

                                    <a href="/reservas/edit/{{ $reserva->id }}" class="btn btn-sm btn-outline-warning">
                                        <i class="bi bi-pencil"></i> Editar
                                    </a>

                                    <form action="/reservas/delete/{{ $reserva->id }}" method="POST" class="d-inline" onsubmit="return confirm('¿Eliminar esta reserva?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i> Eliminar
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">
                                No hay reservas registradas.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection