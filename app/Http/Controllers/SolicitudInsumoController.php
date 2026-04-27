<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSolicitudInsumoRequest;
use App\Models\Insumo;
use App\Models\SolicitudInsumo;
use App\Services\SolicitudInsumoService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SolicitudInsumoController extends Controller
{
    public function __construct(private readonly SolicitudInsumoService $solicitudInsumoService)
    {
    }

    public function index(): View
    {
        $solicitudes = SolicitudInsumo::query()
            ->with(['user', 'detalles'])
            ->withSum('detalles', 'cantidad_solicitada')
            ->latest('id')
            ->paginate(10);

        return view('solicitudes-insumos.index', compact('solicitudes'));
    }

    public function create(): View
    {
        $insumos = Insumo::query()
            ->where('estatus', 'activo')
            ->orderBy('codigo')
            ->get();

        return view('solicitudes-insumos.create', compact('insumos'));
    }

    public function store(StoreSolicitudInsumoRequest $request): RedirectResponse
    {
        $solicitud = $this->solicitudInsumoService->crear($request->validated());

        return redirect()
            ->route('solicitudes-insumos.show', $solicitud)
            ->with('success', 'Solicitud creada correctamente.');
    }

    public function show(SolicitudInsumo $solicitud): View
    {
        $solicitud->load(['user', 'detalles.insumo']);

        return view('solicitudes-insumos.show', compact('solicitud'));
    }

    public function cancel(SolicitudInsumo $solicitud): RedirectResponse
    {
        if ($solicitud->estatus === 'pendiente') {
            $solicitud->update(['estatus' => 'cancelada']);
        }

        return redirect()
            ->route('solicitudes-insumos.show', $solicitud)
            ->with('success', 'Solicitud cancelada correctamente.');
    }

    public function authorizeSolicitud(SolicitudInsumo $solicitud): RedirectResponse
    {
        if ($solicitud->estatus === 'pendiente') {
            $solicitud->update(['estatus' => 'autorizada']);
        }

        return redirect()
            ->route('solicitudes-insumos.show', $solicitud)
            ->with('success', 'Solicitud autorizada correctamente.');
    }
}
