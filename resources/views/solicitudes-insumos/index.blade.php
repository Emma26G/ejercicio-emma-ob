@extends('layouts.app')

@section('content')
    <div class="header">
        <h1>Listado de Solicitudes de Insumos</h1>
        <a href="{{ route('solicitudes-insumos.create') }}" class="btn btn-primary">Crear solicitud</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>Folio</th>
                <th>Usuario</th>
                <th>Fecha</th>
                <th>Estatus</th>
                <th>Total de insumos</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($solicitudes as $solicitud)
                <tr>
                    <td>{{ $solicitud->folio }}</td>
                    <td>{{ $solicitud->user->name }}</td>
                    <td>{{ $solicitud->fecha_solicitud->format('Y-m-d') }}</td>
                    <td>{{ ucfirst($solicitud->estatus) }}</td>
                    <td>{{ (float) ($solicitud->detalles_sum_cantidad_solicitada ?? 0) }}</td>
                    <td>
                        <a href="{{ route('solicitudes-insumos.show', $solicitud) }}" class="btn">Ver</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">No hay solicitudes registradas.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="pagination">
        {{ $solicitudes->links() }}
    </div>
@endsection
