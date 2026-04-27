<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Insumo extends Model
{
    use HasFactory;

    protected $table = 'insumos';

    protected $fillable = [
        'codigo',
        'descripcion',
        'unidad_medida',
        'estatus',
    ];

    public function solicitudInsumoDetalles(): HasMany
    {
        return $this->hasMany(SolicitudInsumoDetalle::class);
    }
}
