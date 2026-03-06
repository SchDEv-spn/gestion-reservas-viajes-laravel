@extends('layouts.app')

@section('content')
@if($errors->any())
<div class="alert alert-danger">
    <ul>
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="container">
    <h1 class="mb-4">Nueva Reserva</h1>

    <form action="/reservas" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Nombre</label>
            <input type="text" name="nombre_cliente" class="form-control" value="{{ old('nombre_cliente') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Apellido</label>
            <input type="text" name="apellido_cliente" class="form-control" value="{{ old('apellido_cliente') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Correo</label>
            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Teléfono</label>
            <input type="text" name="telefono" class="form-control" value="{{ old('telefono') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Fecha de Salida</label>
            <input type="date" name="fecha_salida" class="form-control" value="{{ old('fecha_salida') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Fecha de Regreso</label>
            <input type="date" name="fecha_regreso" class="form-control" value="{{ old('fecha_regreso') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Cantidad de Personas</label>
            <input type="number" name="cantidad_personas" class="form-control" value="{{ old('cantidad_personas', 1) }}" min="1" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Método de Pago</label>
            <select name="metodo_pago" class="form-control" required>
                <option value="">Seleccione</option>
                <option value="Efectivo" {{ old('metodo_pago') == 'Efectivo' ? 'selected' : '' }}>Efectivo</option>
                <option value="Tarjeta" {{ old('metodo_pago') == 'Tarjeta' ? 'selected' : '' }}>Tarjeta</option>
                <option value="Transferencia" {{ old('metodo_pago') == 'Transferencia' ? 'selected' : '' }}>Transferencia</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Estado</label>
            <select name="estado_reserva" class="form-control" required>
                <option value="pendiente" {{ old('estado_reserva') == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                <option value="confirmada" {{ old('estado_reserva') == 'confirmada' ? 'selected' : '' }}>Confirmada</option>
                <option value="cancelada" {{ old('estado_reserva') == 'cancelada' ? 'selected' : '' }}>Cancelada</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Destino</label>
            <select name="destino_id" class="form-control" required>
                <option value="">Seleccione un destino</option>
                @foreach($destinos as $destino)
                    <option value="{{ $destino->id }}" {{ old('destino_id') == $destino->id ? 'selected' : '' }}>
                        {{ $destino->nombre_destino }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Guardar</button>
        <a href="/reservas" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection