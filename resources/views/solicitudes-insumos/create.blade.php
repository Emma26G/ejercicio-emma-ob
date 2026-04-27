@extends('layouts.app')

@section('content')
    <div class="header">
        <h1>Crear solicitud</h1>
        <a href="{{ route('solicitudes-insumos.index') }}" class="btn">Volver</a>
    </div>

    <form method="POST" action="{{ route('solicitudes-insumos.store') }}">
        @csrf

        <div class="field" style="margin-bottom: 16px;">
            <label for="observaciones">Observaciones</label>
            <textarea id="observaciones" name="observaciones" rows="3">{{ old('observaciones') }}</textarea>
        </div>

        <h3>Detalles de insumos</h3>

        @for ($i = 0; $i < 3; $i++)
            <div class="detail-row">
                <div class="grid">
                    <div class="field">
                        <label for="detalles_{{ $i }}_insumo_id">Insumo {{ $i + 1 }}</label>
                        <select id="detalles_{{ $i }}_insumo_id" name="detalles[{{ $i }}][insumo_id]">
                            <option value="">Seleccione un insumo</option>
                            @foreach ($insumos as $insumo)
                                <option value="{{ $insumo->id }}" @selected(old("detalles.$i.insumo_id") == $insumo->id)>
                                    {{ $insumo->codigo }} - {{ $insumo->descripcion }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="field">
                        <label for="detalles_{{ $i }}_cantidad">Cantidad solicitada</label>
                        <input
                            id="detalles_{{ $i }}_cantidad"
                            type="number"
                            min="1"
                            step="0.01"
                            name="detalles[{{ $i }}][cantidad_solicitada]"
                            value="{{ old("detalles.$i.cantidad_solicitada") }}"
                        >
                    </div>
                </div>

                <div class="field">
                    <label for="detalles_{{ $i }}_observaciones">Observaciones del detalle</label>
                    <input
                        id="detalles_{{ $i }}_observaciones"
                        type="text"
                        name="detalles[{{ $i }}][observaciones]"
                        value="{{ old("detalles.$i.observaciones") }}"
                    >
                </div>
            </div>
        @endfor

        <button type="submit" class="btn btn-primary">Guardar solicitud</button>
    </form>
@endsection
