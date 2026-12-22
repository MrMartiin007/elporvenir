<?php

namespace App\Http\Controllers;

use App\Models\Factura;
use App\Models\Empresa;
use App\Models\Cheque;
use App\Models\TarjetaCredito;
use App\Models\Deposito;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * Class FacturaController
 * @package App\Http\Controllers
 */
class FacturaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Etiquetas de los estados (se usan en el filtro y en el resumen)
        $estados = [
            1 => 'Pendiente',
            2 => 'Pagada (Efectivo)',
            3 => 'Pagada (Cheque)',
            4 => 'Pagada (Tarjeta)',
            5 => 'Pagada (Depósito)',
            0 => 'Anulada',
        ];

        // Filtros: todos opcionales y combinables
        $base = Factura::query()
            ->when(filled($request->buscar), function ($q) use ($request) {
                $b = trim($request->buscar);
                $q->where(function ($q) use ($b) {
                    $q->where('numero_factura', 'like', "%{$b}%")
                        ->orWhereHas('empresa', fn ($e) => $e->where('nombre_empresa', 'like', "%{$b}%"));
                });
            })
            ->when($request->estado === 'pagadas', fn ($q) => $q->whereIn('estado', [2, 3, 4, 5]))
            ->when(
                filled($request->estado) && array_key_exists((int) $request->estado, $estados) && $request->estado !== 'pagadas',
                fn ($q) => $q->where('estado', (int) $request->estado)
            )
            ->when(filled($request->empresa), fn ($q) => $q->where('empresas_id', $request->empresa))
            ->when(filled($request->desde), fn ($q) => $q->whereDate('created_at', '>=', $request->desde))
            ->when(filled($request->hasta), fn ($q) => $q->whereDate('created_at', '<=', $request->hasta));

        // Resumen de TODO lo que coincide con el filtro (no solo la página que se ve)
        $porEstado = (clone $base)->selectRaw('estado, COUNT(*) as cantidad, COALESCE(SUM(monto), 0) as total')
            ->groupBy('estado')->get()->keyBy('estado');

        $resumen = [
            'cantidad' => $porEstado->sum('cantidad'),
            'total' => $porEstado->sum('total'),
            // Las anuladas no son dinero real: el total principal no las cuenta (se muestran aparte)
            'pendiente' => (float) ($porEstado[1]->total ?? 0),
            'pagado' => (float) collect([2, 3, 4, 5])->sum(fn ($e) => $porEstado[$e]->total ?? 0),
            'anulado' => (float) ($porEstado[0]->total ?? 0),
            'cant_pendiente' => (int) ($porEstado[1]->cantidad ?? 0),
            'cant_pagado' => (int) collect([2, 3, 4, 5])->sum(fn ($e) => $porEstado[$e]->cantidad ?? 0),
            'cant_anulado' => (int) ($porEstado[0]->cantidad ?? 0),
        ];
        $resumen['total_valido'] = $resumen['pendiente'] + $resumen['pagado'];

        $facturas = (clone $base)->with('empresa')
            ->orderBy('updated_at', 'desc')
            ->paginate(10)
            ->withQueryString();

        $empresas = Empresa::orderBy('nombre_empresa')->get(['id', 'nombre_empresa']);
        $hayFiltros = collect(['buscar', 'estado', 'empresa', 'desde', 'hasta'])
            ->contains(fn ($k) => filled($request->$k));

        return view('factura.index', compact('facturas', 'empresas', 'estados', 'resumen', 'hayFiltros'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $factura = new Factura();
        $empresas = Empresa::all();
        return view('factura.create', compact('factura', 'empresas'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'numero_factura' => 'required|unique:facturas,numero_factura|string|max:255',
            'monto' => 'required|numeric',
            'empresas_id' => 'required',
            'foto_fac' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->except('foto_fac');
        $data['estado'] = 1;

        if ($request->hasFile('foto_fac')) {
            $data['foto_fac'] = $request->file('foto_fac')->store('facturas', 'public');
        }

        Factura::create($data);

        return redirect()->route('facturas.index')
            ->with('success', 'Factura creada exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $factura = Factura::with(['empresa', 'cheque', 'tarjetaCredito', 'deposito'])->findOrFail($id);
        return view('factura.show', compact('factura'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $factura = Factura::find($id);
        $empresas = Empresa::all();
        return view('factura.edit', compact('factura', 'empresas'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Factura $factura)
    {
        $request->validate([
            'numero_factura' => 'required|string|max:255|unique:facturas,numero_factura,' . $factura->id,
            'monto' => 'required|numeric',
            'empresas_id' => 'required|exists:empresas,id',
            'estado' => 'required',
            'foto_fac' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->except('foto_fac');

        // Procesar la imagen si se subió una nueva
        if ($request->hasFile('foto_fac')) {
            // Eliminar imagen anterior si existe
            if ($factura->foto_fac && Storage::disk('public')->exists($factura->foto_fac)) {
                Storage::disk('public')->delete($factura->foto_fac);
            }
            $data['foto_fac'] = $request->file('foto_fac')->store('facturas', 'public');
        }

        $factura->update($data);

        return redirect()->route('facturas.index')
            ->with('success', 'Factura actualizada exitosamente.');
    }

    /**
     * Anula (soft delete logic for status) the specified resource from storage.
     * Renaming destroy or just updating logic. Keeping destroy name for route consistency but changing logic.
     */
    public function destroy($id)
    {
        $factura = Factura::find($id);
        $factura->estado = 0; // Anulada
        $factura->save();

        return redirect()->route('facturas.index')
            ->with('success', 'Factura anulada exitosamente.');
    }

    // --- Liquidation Methods ---

    public function liquidar($id)
    {
        $factura = Factura::findOrFail($id);
        return view('factura.liquidar', compact('factura'));
    }

    public function pagarEfectivo($id)
    {
        $factura = Factura::findOrFail($id);
        $factura->estado = 2; // Pagada en Efectivo
        $factura->save();

        return redirect()->route('facturas.index')
            ->with('success', 'Factura liquidada en efectivo exitosamente.');
    }

    public function pagarCheque(Request $request)
    {
        $request->validate([
            'facturas_id' => 'required|exists:facturas,id',
            'no_cheque' => 'required|string|unique:cheques,no_cheque',
            'fecha_cobro' => 'required|date',
            'foto_ch' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->all();
        $data['estado'] = 1; // Estado del cheque

        if ($request->hasFile('foto_ch')) {
            $data['foto_ch'] = $request->file('foto_ch')->store('cheques', 'public');
        }

        Cheque::create($data);

        $factura = Factura::findOrFail($request->facturas_id);
        $factura->estado = 3; // Pagada con Cheque
        $factura->save();

        return redirect()->route('facturas.index')
            ->with('success', 'Factura liquidada con cheque exitosamente.');
    }

    public function pagarTarjeta(Request $request)
    {
        $request->validate([
            'facturas_id' => 'required|exists:facturas,id',
            'no_autorizacion' => 'unique:tarjeta_credito,no_autorizacion|required|string',
            'fecha_pago' => 'required|date',
            'foto_tc' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->all();
        $data['estado'] = 1; // Estado de la transaccion tarjeta

        if ($request->hasFile('foto_tc')) {
            $data['foto_tc'] = $request->file('foto_tc')->store('tarjetas', 'public');
        }

        TarjetaCredito::create($data);

        $factura = Factura::findOrFail($request->facturas_id);
        $factura->estado = 4; // Pagada con Tarjeta
        $factura->save();

        return redirect()->route('facturas.index')
            ->with('success', 'Factura liquidada con tarjeta de crédito exitosamente.');
    }

    public function pagarDeposito(Request $request)
    {
        $request->validate([
            'facturas_id' => 'required|exists:facturas,id',
            'no_deposito' => 'unique:depositos,no_deposito|required|string',
            'fecha_deposito' => 'required|date',
            'foto_deposito' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('foto_deposito')) {
            $data['foto_deposito'] = $request->file('foto_deposito')->store('depositos', 'public');
        }

        Deposito::create($data);

        $factura = Factura::findOrFail($request->facturas_id);
        $factura->estado = 5; // Pagada con Depósito
        $factura->save();

        return redirect()->route('facturas.index')
            ->with('success', 'Factura liquidada con depósito exitosamente.');
    }
}
