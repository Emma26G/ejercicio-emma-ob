<?php

namespace Database\Seeders;

use App\Models\Insumo;
use Illuminate\Database\Seeder;

class InsumoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $insumos = [
            ['codigo' => 'MNT001', 'descripcion' => 'Foco LED 9W', 'unidad_medida' => 'pieza'],
            ['codigo' => 'MNT002', 'descripcion' => 'Tornillo galvanizado 1/4', 'unidad_medida' => 'pieza'],
            ['codigo' => 'MNT003', 'descripcion' => 'Pintura vinilica blanca', 'unidad_medida' => 'litro'],
            ['codigo' => 'MNT004', 'descripcion' => 'Cinta aislante', 'unidad_medida' => 'rollo'],
            ['codigo' => 'MNT005', 'descripcion' => 'Lubricante multiusos', 'unidad_medida' => 'lata'],
        ];

        $codigos = collect($insumos)->pluck('codigo')->all();

        Insumo::query()
            ->whereNotIn('codigo', $codigos)
            ->delete();

        foreach ($insumos as $insumo) {
            Insumo::query()->updateOrCreate(
                ['codigo' => $insumo['codigo']],
                [...$insumo, 'estatus' => 'activo']
            );
        }
    }
}
