<?php

namespace App\Services;

use App\Models\SolicitudInsumo;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class SolicitudInsumoService
{
    /**
     * @param  array<string, mixed>  $validatedData
     */
    public function crear(array $validatedData): SolicitudInsumo
    {
        $userId = Auth::id();

        if (! $userId) {
            throw new RuntimeException('No hay usuario autenticado para crear la solicitud.');
        }

        return DB::transaction(function () use ($validatedData, $userId) {
            $solicitud = SolicitudInsumo::create([
                'user_id' => $userId,
                'folio' => $this->generarFolio(),
                'fecha_solicitud' => now()->toDateString(),
                'estatus' => 'pendiente',
                'observaciones' => $validatedData['observaciones'] ?? null,
            ]);

            foreach ($validatedData['detalles'] as $detalle) {
                $solicitud->detalles()->create([
                    'insumo_id' => $detalle['insumo_id'],
                    'cantidad_solicitada' => $detalle['cantidad_solicitada'],
                    'observaciones' => $detalle['observaciones'] ?? null,
                ]);
            }

            return $solicitud->load(['user', 'detalles.insumo']);
        });
    }

    private function generarFolio(): string
    {
        $ultimo = SolicitudInsumo::query()
            ->latest('id')
            ->value('folio');

        $ultimoNumero = 0;

        if ($ultimo && preg_match('/SOL-(\d+)/', $ultimo, $coincidencias)) {
            $ultimoNumero = (int) $coincidencias[1];
        }

        return 'SOL-'.str_pad((string) ($ultimoNumero + 1), 6, '0', STR_PAD_LEFT);
    }
}
