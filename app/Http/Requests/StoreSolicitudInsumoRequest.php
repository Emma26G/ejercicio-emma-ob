<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSolicitudInsumoRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $detalles = collect($this->input('detalles', []))
            ->filter(fn ($detalle) => ! empty($detalle['insumo_id']) || ! empty($detalle['cantidad_solicitada']))
            ->values()
            ->all();

        $this->merge([
            'detalles' => $detalles,
        ]);
    }

    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'observaciones' => ['nullable', 'string', 'max:500'],
            'detalles' => ['required', 'array', 'min:1'],
            'detalles.*.insumo_id' => ['required', 'exists:insumos,id'],
            'detalles.*.cantidad_solicitada' => ['required', 'numeric', 'min:1'],
            'detalles.*.observaciones' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'observaciones.max' => 'Las observaciones generales no deben exceder 500 caracteres.',
            'detalles.required' => 'Debes agregar al menos un detalle de insumo.',
            'detalles.array' => 'El formato de los detalles no es valido.',
            'detalles.min' => 'Debes agregar al menos un detalle de insumo.',
            'detalles.*.insumo_id.required' => 'Selecciona un insumo en cada renglon capturado.',
            'detalles.*.insumo_id.exists' => 'El insumo seleccionado no existe.',
            'detalles.*.cantidad_solicitada.required' => 'La cantidad solicitada es obligatoria.',
            'detalles.*.cantidad_solicitada.numeric' => 'La cantidad solicitada debe ser numerica.',
            'detalles.*.cantidad_solicitada.min' => 'La cantidad solicitada debe ser mayor o igual a 1.',
            'detalles.*.observaciones.max' => 'Las observaciones del detalle no deben exceder 255 caracteres.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'detalles.0.insumo_id' => 'insumo del renglon 1',
            'detalles.1.insumo_id' => 'insumo del renglon 2',
            'detalles.2.insumo_id' => 'insumo del renglon 3',
            'detalles.0.cantidad_solicitada' => 'cantidad solicitada del renglon 1',
            'detalles.1.cantidad_solicitada' => 'cantidad solicitada del renglon 2',
            'detalles.2.cantidad_solicitada' => 'cantidad solicitada del renglon 3',
            'detalles.0.observaciones' => 'observaciones del renglon 1',
            'detalles.1.observaciones' => 'observaciones del renglon 2',
            'detalles.2.observaciones' => 'observaciones del renglon 3',
        ];
    }
}
