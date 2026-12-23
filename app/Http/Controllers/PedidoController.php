<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\Producto;
use App\Models\DatosEnvio;
use App\Models\DetallePedido;
use App\Models\Departamento;
use App\Models\Municipio;
use App\Models\TarifaEnvio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class PedidoController extends Controller
{
    /**
     * Mostrar lista de pedidos
     */
    public function index(Request $request)
    {
        // Pestaña activa: web por defecto, redes sociales, o "cancelados" (junta los de todos los canales)
        $canal = $request->query('canal');
        $enCancelados = $canal === 'cancelados';
        if (!$enCancelados && !array_key_exists($canal, Pedido::CANALES)) {
            $canal = 'web';
        }

        // Los cancelados salen de la pestaña de su canal y se ven solo en "Cancelados"
        $query = $enCancelados
            ? Pedido::query()->where('estado', 'cancelado')
            : Pedido::query()->where('canal', $canal)->where('estado', '!=', 'cancelado');

        // Filtro por estado
        if (!$enCancelados && $request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        // Búsqueda por nombre o número de pedido
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('numero_pedido', 'like', "%$search%")
                    ->orWhere('nombre_cliente', 'like', "%$search%");
            });
        }

        // Filtro por forma de pago
        $pago = $request->query('pago');
        if ($pago === 'pagado') {
            $query->where('forma_pago', 'pagado');
        } elseif ($pago === 'contra_entrega') {
            $query->where('forma_pago', 'contra_entrega');
        } elseif ($pago === 'deposito') {
            $query->porDepositar();
        } elseif ($pago === 'por_cobrar') {
            $query->porCobrar();
        } elseif ($pago === 'reembolsado') {
            $query->whereNotNull('reembolsado_en');
        }

        // Resumen de dinero según los filtros activos (sin contar cancelados)
        $resumen = [
            'cobrado' => (float) (clone $query)->cobrados()->sum(DB::raw(Pedido::SQL_SIN_ENVIO)),
            'por_cobrar' => (float) (clone $query)->porCobrar()->sum(DB::raw(Pedido::SQL_SIN_ENVIO)),
            'cant_por_cobrar' => (clone $query)->porCobrar()->count(),
            'reembolsado' => (float) (clone $query)->whereNotNull('reembolsado_en')->sum(DB::raw(Pedido::SQL_SIN_ENVIO)),
            'cant_reembolsado' => (clone $query)->whereNotNull('reembolsado_en')->count(),
        ];

        $pedidos = $query->with('datosEnvio')->orderBy('created_at', 'desc')->paginate(10)->withQueryString();

        // Pedidos pendientes por canal (el numerito de cada pestaña)
        $pendientesPorCanal = Pedido::where('estado', 'pendiente')
            ->selectRaw('canal, COUNT(*) as cuenta')
            ->groupBy('canal')
            ->pluck('cuenta', 'canal');

        $totalCancelados = Pedido::where('estado', 'cancelado')->count();

        return view('pedidos.index', compact('pedidos', 'canal', 'pendientesPorCanal', 'resumen', 'totalCancelados'));
    }

    /**
     * Pantalla para registrar un pedido que llegó por una red social.
     */
    public function create(Request $request)
    {
        $canal = in_array($request->query('canal'), Pedido::canalesSociales(), true)
            ? $request->query('canal')
            : Pedido::canalesSociales()[0];

        $tarifa = TarifaEnvio::where('activo', true)->latest()->first();
        $envio = $tarifa ? (float) $tarifa->costo : 35.00;

        $departamentos = Departamento::activos()->orderBy('nombre')->get(['id', 'nombre']);

        // Si el guardado falló, se reconstruye el carrito con lo que se había escogido
        $previos = collect(old('items', []))->filter(fn ($i) => !empty($i['producto_id']));
        $itemsPrevios = [];
        if ($previos->isNotEmpty()) {
            $productos = Producto::with(['ultimaEntrada', 'marca'])
                ->whereIn('id', $previos->pluck('producto_id'))->get()->keyBy('id');
            foreach ($previos as $item) {
                $prod = $productos->get($item['producto_id']);
                if ($prod) {
                    $itemsPrevios[] = $this->productoParaPanel($prod) + ['cantidad' => max(1, (int) ($item['cantidad'] ?? 1))];
                }
            }
        }

        return view('pedidos.crear', compact('canal', 'envio', 'departamentos', 'itemsPrevios'));
    }

    /**
     * Guardar un pedido de red social. Funciona como un pedido en línea, pero nace "confirmado"
     * y el stock se descuenta al registrarlo.
     */
    public function store(Request $request)
    {
        $datos = $request->validate([
            'canal' => 'required|in:' . implode(',', Pedido::canalesSociales()),
            'items' => 'required|array|min:1',
            'items.*.producto_id' => 'required|integer|exists:productos,id',
            'items.*.cantidad' => 'required|integer|min:1|max:999',
            'nombre' => 'required|string|max:255',
            'telefono' => 'required|string|max:20',
            'departamento_id' => 'required|exists:departamentos,id',
            'municipio_id' => 'required|exists:municipios,id',
            'direccion' => 'required|string|max:500',
            'notas' => 'nullable|string|max:1000',
            'envio' => 'required|numeric|min:0|max:99999',
            'forma_pago' => 'required|in:contra_entrega,pagado',
        ], [
            'forma_pago.required' => 'Indica si el pedido es contra entrega o ya está pagado.',
            'items.required' => 'Agrega al menos un producto al pedido.',
            'items.min' => 'Agrega al menos un producto al pedido.',
            'nombre.required' => 'El nombre del cliente es obligatorio.',
            'telefono.required' => 'El teléfono es obligatorio.',
            'departamento_id.required' => 'Selecciona el departamento.',
            'municipio_id.required' => 'Selecciona el municipio.',
            'direccion.required' => 'La dirección de entrega es obligatoria.',
            'envio.required' => 'Indica el costo de envío (puede ser 0).',
        ]);

        // El municipio debe pertenecer al departamento escogido
        $municipioValido = Municipio::where('id', $datos['municipio_id'])
            ->where('departamento_id', $datos['departamento_id'])->exists();
        if (!$municipioValido) {
            return back()->withInput()->withErrors(['municipio_id' => 'El municipio no corresponde al departamento.']);
        }

        // Un mismo producto repetido se suma en una sola línea
        $cantidades = [];
        foreach ($datos['items'] as $item) {
            $id = (int) $item['producto_id'];
            $cantidades[$id] = ($cantidades[$id] ?? 0) + (int) $item['cantidad'];
        }

        $productos = Producto::with('ultimaEntrada')->whereIn('id', array_keys($cantidades))->get()->keyBy('id');

        // Precios y stock siempre se toman de la base, nunca de lo que mande el navegador
        $problemas = [];
        $lineas = [];
        foreach ($cantidades as $id => $cantidad) {
            $producto = $productos->get($id);
            $precio = (float) ($producto?->precio_actual ?? 0);

            if (!$producto || $precio <= 0) {
                $problemas[] = ($producto->detalle_producto ?? "Producto #$id") . ': no tiene precio de venta.';
                continue;
            }
            if ((int) $producto->stock < $cantidad) {
                $problemas[] = $producto->detalle_producto . ': solo hay ' . (int) $producto->stock . ' en existencia.';
                continue;
            }
            $lineas[] = ['producto' => $producto, 'cantidad' => $cantidad, 'precio' => $precio];
        }

        if ($problemas) {
            return back()->withInput()->with('error', 'Revisa el pedido: ' . implode(' ', $problemas));
        }

        DB::beginTransaction();
        try {
            $subtotal = collect($lineas)->sum(fn ($l) => $l['precio'] * $l['cantidad']);
            $envio = round((float) $datos['envio'], 2);

            $pedido = Pedido::create([
                'nombre_cliente' => $datos['nombre'],
                'telefono_cliente' => $datos['telefono'],
                'email_cliente' => null,
                'departamento_id' => $datos['departamento_id'],
                'municipio_id' => $datos['municipio_id'],
                'direccion_cliente' => $datos['direccion'],
                'notas_cliente' => $datos['notas'] ?? '',
                'subtotal' => $subtotal,
                'descuento' => 0,
                'envio' => $envio,
                'total' => $subtotal + $envio,
                'cantidad_productos' => collect($lineas)->sum('cantidad'),
                // Los pedidos de redes sociales nacen confirmados (el stock se descuenta aquí mismo)
                'estado' => 'confirmado',
                'numero_pedido' => Pedido::generarNumeroPedido(),
                'canal' => $datos['canal'],
                'creado_por' => auth()->id(),
                'forma_pago' => $datos['forma_pago'],
                // Si el cliente ya pagó, el dinero cuenta desde que se registra el pedido
                'pagado_en' => $datos['forma_pago'] === 'pagado' ? now() : null,
                'pagado_por' => $datos['forma_pago'] === 'pagado' ? auth()->id() : null,
            ]);

            foreach ($lineas as $l) {
                DetallePedido::create([
                    'pedidos_id' => $pedido->id,
                    'productos_id' => $l['producto']->id,
                    'cantidad' => $l['cantidad'],
                    'precio_unitario' => $l['precio'],
                    'descuento' => 0,
                    'subtotal' => $l['precio'] * $l['cantidad'],
                ]);

                // Al nacer confirmado se descuenta el stock, bloqueando la fila para no vender de más
                $producto = Producto::lockForUpdate()->find($l['producto']->id);
                if (!$producto || (int) $producto->stock < $l['cantidad']) {
                    throw new \RuntimeException(($producto->detalle_producto ?? 'Producto') . ': ya no hay existencia suficiente.');
                }
                $producto->decrement('stock', $l['cantidad']);
            }

            DB::commit();

            return redirect()->route('pedidos.show', $pedido->id)
                ->with('success', 'Pedido de ' . Pedido::CANALES[$datos['canal']]['nombre'] . ' registrado como ' . $pedido->numero_pedido . '. Ya quedó confirmado y el stock se descontó.');
        } catch (\RuntimeException $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Revisa el pedido: ' . $e->getMessage());
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Error al registrar pedido de red social', ['exception' => $e]);
            return back()->withInput()->with('error', 'No se pudo guardar el pedido. Intenta de nuevo.');
        }
    }
    /**
     * Mostrar detalles del pedido
     */
    public function show($id)
    {
        $pedido = Pedido::with('detalles.producto', 'departamento', 'municipio')->findOrFail($id);
        $pedido->marcarVisto(); // abrirlo le quita la marca de "nuevo"
        return view('pedidos.show', compact('pedido'));
    }

    /** Lo consulta el panel cada pocos segundos para la campana y el aviso sonoro. */
    public function novedades(Request $request)
    {
        $web = fn () => Pedido::where('canal', 'web')->where('estado', '!=', 'cancelado');

        return response()->json([
            'pendientes' => Pedido::where('estado', 'pendiente')->count(),
            'ultimo' => (int) Pedido::where('canal', 'web')->max('id'),
            'nuevos' => $request->filled('desde') ? $web()->where('id', '>', (int) $request->query('desde'))->count() : 0,
        ]);
    }

    /**
     * Actualizar estado del pedido
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'estado' => 'required|in:pendiente,confirmado,en_proceso,enviado,entregado,cancelado'
        ]);

        $pedido = Pedido::with('detalles')->findOrFail($id);
        $nuevoEstado = $request->estado;
        $estadoAnterior = $pedido->estado;

        // Si el estado no cambia, retornar
        if ($nuevoEstado === $estadoAnterior) {
            return back()->with('info', 'El pedido ya tiene ese estado.');
        }

        DB::beginTransaction();
        try {
            // Lógica de Stock

            // 1. Si pasamos a CONFIRMADO (desde pendiente o cancelado) -> Descontar Stock
            if ($nuevoEstado === 'confirmado' && ($estadoAnterior === 'pendiente' || $estadoAnterior === 'cancelado')) {
                foreach ($pedido->detalles as $detalle) {
                    $producto = Producto::find($detalle->productos_id);
                    if ($producto) {
                        // Solo descontar si hay stock disponible, nunca dejar en negativo
                        if ($producto->stock > 0) {
                            $descontar = min($producto->stock, $detalle->cantidad);
                            $producto->decrement('stock', $descontar);
                        }
                    }
                }
            }

            // 2. Si pasamos a CANCELADO (desde confirmado, enviado o entregado) -> Devolver Stock
            // Nota: Si estaba pendiente, nunca se descontó, así que no se devuelve.
            if ($nuevoEstado === 'cancelado' && in_array($estadoAnterior, ['confirmado', 'en_proceso', 'enviado'])) {
                foreach ($pedido->detalles as $detalle) {
                    $producto = Producto::find($detalle->productos_id);
                    if ($producto) {
                        $producto->increment('stock', $detalle->cantidad);
                    }
                }
            }

            // 3. Casos especiales:
            // De Entregado a Cancelado? Raro, pero si pasa, devolvemos stock.
            if ($nuevoEstado === 'cancelado' && $estadoAnterior === 'entregado') {
                foreach ($pedido->detalles as $detalle) {
                    $producto = Producto::find($detalle->productos_id);
                    if ($producto) {
                        $producto->increment('stock', $detalle->cantidad);
                    }
                }
            }

            // Actualizar estado
            $pedido->estado = $nuevoEstado;

            // Cancelar un pedido que ya estaba pagado: el pago pasa a "reembolsado"
            if ($nuevoEstado === 'cancelado' && $pedido->pagado_en !== null && $pedido->reembolsado_en === null) {
                $pedido->reembolsado_en = now();
            }

            // Reactivar un pedido reembolsado: ese pago ya no existe, vuelve a contra entrega por cobrar
            if ($estadoAnterior === 'cancelado' && $nuevoEstado !== 'cancelado' && $pedido->reembolsado_en !== null) {
                $pedido->reembolsado_en = null;
                $pedido->pagado_en = null;
                $pedido->pagado_por = null;
                $pedido->forma_pago = 'contra_entrega';
            }

            $pedido->save();

            DB::commit();

            return back()->with('success', "Estado actualizado a " . ucfirst($nuevoEstado));

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error al actualizar el pedido: ' . $e->getMessage());
        }
    }

    /**
     * Registrar (o deshacer) el cobro de un pedido contra entrega.
     */
    public function actualizarPago(Request $request, Pedido $pedido)
    {
        $request->validate(['accion' => 'required|in:pagar,depositar,deshacer']);

        if ($pedido->estado === 'cancelado') {
            return back()->with('error', 'Un pedido cancelado no se puede cobrar.');
        }

        // La paquetería deposita unos días después de entregar: aquí se confirma que el dinero ya llegó
        if ($request->accion === 'depositar') {
            if (!$pedido->pendienteDeposito()) {
                return back()->with('error', 'Este pedido no está pendiente de depósito.');
            }
            $pedido->marcarPagado(auth()->id());

            return back()->with('success', 'Depósito confirmado: el pedido ' . $pedido->numero_pedido . ' ya cuenta como cobrado.');
        }

        if ($request->accion === 'pagar') {
            if ($pedido->pagado_en !== null) {
                return back()->with('info', 'El pedido ya estaba pagado.');
            }
            // Solo se puede marcar como pagado un pedido confirmado (los pendientes primero se confirman)
            if ($pedido->estado !== 'confirmado') {
                return back()->with('error', 'Confirma el pedido antes de marcarlo como pagado.');
            }
            // Si se marca antes de entregarlo, el cliente ya pagó: queda como "Pagado".
            $pedido->forma_pago = 'pagado';
            $pedido->pagado_en = now();
            $pedido->pagado_por = auth()->id();
            $pedido->save();

            return back()->with('success', 'Pedido marcado como pagado.');
        }

        // Deshacer: solo pagos registrados por un usuario (los pedidos antiguos no se tocan)
        if ($pedido->pagado_en === null || $pedido->pagado_por === null || $pedido->estado === 'entregado') {
            return back()->with('error', 'Este pago no se puede deshacer.');
        }
        $pedido->forma_pago = 'contra_entrega';
        $pedido->pagado_en = null;
        $pedido->pagado_por = null;
        $pedido->save();

        return back()->with('success', 'Se quitó el pago: el pedido vuelve a contra entrega por cobrar.');
    }

    /**
     * Buscar productos para agregar al pedido (AJAX)
     */
    public function searchProducts(Request $request)
    {
        $term = trim((string) $request->get('term'));

        $query = Producto::with(['ultimaEntrada', 'marca']);

        if ($term !== '') {
            // Cada palabra debe aparecer en el código, un código adicional, el nombre o la marca
            foreach (preg_split('/\s+/', $term) as $palabra) {
                $query->where(function ($q) use ($palabra) {
                    $q->where('codigo_producto', 'like', "%$palabra%")
                        ->orWhereHas('codigos', fn ($c) => $c->where('codigo', 'like', "%$palabra%"))
                        ->orWhere('detalle_producto', 'like', "%$palabra%")
                        ->orWhereHas('marca', fn ($m) => $m->where('nombre_marca', 'like', "%$palabra%"));
                });
            }
            // Primero el código exacto (lector de barras)
            $query->orderByRaw('CASE WHEN codigo_producto = ? THEN 0 ELSE 1 END', [$term]);
        }

        $productos = $query->orderBy('detalle_producto')->take(20)->get();

        return response()->json($productos->map(fn ($prod) => $this->productoParaPanel($prod))->values());
    }

    /** Datos de un producto para las pantallas del panel (búsqueda y carrito). */
    private function productoParaPanel(Producto $prod): array
    {
        return [
            'id' => $prod->id,
            'codigo' => $prod->codigo_producto,
            'nombre' => $prod->detalle_producto,
            'marca' => $prod->marca->nombre_marca ?? null,
            'stock' => (int) $prod->stock,
            'precio' => (float) ($prod->precio_actual ?? 0),
            'imagen' => $prod->foto_producto ? asset('storage/' . $prod->foto_producto) : null,
        ];
    }
    /**
     * Agregar producto al pedido
     */
    public function addDetail(Request $request, $pedidoId)
    {
        $request->validate([
            'producto_id' => 'required|exists:productos,id',
            'cantidad' => 'nullable|integer|min:1'
        ]);

        $pedido = Pedido::findOrFail($pedidoId);
        $producto = Producto::with('ultimaEntrada')->findOrFail($request->producto_id);

        $cantidad = $request->input('cantidad', 1);
        $precio = (float) ($producto->precio_actual ?? 0);

        if ($precio <= 0) {
            return back()->with('error', 'El producto no tiene precio venta registrado.');
        }

        DB::beginTransaction();
        try {
            // Verificar si el producto ya existe en el pedido para agruparlo
            $detalleExistente = DetallePedido::where('pedidos_id', $pedido->id)
                ->where('productos_id', $producto->id)
                ->first();

            if ($detalleExistente) {
                $detalleExistente->cantidad += $cantidad;
                $detalleExistente->subtotal = $detalleExistente->cantidad * $detalleExistente->precio_unitario;
                $detalleExistente->save();
            } else {
                DetallePedido::create([
                    'pedidos_id' => $pedido->id,
                    'productos_id' => $producto->id,
                    'cantidad' => $cantidad,
                    'precio_unitario' => $precio,
                    'subtotal' => $precio * $cantidad
                ]);
            }

            // Si el pedido está CONFIRMADO, descontar stock (Permisivo)
            if (in_array($pedido->estado, ['confirmado', 'enviado', 'entregado'])) {
                if ($producto->stock > 0) {
                    $descontar = min($producto->stock, $cantidad);
                    $producto->decrement('stock', $descontar);
                }
            }

            // Recalcular totales del pedido
            $this->recalculateTotals($pedido);

            DB::commit();
            return back()->with('success', 'Producto agregado al pedido.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error al agregar producto: ' . $e->getMessage());
        }
    }

    /**
     * Marcar pedido como ENVIADO (con guía y comprobante)
     */
    public function markAsShipped(Request $request, $id)
    {
        $request->validate([
            'numero_guia' => 'required|string|max:255',
            'comprobante' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $pedido = Pedido::findOrFail($id);

        if ($pedido->estado == 'cancelado') {
            return back()->with('error', 'No se puede enviar un pedido cancelado.');
        }

        DB::beginTransaction();
        try {
            // Guardar archivo
            if ($request->hasFile('comprobante')) {
                $file = $request->file('comprobante');
                $path = $file->store('comprobantes', 'public');
                $tipo = $file->getClientOriginalExtension() == 'pdf' ? 'pdf' : 'img';

                DatosEnvio::create([
                    'pedidos_id' => $pedido->id,
                    'numero_guia' => $request->numero_guia,
                    'comprobante' => $path,
                    'tipo_comprobante' => $tipo
                ]);
            }

            // Cambiar estado
            // Si no estaba confirmado, descontar stock ahora (aunque debería estar confirmado antes de enviar)
            if ($pedido->estado == 'pendiente') {
                foreach ($pedido->detalles as $detalle) {
                    if ($detalle->producto && $detalle->producto->stock > 0) {
                        $descontar = min($detalle->producto->stock, $detalle->cantidad);
                        $detalle->producto->decrement('stock', $descontar);
                    }
                }
            }

            $pedido->estado = 'enviado';
            $pedido->save();

            DB::commit();
            return back()->with('success', 'Pedido marcado como ENVIADO correctamente.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error al procesar envío: ' . $e->getMessage());
        }
    }

    /**
     * Actualizar detalle del pedido (Cantidad)
     */
    public function updateDetail(Request $request, $pedidoId, $detalleId)
    {
        $request->validate([
            'cantidad' => 'nullable|integer|min:1',
            'descuento' => 'nullable|numeric|min:0'
        ]);

        $detalle = DetallePedido::findOrFail($detalleId);
        $pedido = Pedido::findOrFail($pedidoId); // Aseguramos que existe

        // Verificar que el detalle pertenezca al pedido especificado en la ruta (seguridad)
        if ($detalle->pedidos_id != $pedido->id) {
            return back()->with('error', 'El detalle no pertenece al pedido especificado.');
        }

        // Validación de descuento
        if ($request->filled('descuento')) {
            if ($request->descuento > $detalle->precio_unitario) {
                return back()->with('error', 'El descuento no puede ser mayor al precio del producto.');
            }
            $detalle->descuento = $request->descuento;
        }

        $nuevaCantidad = $request->filled('cantidad') ? (int) $request->cantidad : $detalle->cantidad;
        $cantidadAnterior = (int) $detalle->cantidad;

        // Si solo se actualiza descuento, nuevaCantidad = cantidadAnterior, diff = 0.
        // Solo verificamos stock si cambia la cantidad.
        if ($nuevaCantidad !== $cantidadAnterior) {

            DB::beginTransaction();
            try {
                // Si el pedido ya estaba CONFIRMADO (o en proceso), ajustar stock
                if (in_array($pedido->estado, ['confirmado', 'enviado', 'entregado'])) {
                    $producto = Producto::find($detalle->productos_id);

                    if ($producto) {
                        $diferencia = $nuevaCantidad - $cantidadAnterior;

                        if ($diferencia > 0) {
                            // Aumentó la cantidad: Intentar descontar stock
                            if ($producto->stock > 0) {
                                $descontar = min($producto->stock, $diferencia);
                                $producto->decrement('stock', $descontar);
                            }
                        } elseif ($diferencia < 0) {
                            // Disminuyó la cantidad: Devolver stock siempre
                            $producto->increment('stock', abs($diferencia));
                        }
                    }
                }
            } catch (\Exception $e) {
                DB::rollBack();
                return back()->with('error', 'Error al actualizar stock: ' . $e->getMessage());
            }
            DB::commit();
        }

        // Actualizar detalle (Cantidad y Subtotal)
        $detalle->cantidad = $nuevaCantidad;
        // Subtotal = (Precio - Descuento) * Cantidad
        $detalle->subtotal = ($detalle->precio_unitario - ($detalle->descuento ?? 0)) * $nuevaCantidad;
        $detalle->save();

        // Recalcular totales del pedido
        $this->recalculateTotals($pedido);

        return back()->with('success', 'Detalle actualizado correctamente.');
    }

    /**
     * Eliminar detalle del pedido
     */
    public function destroyDetail($pedidoId, $detalleId)
    {
        $detalle = DetallePedido::findOrFail($detalleId);
        $pedido = Pedido::findOrFail($pedidoId);

        if ($detalle->pedidos_id != $pedido->id) {
            return back()->with('error', 'El detalle no pertenece al pedido.');
        }

        DB::beginTransaction();
        try {
            // Si el pedido ya estaba CONFIRMADO, devolver stock
            if (in_array($pedido->estado, ['confirmado', 'enviado', 'entregado'])) {
                $producto = Producto::find($detalle->productos_id);
                if ($producto) {
                    $producto->increment('stock', $detalle->cantidad);
                }
            }

            $detalle->delete();

            // Recalcular totales
            $this->recalculateTotals($pedido);

            DB::commit();
            return back()->with('success', 'Producto eliminado del pedido.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error al eliminar producto: ' . $e->getMessage());
        }
    }

    /**
     * Recalcular totales del pedido (Subtotal, Envío, Total)
     */
    private function recalculateTotals(Pedido $pedido)
    {
        // 1. Calcular Subtotal
        $pedido->subtotal = $pedido->detalles()->sum('subtotal');

        // 2. Obtener Costo de Envío
        // Usamos la última tarifa activa, o mantenemos la que tiene si no hay tarifa, o 35 por defecto
        $tarifa = \App\Models\TarifaEnvio::where('activo', true)->latest()->first();
        $costoEnvio = $tarifa ? $tarifa->costo : 35.00; // Default 35 si no hay config

        // Los pedidos web siguen la tarifa vigente; los de redes sociales conservan el envío acordado con el cliente
        if ($pedido->esWeb()) {
            $pedido->envio = $costoEnvio;
        }

        // 3. Calcular Total
        if ($pedido->subtotal > 0) {
            $pedido->total = $pedido->subtotal + $pedido->envio;
        } else {
            $pedido->total = 0; // Si no hay productos, total 0 (opcional, o cobrar solo envío?)
        }

        $pedido->save();
    }
}
