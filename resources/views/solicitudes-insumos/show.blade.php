@extends('layouts.app')

@section('content')
    <div class="header">
        <h1>Detalle de Solicitud</h1>
        <a href="{{ route('solicitudes-insumos.index') }}" class="btn">Volver</a>
    </div>

    <div class="grid">
        <div><strong>Folio:</strong> {{ $solicitud->folio }}</div>
        <div><strong>Usuario:</strong> {{ $solicitud->user->name }}</div>
        <div><strong>Fecha:</strong> {{ $solicitud->fecha_solicitud->format('Y-m-d') }}</div>
        <div><strong>Estatus:</strong> {{ ucfirst($solicitud->estatus) }}</div>
    </div>

    <div style="margin: 12px 0 16px;">
        <strong>Observaciones:</strong>
        <p>{{ $solicitud->observaciones ?: 'Sin observaciones' }}</p>
    </div>

    @if ($solicitud->estatus === 'pendiente')
        <div style="display: flex; gap: 8px; margin-bottom: 16px;">
            <form method="POST" action="{{ route('solicitudes-insumos.authorize', $solicitud) }}">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn btn-primary">Autorizar solicitud</button>
            </form>

            <form method="POST" action="{{ route('solicitudes-insumos.cancel', $solicitud) }}">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn btn-danger">Cancelar solicitud</button>
            </form>
        </div>
    @endif

    <h3>Detalles</h3>
    <table>
        <thead>
            <tr>
                <th>Codigo</th>
                <th>Descripcion</th>
                <th>Cantidad</th>
                <th>Observaciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($solicitud->detalles as $detalle)
                <tr>
                    <td>{{ $detalle->insumo->codigo }}</td>
                    <td>{{ $detalle->insumo->descripcion }}</td>
                    <td>{{ (float) $detalle->cantidad_solicitada }}</td>
                    <td>{{ $detalle->observaciones ?: '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
