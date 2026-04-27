<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SolicitudInsumoDetalle extends Model
{
    use HasFactory;

    protected $table = 'solicitud_insumo_detalles';

    protected $fillable = [
        'solicitud_insumo_id',
        'insumo_id',
        'cantidad_solicitada',
        'observaciones',
    ];

    public function solicitudInsumo(): BelongsTo
    {
        return $this->belongsTo(SolicitudInsumo::class);
    }

    public function insumo(): BelongsTo
    {
        return $this->belongsTo(Insumo::class);
    }
}
