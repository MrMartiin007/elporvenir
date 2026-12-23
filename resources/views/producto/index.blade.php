<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Lista de productos registrados') }}
        </h2>
    </x-slot>

    {{-- Notificaciones SweetAlert --}}
    @if(session('success_title') && session('success_text'))
        <script>
            Swal.fire({
                icon: 'success',
                title: "{{ session('success_title') }}",
                html: "<small class='text-white bg-green-600 px-2 py-1 rounded'>{{ session('success_text') }}</small>",
                confirmButtonText: "OK"
            });
        </script>
    @endif

    @if (session('success'))
        <script>Swal.fire('{{ session("success") }}', '', 'success');</script>
    @endif

    @if (session('error'))
        <script>Swal.fire('{{ session("error") }}', '', 'error');</script>
    @endif

    <div class="py-1">
        <div class="container-fluid">
            <div class="bg-white shadow-sm sm:rounded-lg">
                <div class="d-flex justify-content-between align-items-center p-4 border-bottom">
                    <a href="{{ route('productos.create') }}" class="btn text-white" style="background-color: #d63384;">
                        <i class="fa fa-plus me-2"></i> Crear Nuevo
                    </a>

                    <div style="width: min(100%, 420px);">
                        @include('partials.admin-buscador', ['destino' => 'listado', 'placeholder' => 'Código, nombre o marca…', 'extras' => ['vista' => $vista, 'marca' => $marca, 'dias' => $dias ?: null]])
                    </div>
                </div>
                {{-- Filtros: se aplican al tocarlos --}}
                @php
                    $explicacion = [
                        '' => 'Todos los productos, los modificados más recientemente primero.',
                        'mas_vendidos' => 'Ordenados por unidades vendidas, en tienda y en pedidos en línea.',
                        'populares' => 'Ordenados por la cantidad de pedidos de la web y redes en que aparecen.',
                        'sin_ventas' => 'Tienen existencia pero no se han vendido. Buenos candidatos para una oferta.',
                        'nuevos' => 'Los creados más recientemente primero.',
                        'ofertas' => 'Productos marcados como oferta.',
                        'stock_bajo' => 'Les quedan de 1 a 3 unidades. Conviene reabastecer.',
                        'agotados' => 'No tienen existencia.',
                        'sin_foto' => 'No tienen ninguna foto.',
                        'sin_descripcion' => 'No tienen descripción. Primero los que tienen existencia.',
                    ][$vista];
                    $verVendidos = $conVentas && $vista !== 'sin_ventas';
                    $precio = fn ($v) => is_numeric($v) && (float) $v > 0 ? 'Q ' . number_format((float) $v, 2) : '—';
                @endphp
                <div class="px-4 pt-3">
                    <div class="filtros-chips">
                        @foreach($vistas as $clave => [$nombre, $icono])
                            <a href="{{ route('productos.index', array_filter(['vista' => $clave, 'marca' => $marca, 'dias' => $dias, 'buscar' => request('buscar')])) }}"
                                class="chip {{ $vista === $clave ? 'activo' : '' }}">
                                <i class="fas {{ $icono }} me-1"></i>{{ $nombre }}
                            </a>
                        @endforeach
                    </div>
                    <form method="GET" action="{{ route('productos.index') }}" class="row g-3 mt-0 filtros-selects">
                        <input type="hidden" name="vista" value="{{ $vista }}">
                        <input type="hidden" name="buscar" value="{{ request('buscar') }}">
                        <div class="col-12 col-sm-6 col-lg-4">
                            <label for="filtroMarca" class="filtro-titulo">Marca</label>
                            <select name="marca" id="filtroMarca" class="form-select">
                                <option value="">Todas las marcas</option>
                                @foreach($marcas as $id => $nombre)
                                    <option value="{{ $id }}" @selected($marca === $id)>{{ $nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        @if($conVentas)
                            <div class="col-12 col-sm-6 col-lg-3">
                                <label for="filtroDias" class="filtro-titulo">Periodo de ventas</label>
                                <select name="dias" id="filtroDias" class="form-select filtro-select" onchange="this.form.submit()">
                                    <option value="">Todo el tiempo</option>
                                    @foreach([30 => 'Últimos 30 días', 90 => 'Últimos 90 días', 365 => 'Último año'] as $valor => $texto)
                                        <option value="{{ $valor }}" @selected($dias === $valor)>{{ $texto }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @endif
                    </form>
                    <div class="filtro-resumen">
                        <span><strong>{{ number_format($productos->total()) }}</strong> producto(s) · {{ $explicacion }}</span>
                        @if($vista || $marca || request('buscar'))
                            <a href="{{ route('productos.index') }}"><i class="fas fa-rotate-left me-1"></i>Quitar filtros</a>
                        @endif
                    </div>
                </div>
                <style>
                    .filtros-chips { display: flex; flex-wrap: wrap; gap: .4rem; }
                    .filtros-chips .chip { border: 1px solid #f3c4d8; color: #880e4f; background: #fff; border-radius: 50px; padding: .35rem .85rem; font-size: .85rem; text-decoration: none; white-space: nowrap; }
                    .filtros-chips .chip:hover { background: #fff3f8; }
                    .filtros-chips .chip.activo { background: #d63384; border-color: #d63384; color: #fff; }
                    .filtro-titulo { display: block; font-size: .7rem; font-weight: 700; text-transform: uppercase; letter-spacing: .04em; color: #880e4f; margin-bottom: .3rem; }
                    .filtros-selects .filtro-select, .filtros-selects .select2-selection--single { height: 42px !important; border: 1px solid #f3c4d8 !important; border-radius: 12px !important; background-color: #fff; font-size: .9rem; box-shadow: none; }
                    .filtros-selects .filtro-select:focus, .filtros-selects .select2-container--open .select2-selection--single { border-color: #d63384 !important; box-shadow: 0 0 0 3px rgba(214, 51, 132, .15) !important; }
                    .filtros-selects .select2-selection__rendered { line-height: 40px !important; padding-left: .85rem !important; color: #33282a !important; }
                    .filtros-selects .select2-selection__arrow { height: 40px !important; right: 8px !important; }
                    .select2-dropdown { border-color: #f3c4d8 !important; border-radius: 12px !important; overflow: hidden; }
                    .select2-search__field { border-radius: 8px !important; border-color: #f3c4d8 !important; outline: none; }
                    .select2-results__option--highlighted.select2-results__option--selectable { background: #d63384 !important; }
                    .filtro-resumen { display: flex; flex-wrap: wrap; justify-content: space-between; gap: .5rem; margin-top: .9rem; padding: .6rem .85rem; background: #fdf2f7; border-radius: 10px; font-size: .85rem; color: #5c4a52; }
                    .filtro-resumen a { color: #d63384; text-decoration: none; font-weight: 600; white-space: nowrap; }
                    #tablaProductos thead th { font-size: .72rem; text-transform: uppercase; letter-spacing: .04em; color: #880e4f; background: #fce4ec; white-space: nowrap; }
                    .prod-celda { display: flex; align-items: center; gap: .75rem; text-align: left; }
                    .prod-foto { flex: 0 0 52px; width: 52px; height: 52px; border-radius: 10px; border: 1px solid #eee; background: #fdf2f7; color: #e8a5c3; display: flex; align-items: center; justify-content: center; overflow: hidden; }
                    .prod-foto img { width: 100%; height: 100%; object-fit: cover; cursor: pointer; font-size: 0; }
                    .prod-nombre { font-weight: 600; color: #2b2024; line-height: 1.3; }
                    .prod-datos { font-size: .76rem; color: #857680; margin-top: 2px; }
                    .estado-stock { display: inline-block; border-radius: 50px; padding: .2rem .7rem; font-size: .78rem; font-weight: 600; white-space: nowrap; }
                    .stock-ok { background: #e6f4ea; color: #1e6b34; }
                    .stock-bajo { background: #fff3cd; color: #8a6100; }
                    .stock-no { background: #fde2e4; color: #b02a37; }
                    .precio-venta { font-weight: 700; font-size: 1rem; color: #2b2024; white-space: nowrap; }
                    .precio-extra { font-size: .74rem; color: #857680; white-space: nowrap; }
                    @media (max-width: 767px) { .filtros-chips { flex-wrap: nowrap; overflow-x: auto; padding-bottom: .4rem; } }
                </style>
                <script>
                    document.addEventListener('DOMContentLoaded', function () {
                        $('#filtroMarca').select2({ width: '100%' }).on('change', function () { this.form.submit(); });
                    });
                </script>

                <div class="p-4">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle" id="tablaProductos">
                            <thead class="text-center">
                                <tr>
                                    <th>#</th>
                                    <th class="text-start">Producto</th>
                                    <th>Existencia</th>
                                    @if($verVendidos)<th>{{ $vista === 'populares' ? 'Pedidos en línea' : 'Vendidos' }}</th>@endif
                                    <th>Precios</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($productos as $producto)
                                    @php $existencia = (int) $producto->stock; @endphp
                                    <tr class="text-center">
                                        <td class="text-muted">{{ $loop->iteration + ($productos->currentPage() - 1) * $productos->perPage() }}</td>
                                        <td>
                                            <div class="prod-celda">
                                                <div class="prod-foto">
                                                    @if($producto->foto_producto)
                                                        <img src="{{ asset('storage/' . $producto->foto_producto) }}" alt="Foto"
                                                            data-bs-toggle="modal" data-bs-target="#fotoModal"
                                                            onclick="mostrarImagen(this.src)"
                                                            onerror="this.parentNode.innerHTML='<i class=&quot;fas fa-image&quot;></i>'">
                                                    @else
                                                        <i class="fas fa-image" title="Sin foto"></i>
                                                    @endif
                                                </div>
                                                <div>
                                                    <div class="prod-nombre">
                                                        {{ $producto->detalle_producto }}
                                                        @if($producto->oferta)<span class="badge bg-warning text-dark ms-1">Oferta{{ $producto->descuento ? ' -' . $producto->descuento . '%' : '' }}</span>@endif
                                                    </div>
                                                    <div class="prod-datos">
                                                        {{ $producto->marca?->nombre_marca ?? 'Sin marca' }} · Código {{ $producto->codigo_producto }}
                                                        @if($producto->codigos->isNotEmpty())
                                                            <span title="Otros códigos: {{ $producto->codigos->pluck('codigo')->implode(', ') }}">(+{{ $producto->codigos->count() }} más)</span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            @if($existencia <= 0)
                                                <span class="estado-stock stock-no">Agotado</span>
                                            @else
                                                <span class="estado-stock {{ $existencia <= 3 ? 'stock-bajo' : 'stock-ok' }}">
                                                    {{ $existencia }} {{ $existencia === 1 ? 'unidad' : 'unidades' }}
                                                </span>
                                            @endif
                                        </td>
                                        @if($verVendidos)
                                            <td>
<div>                                                @if($vista === 'populares')
                                                    <strong>{{ number_format($producto->veces) }} {{ (int) $producto->veces === 1 ? 'pedido' : 'pedidos' }}</strong>
                                                    <div class="precio-extra">{{ number_format($producto->unidades) }} unidades</div>
                                                @else
                                                    <strong>{{ number_format($producto->unidades) }} unidades</strong>
                                                    <div class="precio-extra">en {{ number_format($producto->veces) }} {{ (int) $producto->veces === 1 ? 'venta' : 'ventas' }}</div>
                                                @endif</div>
                                            </td>
                                        @endif
                                        <td>
                                            <div>@if($producto->descuento)<div class="precio-extra text-decoration-line-through">{{ $precio($producto->precio_normal) }}</div>@endif
                                            <div class="precio-venta">{{ $precio($producto->precio_actual) }}</div>
                                            <div class="precio-extra">Costo {{ $precio($producto->ultimaEntrada?->precio_costo) }}</div>
                                            <div class="precio-extra">Docena {{ $precio($producto->ultimaEntrada?->precio_docena) }}</div></div>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('productos.show', $producto->id) }}" class="btn btn-sm"
                                                    style="color: #d63384; border-color: #d63384;" title="Ver">
                                                    <i class="fa fa-eye"></i>
                                                </a>
                                                <a href="{{ route('productos.edit', $producto->id) }}" class="btn btn-sm"
                                                    style="color: #198754; border-color: #198754;" title="Editar">
                                                    <i class="fa fa-edit"></i>
                                                </a>
                                                <form action="{{ route('productos.destroy', $producto->id) }}" method="POST"
                                                    class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm"
                                                        style="color: #dc3545; border-color: #dc3545;" title="Eliminar"
                                                        onclick="return confirm('¿Estás seguro de eliminar este producto?')">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted p-5">
                                            <i class="fas fa-box-open fa-3x mb-3" style="color: #f8bbd0;"></i>
                                            <p>No se encontraron productos con esos filtros.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                        <div class="mt-4 d-flex justify-content-end">
                            {{ $productos->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal para mostrar imagen -->
    <div class="modal fade" id="fotoModal" tabindex="-1" aria-labelledby="fotoModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body text-center">
                    <img id="modalImage" src="" alt="Foto del producto" class="img-fluid rounded">
                </div>
            </div>
        </div>
    </div>

    <script>
        function mostrarImagen(ruta) {
            document.getElementById('modalImage').src = ruta;
        }
    </script>


</x-app-layout>
