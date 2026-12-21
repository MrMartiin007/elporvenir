<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Lista de Facturas') }}
        </h2>
    </x-slot>

    @if(session('success'))
        <script>
            Swal.fire({
                title: '{{ session("success") }}',
                icon: 'success',
                confirmButtonText: "OK"
            });
        </script>
    @endif

    <style>
        .fac-card { background:#fff; border:1px solid #f0e4ea; border-radius:14px; padding:1rem 1.15rem; height:100%;
                    box-shadow:0 1px 3px rgba(136,14,79,.06); display:flex; gap:.9rem; align-items:center; }
        .fac-card .fac-ico { width:46px; height:46px; border-radius:12px; display:flex; align-items:center; justify-content:center;
                             font-size:1.15rem; flex-shrink:0; }
        .fac-card .fac-lbl { font-size:.72rem; letter-spacing:.06em; text-transform:uppercase; color:#8a7b83; font-weight:600; }
        .fac-card .fac-val { font-size:1.45rem; font-weight:700; line-height:1.15; color:#2b2023; }
        .fac-card .fac-sub { font-size:.78rem; color:#8a7b83; }
        .fac-card--main { background:linear-gradient(135deg,#d63384,#a61e63); border:0; }
        .fac-card--main .fac-ico { background:rgba(255,255,255,.18); color:#fff; }
        .fac-card--main .fac-lbl, .fac-card--main .fac-sub { color:rgba(255,255,255,.85); }
        .fac-card--main .fac-val { color:#fff; font-size:1.7rem; }

        .fac-filtros { display:flex; flex-wrap:wrap; gap:.75rem; align-items:flex-end; }
        .fac-filtros .fac-campo { display:flex; flex-direction:column; gap:.25rem; min-width:150px; flex:1 1 150px; }
        .fac-filtros .fac-campo--buscar { flex:2 1 260px; }
        .fac-filtros label { font-size:.7rem; letter-spacing:.06em; text-transform:uppercase; color:#8a7b83; font-weight:600; margin:0; }
        .fac-filtros .form-control, .fac-filtros .form-select { border-radius:10px; border-color:#e9dde3; font-size:.9rem; }
        .fac-filtros .form-control:focus, .fac-filtros .form-select:focus { border-color:#d63384; box-shadow:0 0 0 .2rem rgba(214,51,132,.15); }
        .fac-buscar-wrap { position:relative; }
        .fac-buscar-wrap i { position:absolute; left:.8rem; top:50%; transform:translateY(-50%); color:#b08aa0; pointer-events:none; }
        .fac-buscar-wrap input { padding-left:2.2rem; }
        /* Select2 con el mismo aspecto que los demás campos */
        .fac-filtros .select2-container { width:100% !important; display:block; }
        .fac-filtros .select2-container--default .select2-selection--single { height:38px; border:1px solid #e9dde3; border-radius:10px; display:flex; align-items:center; }
        .fac-filtros .select2-container--default .select2-selection--single .select2-selection__rendered { line-height:36px; padding-left:.75rem; padding-right:2rem; font-size:.9rem; color:#212529; }
        .fac-filtros .select2-container--default .select2-selection--single .select2-selection__arrow { height:36px; right:.35rem; }
        .fac-filtros .select2-container--default .select2-selection--single .select2-selection__clear { margin-right:.4rem; color:#b08aa0; }
        .fac-filtros .select2-container--default.select2-container--focus .select2-selection--single,
        .fac-filtros .select2-container--default.select2-container--open .select2-selection--single { border-color:#d63384; box-shadow:0 0 0 .2rem rgba(214,51,132,.15); }
        .select2-dropdown { border-color:#e9dde3 !important; border-radius:10px !important; overflow:hidden; box-shadow:0 10px 30px rgba(136,14,79,.12); }
        .select2-container--default .select2-search--dropdown .select2-search__field { border-radius:8px; border-color:#e9dde3; padding:.4rem .6rem; }
        .select2-container--default .select2-results__option--highlighted[aria-selected] { background:#d63384; }
        .fac-limpiar { border-radius:10px; font-size:.85rem; white-space:nowrap; }
        .fac-cargando { opacity:.55; pointer-events:none; transition:opacity .15s; }

        #tablaFacturas thead th { font-size:.75rem; letter-spacing:.05em; text-transform:uppercase; border-bottom:0; white-space:nowrap; }
        #tablaFacturas td { vertical-align:middle; }
    </style>

    <div class="py-1">
        <div class="container-fluid">
            {{-- Resumen de lo que coincide con el filtro (todas las páginas, no solo la que se ve) --}}
            @php $soloAnuladas = request('estado') === '0'; @endphp
            <div class="row g-3 mb-3">
                <div class="col-12 col-md-6 col-xl-3">
                    <div class="fac-card fac-card--main">
                        <div class="fac-ico"><i class="fas fa-file-invoice-dollar"></i></div>
                        <div>
                            <div class="fac-lbl">{{ $soloAnuladas ? 'Total anuladas' : 'Total de facturas' }}{{ $hayFiltros ? ' · filtro' : '' }}</div>
                            <div class="fac-val">Q. {{ number_format($soloAnuladas ? $resumen['anulado'] : $resumen['total_valido'], 2) }}</div>
                            <div class="fac-sub">
                                @if($soloAnuladas)
                                    {{ $resumen['cant_anulado'] }} facturas anuladas
                                @else
                                    {{ $resumen['cantidad'] - $resumen['cant_anulado'] }} facturas · sin contar anuladas
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-xl-3">
                    <div class="fac-card">
                        <div class="fac-ico" style="background:#fff4d6; color:#b7791f;"><i class="fas fa-hourglass-half"></i></div>
                        <div>
                            <div class="fac-lbl">Pendientes</div>
                            <div class="fac-val">Q. {{ number_format($resumen['pendiente'], 2) }}</div>
                            <div class="fac-sub">{{ $resumen['cant_pendiente'] }} facturas</div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-xl-3">
                    <div class="fac-card">
                        <div class="fac-ico" style="background:#dff5e8; color:#1b7a4b;"><i class="fas fa-check-circle"></i></div>
                        <div>
                            <div class="fac-lbl">Pagadas</div>
                            <div class="fac-val">Q. {{ number_format($resumen['pagado'], 2) }}</div>
                            <div class="fac-sub">{{ $resumen['cant_pagado'] }} facturas</div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-xl-3">
                    <div class="fac-card">
                        <div class="fac-ico" style="background:#fde2e4; color:#c0392b;"><i class="fas fa-ban"></i></div>
                        <div>
                            <div class="fac-lbl">Anuladas</div>
                            <div class="fac-val">Q. {{ number_format($resumen['anulado'], 2) }}</div>
                            <div class="fac-sub">{{ $resumen['cant_anulado'] }} facturas</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg">
                <div class="d-flex justify-content-between align-items-center p-4 border-bottom">
                    <a href="{{ route('facturas.create') }}" class="btn text-white" style="background-color: #d63384;">
                        <i class="fas fa-plus me-2"></i> Nueva Factura
                    </a>
                    <span class="text-muted small">
                        {{ $facturas->total() }} {{ $facturas->total() === 1 ? 'resultado' : 'resultados' }}
                    </span>
                </div>

                {{-- Filtros: se aplican solos al cambiar cualquier campo --}}
                <form method="GET" action="{{ route('facturas.index') }}" id="formFiltros" class="p-4 border-bottom" style="background:#fffafc;">
                    <div class="fac-filtros">
                        <div class="fac-campo fac-campo--buscar">
                            <label for="f-buscar">Buscar</label>
                            <div class="fac-buscar-wrap">
                                <i class="fas fa-search"></i>
                                <input id="f-buscar" type="search" name="buscar" value="{{ request('buscar') }}" autocomplete="off"
                                    class="form-control" placeholder="N° de factura o empresa">
                            </div>
                        </div>
                        <div class="fac-campo">
                            <label for="f-estado">Estado</label>
                            <select id="f-estado" name="estado" class="form-select">
                                <option value="">Todos</option>
                                <option value="pagadas" @selected(request('estado') === 'pagadas')>Todas las pagadas</option>
                                @foreach($estados as $valor => $nombre)
                                    <option value="{{ $valor }}" @selected(request('estado') !== null && request('estado') !== '' && request('estado') !== 'pagadas' && (string) request('estado') === (string) $valor)>{{ $nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="fac-campo">
                            <label for="f-empresa">Empresa</label>
                            <select id="f-empresa" name="empresa" class="form-select">
                                <option value="">Todas</option>
                                @foreach($empresas as $emp)
                                    <option value="{{ $emp->id }}" @selected((string) request('empresa') === (string) $emp->id)>{{ $emp->nombre_empresa }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="fac-campo" style="flex:0 1 160px;">
                            <label for="f-desde">Desde</label>
                            <input id="f-desde" type="date" name="desde" value="{{ request('desde') }}" class="form-control">
                        </div>
                        <div class="fac-campo" style="flex:0 1 160px;">
                            <label for="f-hasta">Hasta</label>
                            <input id="f-hasta" type="date" name="hasta" value="{{ request('hasta') }}" class="form-control">
                        </div>
                        @if($hayFiltros)
                            <div class="fac-campo" style="flex:0 0 auto; min-width:0;">
                                <a href="{{ route('facturas.index') }}" class="btn btn-outline-secondary fac-limpiar">
                                    <i class="fas fa-times me-1"></i> Limpiar
                                </a>
                            </div>
                        @endif
                    </div>
                    <noscript><button type="submit" class="btn btn-primary mt-3">Filtrar</button></noscript>
                </form>
                <div class="p-4">
                    <div class="table-responsive">
                        <table class="table table-hover table-bordered" id="tablaFacturas">
                            <thead class="text-center" style="background-color: #fce4ec; color: #880e4f;">
                                <tr>
                                    <th>#</th>
                                    <th>N° Factura</th>
                                    <th>Empresa</th>
                                    <th>Monto</th>
                                    <th>Estado</th>
                                    <th>Foto</th>
                                    <th>Fecha Registro</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($facturas as $factura)
                                    <tr class="text-center align-middle">
                                        <td>{{ $facturas->firstItem() + $loop->index }}</td>
                                        <td>{{ $factura->numero_factura }}</td>
                                        <td>{{ $factura->empresa->nombre_empresa ?? 'Sin empresa' }}</td>
                                        <td>Q. {{ number_format($factura->monto, 2) }}</td>
                                        <td>
                                            <span class="badge 
                                                                                                                {{ $factura->estado == 2 ? 'bg-success' : '' }}
                                                                                                                {{ $factura->estado == 1 ? 'bg-warning' : '' }}
                                                                                                                {{ $factura->estado == 0 ? 'bg-danger' : '' }}
                                                                                                                {{ $factura->estado == 3 ? 'bg-info' : '' }}
                                                                                                                {{ $factura->estado == 4 ? 'bg-secondary' : '' }}
                                                                                                                {{ $factura->estado == 5 ? 'bg-primary' : '' }}
                                                                                                            ">
                                                @if($factura->estado == 0) Anulada @endif
                                                @if($factura->estado == 1) Pendiente @endif
                                                @if($factura->estado == 2) Pagada (Efectivo) @endif
                                                @if($factura->estado == 3) Pagada (Cheque) @endif
                                                @if($factura->estado == 4) Pagada (Tarjeta) @endif
                                                @if($factura->estado == 5) Pagada (Depósito) @endif
                                            </span>
                                        </td>
                                        <td>
                                            @if($factura->foto_fac)
                                                <img src="{{ asset('storage/' . $factura->foto_fac) }}"
                                                    class="rounded-circle object-cover cursor-pointer"
                                                    style="width: 45px; height: 45px;" alt="Foto Factura" data-bs-toggle="modal"
                                                    data-bs-target="#fotoModal"
                                                    onclick="mostrarImagen('{{ asset('storage/' . $factura->foto_fac) }}')">
                                            @else
                                                <span class="text-muted">Sin foto</span>
                                            @endif
                                        </td>
                                        <td>{{ $factura->created_at->format('Y-m-d H:i') }}</td>
                                        <td>
                                            @if($factura->estado == 1)
                                                <a href="{{ route('facturas.liquidar', $factura->id) }}"
                                                    class="btn btn-sm btn-success me-1" title="Liquidar">
                                                    <i class="fas fa-check"></i>
                                                </a>
                                                <form action="{{ route('facturas.destroy', $factura->id) }}" method="POST"
                                                    class="d-inline form-anular">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" title="Anular">
                                                        <i class="fas fa-ban"></i>
                                                    </button>
                                                </form>
                                                <a href="{{ route('facturas.show', $factura->id) }}"
                                                    class="btn btn-sm btn-primary me-1" title="Ver Detalles">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('facturas.edit', $factura->id) }}"
                                                    class="btn btn-sm btn-warning me-1" title="Editar">
                                                    <i class="fas fa-pen"></i>
                                                </a>

                                            @else
                                                <a href="{{ route('facturas.show', $factura->id) }}"
                                                    class="btn btn-sm btn-primary me-1" title="Ver Detalles">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center text-muted py-4">No hay facturas con esos filtros.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <!-- Pagination Links -->
                    <div class="mt-4">
                        {{ $facturas->links() }}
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
                    <img id="modalImage" src="" alt="Foto de Factura" class="img-fluid rounded">
                </div>
            </div>
        </div>
    </div>

    <script>
        // Filtros automáticos: los campos de lista y fecha filtran al cambiar; el buscador espera a que dejes de escribir
        (function () {
            var form = document.getElementById('formFiltros');
            if (!form) return;
            var enviar = function () {
                document.querySelector('.p-4 .table-responsive')?.classList.add('fac-cargando');
                form.submit();
            };
            // Listas con buscador (Select2): Empresa se puede escribir para encontrarla; Estado es corta, sin buscador
            $('#f-empresa').select2({ width: '100%', language: { noResults: function () { return 'Sin coincidencias'; } } });
            $('#f-estado').select2({ minimumResultsForSearch: Infinity, width: '100%' });
            // Select2 avisa los cambios por jQuery
            $('#f-estado, #f-empresa').on('change', enviar);
            form.querySelectorAll('input[type=date]').forEach(function (c) { c.addEventListener('change', enviar); });

            var buscar = document.getElementById('f-buscar'), espera = null;
            buscar.addEventListener('input', function () { clearTimeout(espera); espera = setTimeout(enviar, 500); });
            form.addEventListener('submit', function () { clearTimeout(espera); });

            // Tras filtrar por texto, el cursor vuelve al buscador para seguir escribiendo
            if (buscar.value) { buscar.focus(); buscar.setSelectionRange(buscar.value.length, buscar.value.length); }
        })();

        function mostrarImagen(ruta) {
            document.getElementById('modalImage').src = ruta;
        }

        $(document).ready(function () {
            $('.form-anular').submit(function (e) {
                e.preventDefault();
                Swal.fire({
                    title: '¿Anular Factura?',
                    text: "La factura pasará a estado ANULADA. Esta acción no se puede deshacer.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Sí, anular',
                    cancelButtonText: 'Cancelar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        this.submit();
                    }
                });
            });
        });
    </script>
</x-app-layout>