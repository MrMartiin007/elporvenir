<?php

namespace App\Http\Controllers;

use App\Models\CodigoNoEncontrado;
use App\Models\Entrada;
use App\Models\Marca;
use App\Models\Producto;
use App\Http\Requests\ProductoRequest;
use App\Services\CodigosProducto;
use App\Services\ImageVariants;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

/**
 * Class ProductoController
 * @package App\Http\Controllers
 */
class ProductoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $buscar = request('buscar');
        $vistas = [
            '' => ['Todos', 'fa-list'],
            'mas_vendidos' => ['Más vendidos', 'fa-trophy'],
            'populares' => ['Populares en línea', 'fa-fire'],
            'sin_ventas' => ['Sin ventas', 'fa-hourglass-half'],
            'nuevos' => ['Nuevos', 'fa-star'],
            'ofertas' => ['En oferta', 'fa-tag'],
            'stock_bajo' => ['Stock bajo', 'fa-triangle-exclamation'],
            'agotados' => ['Agotados', 'fa-ban'],
            'sin_foto' => ['Sin foto', 'fa-image'],
            'sin_descripcion' => ['Sin descripción', 'fa-align-left'],
        ];
        $vista = array_key_exists((string) request('vista'), $vistas) ? (string) request('vista') : '';
        $dias = in_array((int) request('dias'), [30, 90, 365], true) ? (int) request('dias') : 0;
        $marca = (int) request('marca') ?: null;
        $conVentas = in_array($vista, ['mas_vendidos', 'populares', 'sin_ventas'], true);
        $stock = 'CAST(productos.stock AS SIGNED)';

        $query = Producto::with(['marca', 'ultimaEntrada', 'codigos'])
            ->select('productos.*')
            ->when($buscar, fn ($q, $texto) => $q->buscar($texto))
            ->when($marca, fn ($q) => $q->where('marcas_id', $marca));

        if ($conVentas) {
            $query->leftJoinSub($this->unidadesVendidas($dias, $vista === 'populares'), 'v', 'v.productos_id', '=', 'productos.id')
                ->addSelect(DB::raw('COALESCE(v.unidades, 0) AS unidades'), DB::raw('COALESCE(v.veces, 0) AS veces'));
        }

        match ($vista) {
            'mas_vendidos' => $query->where('v.unidades', '>', 0)->orderByDesc('unidades')->orderByDesc('veces'),
            'populares' => $query->where('v.unidades', '>', 0)->orderByDesc('veces')->orderByDesc('unidades'),
            'sin_ventas' => $query->whereNull('v.unidades')->whereRaw("$stock > 0")->orderByRaw("$stock DESC"),
            'nuevos' => $query->orderByDesc('created_at')->orderByDesc('id'),
            'ofertas' => $query->where('oferta', 1),
            'stock_bajo' => $query->whereRaw("$stock BETWEEN 1 AND 3")->orderByRaw($stock),
            'agotados' => $query->whereRaw("$stock <= 0"),
            'sin_foto' => $query->where(fn ($q) => $q->whereNull('foto_producto')->orWhere('foto_producto', '')),
            'sin_descripcion' => $query->where(fn ($q) => $q->whereNull('descripcion')->orWhere('descripcion', ''))->orderByRaw("$stock > 0 DESC"),
            default => null,
        };

        // Orden de desempate (o el orden normal cuando no hay vista)
        $buscar ? $query->porRelevancia($buscar) : $query->orderByDesc('updated_at');

        $productos = $query->paginate(10)->withQueryString();

        $marcas = Marca::orderBy('nombre_marca')->pluck('nombre_marca', 'id');

        return view('producto.index', compact('productos', 'marcas', 'vistas', 'vista', 'dias', 'marca', 'conVentas'));
    }

    /** Unidades y número de ventas por producto. "En línea" cuenta solo pedidos (web y redes). */
    private function unidadesVendidas(int $dias, bool $soloEnLinea)
    {
        $desde = $dias ? now()->subDays($dias) : null;

        $lineas = DB::table('detalle_pedidos as d')
            ->join('pedidos as p', 'p.id', '=', 'd.pedidos_id')
            ->where('p.estado', '!=', 'cancelado')
            ->when($desde, fn ($q) => $q->where('d.created_at', '>=', $desde))
            ->select('d.productos_id', DB::raw('CAST(d.cantidad AS UNSIGNED) AS cantidad'));

        if (!$soloEnLinea) {
            $lineas->unionAll(DB::table('detalle_ventas')
                ->whereNotNull('productos_id')
                ->when($desde, fn ($q) => $q->where('created_at', '>=', $desde))
                ->select('productos_id', DB::raw('CAST(cantidad AS UNSIGNED) AS cantidad')));
        }

        return DB::query()->fromSub($lineas, 'l')
            ->groupBy('productos_id')
            ->select('productos_id', DB::raw('SUM(cantidad) AS unidades'), DB::raw('COUNT(*) AS veces'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $producto = new Producto();
        $marcas = Marca::all();

        // Recibir código desde query string si existe
        $codigoPrellenado = request('codigo');

        return view('producto.create', compact('producto', 'marcas', 'codigoPrellenado'));
    }

    /**
     * Store a newly created resource in storage.
     */


    public function store(ProductoRequest $request)
    {

        $data = Arr::except($request->validated(), ['codigos_extra', 'fotos', 'fotos_orden']);
        $data['oferta'] = $request->has('oferta') ? 1 : 0;
        $data['descuento_oferta'] = $data['oferta'] ? ($data['descuento_oferta'] ?? null) : null;
        // La columna no acepta NULL: se crea vacía y la galería pone la principal
        $data['foto_producto'] = '';

        // Producto, códigos adicionales y entrada inicial se guardan juntos: o todo, o nada
        DB::transaction(function () use ($data, $request, &$producto) {
            $producto = Producto::create($data);

            // Códigos adicionales (también quita de "códigos no encontrados" los que ya tienen dueño)
            CodigosProducto::sincronizar($producto, (array) $request->input('codigos_extra', []));

            // Crear la entrada inicial
            Entrada::create([
                'productos_id' => $producto->id,
                'cantidad' => $request->input('cantidad'),
                'precio_costo' => $request->input('precio_costo'),
                'precio_venta' => $request->input('precio_venta'),
                'precio_docena' => $request->input('precio_docena'),
                'fecha_ingreso' => now(),
            ]);
        });

        $this->guardarFotos($request, $producto);

        return redirect()->route('productos.index')
            ->with('success', 'Producto y entrada inicial creados exitosamente.');
    }


    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $producto = Producto::with(['marca', 'ultimaEntrada', 'codigos'])->findOrFail($id);

        return view('producto.show', compact('producto'));
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Producto $producto)
    {
        $producto->load('codigos', 'ultimaEntrada');
        $marcas = Marca::all();
        return view('producto.edit', compact('producto', 'marcas'));
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(ProductoRequest $request, Producto $producto)
    {
        // Datos básicos y códigos se guardan juntos: o todo, o nada
        DB::transaction(function () use ($request, $producto) {
            $producto->update([
                'codigo_producto' => $request->codigo_producto,
                'detalle_producto' => $request->detalle_producto,
                'descripcion' => $request->descripcion,
                'marcas_id' => $request->marcas_id,
                'oferta' => $request->has('oferta') ? 1 : 0,
                'descuento_oferta' => $request->has('oferta') ? ($request->input('descuento_oferta') ?: null) : null,
            ]);

            CodigosProducto::sincronizar($producto, (array) $request->input('codigos_extra', []));
        });

        $this->guardarFotos($request, $producto);

        return redirect()->route('productos.index')
            ->with('success', 'Producto actualizado exitosamente.');
    }

    /** Aplica los cambios de la galería (solo si el formulario la envió). */
    private function guardarFotos(Request $request, Producto $producto): void
    {
        if ($request->has('fotos_gestion')) {
            app(\App\Services\FotosProducto::class)->guardar(
                $producto,
                (array) $request->input('fotos_orden', []),
                (array) $request->file('fotos', [])
            );
        }
    }

    /**
     * Borrador de descripción con IA, para el botón "Generar con IA" de crear y editar.
     */
    public function generarDescripcion(Request $request, \App\Services\DescripcionProducto $generador)
    {
        $datos = $request->validate([
            'detalle_producto' => 'required|string|max:255',
            'marcas_id' => 'nullable|exists:marcas,id',
        ]);

        $marca = !empty($datos['marcas_id']) ? Marca::find($datos['marcas_id'])?->nombre_marca : null;

        try {
            return response()->json(['descripcion' => $generador->generar($datos['detalle_producto'], $marca)]);
        } catch (\RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    public function destroy($id)
    {
        try {
            $producto = Producto::find($id);
            $fotos = $producto->rutasDeFotos();
            $producto->delete();
            $producto->fotosExtra()->delete();
            app(\App\Services\FotosProducto::class)->borrarArchivos($fotos);

            return redirect()->route('productos.index')
                ->with('success', 'Producto eliminado exitosamente.');

        } catch (\Exception $e) {
            return redirect()->route('productos.index')
                ->with('error', 'No se puede eliminar el producto, este ya tuvo ventas registradas.');
        }
    }
    /**
     * ¿Está libre este código? Lo usa el formulario para avisar en el momento, antes de guardar.
     * /admin/producto/codigo-disponible?codigo=123&ignorar=45  (ignorar = producto que se está editando)
     */
    public function codigoDisponible(Request $request)
    {
        $codigo = trim((string) $request->query('codigo', ''));
        if ($codigo === '') {
            return response()->json(['disponible' => true, 'mensaje' => null]);
        }

        $dueno = CodigosProducto::duenoDe($codigo, $request->query('ignorar') ? (int) $request->query('ignorar') : null);

        return response()->json([
            'disponible' => $dueno === null,
            'mensaje' => $dueno ? CodigosProducto::mensajeEnUso($codigo, $dueno) : null,
        ]);
    }

    /**
     * Sugerencias del buscador del panel: /admin/producto/sugerencias?q=kativa
     * Devuelve hasta 8 productos con código, marca, stock y precio, más el total de coincidencias.
     */
    public function sugerencias(Request $request)
    {
        $q = trim(mb_substr((string) $request->query('q', ''), 0, 60));
        if (mb_strlen($q) < 2) {
            return response()->json(['productos' => [], 'total' => 0]);
        }

        $total = Producto::buscar($q)->count();

        $productos = Producto::with(['marca', 'ultimaEntrada', 'codigos'])
            ->buscar($q)
            ->porRelevancia($q)
            ->limit(8)->get()
            ->map(fn (Producto $p) => [
                'id' => $p->id,
                'codigo' => $p->codigo_producto,
                // Si lo que se buscó coincide con un código adicional, se muestra cuál
                'alterno' => $p->codigos->first(fn ($c) => stripos($c->codigo, $q) !== false)?->codigo,
                'extras' => $p->codigos->count(),
                'nombre' => $p->detalle_producto,
                'marca' => $p->marca->nombre_marca ?? '',
                'stock' => (int) $p->stock,
                'precio' => is_numeric($p->ultimaEntrada?->precio_venta) ? number_format((float) $p->ultimaEntrada->precio_venta, 2) : null,
                'oferta' => (int) $p->oferta > 0,
                'foto' => ImageVariants::existe($p->foto_producto) ? ImageVariants::url($p->foto_producto, 400) : null,
                'editar' => route('productos.edit', $p->id),
            ])->values();

        return response()->json(['productos' => $productos, 'total' => $total]);
    }

    public function consultarProducto()
    {
        $buscar = request('buscar');

        $productos = null;

        if ($buscar) {
            // Código exacto primero; máximo 20 fichas para que la pantalla no se vuelva interminable
            $productos = Producto::with(['marca', 'ultimaEntrada', 'codigos'])
                ->buscar($buscar)
                ->porRelevancia($buscar)
                ->limit(20)
                ->get();
        }

        return view('producto.consultar', compact('productos', 'buscar'));
    }

}
