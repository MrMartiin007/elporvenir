<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{$tittle ?? 'Elporvenir'}}</title>
    <link rel="shortcut icon" href="{{asset('logo.jpg')}}" type="image/x-icon">


    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL"
        crossorigin="anonymous"></script>

    <link type="text/css" href="http://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/themes/south-street/jquery-ui.css"
        rel="stylesheet">
    <script type="text/javascript" src="http://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
    <script type="text/javascript" src="http://keith-wood.name/js/jquery.signature.js"></script>
    <link rel="stylesheet" type="text/css" href="http://keith-wood.name/css/jquery.signature.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.2.2/css/dataTables.dataTables.css" />

    <script src="https://cdn.datatables.net/2.2.2/js/dataTables.js"></script>
    <!-- Fonts -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap">
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />





    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased">
    <div class="d-flex" style="height: 100vh; overflow: hidden;">
        <!-- Sidebar -->
        @include('layouts.sidebar')

        <!-- Main Content -->
        <div class="flex-grow-1 bg-gray-100 overflow-auto admin-main" style="min-width: 0;">
            {{-- Barra superior con el botón del menú (solo celular y tablet) --}}
            <div class="admin-topbar">
                <button type="button" id="sidebarOpen" aria-label="Abrir menú"><i class="fas fa-bars"></i></button>
                <img src="{{ asset('logo.jpg') }}" alt="Logo">
                <strong>El Porvenir</strong>
            </div>

            <!-- Page Heading -->
            @if (isset($header))
                <header class="bg-white shadow">
                    <div class="admin-header max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8 flex justify-between items-center flex-wrap gap-2">
                        <div>
                            {{ $header }}
                        </div>

                        <div class="flex items-center gap-4">
                            {{-- Configuración de Envío --}}
                            <div class="relative">
                                <button id="tarifaBtn"
                                    class="flex items-center text-gray-500 hover:text-gray-700 focus:outline-none transition"
                                    onclick="toggleTarifaDropdown()">
                                    <div
                                        class="flex items-center bg-gray-100 rounded-full px-3 py-1 border border-gray-200 hover:bg-gray-200">
                                        <i class="fas fa-truck text-blue-500 mr-2"></i>
                                        <span
                                            class="text-sm font-bold text-gray-700">Q.{{ isset($tarifaActual) ? number_format($tarifaActual->costo, 2) : '0.00' }}</span>
                                        <i class="fas fa-chevron-down text-xs ml-2 text-gray-400"></i>
                                    </div>
                                </button>

                                {{-- Dropdown Form --}}
                                <div id="tarifaDropdown"
                                    class="hidden absolute right-0 mt-2 w-72 bg-white rounded-md shadow-lg py-1 z-50 border border-gray-100 ring-1 ring-black ring-opacity-5">
                                    <div class="px-4 py-3 border-b border-gray-100 bg-gray-50">
                                        <p class="text-sm font-medium text-gray-900">Tarifa de Envío</p>
                                        <p class="text-xs text-gray-500">Define el costo global de envío.</p>
                                    </div>
                                    <div class="p-4">
                                        <form action="{{ route('configuracion.tarifa.store') }}" method="POST">
                                            @csrf
                                            <div class="mb-3">
                                                <label for="costoEnvio"
                                                    class="block text-xs font-medium text-gray-700 mb-1">Nuevo Costo
                                                    (Q)</label>
                                                <div class="relative rounded-md shadow-sm">
                                                    <div
                                                        class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                                        <span class="text-gray-500 sm:text-sm">Q</span>
                                                    </div>
                                                    <input type="number" name="costo" id="costoEnvio" step="0.01" min="0"
                                                        class="focus:ring-blue-500 focus:border-blue-500 block w-full pl-7 sm:text-sm border-gray-300 rounded-md"
                                                        placeholder="0.00" required>
                                                </div>
                                            </div>
                                            <button type="submit"
                                                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded text-xs transition duration-150 ease-in-out">
                                                Actualizar Tarifa
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            {{-- Notificación de Pedidos --}}
                            <div class="relative">
                                <a href="{{ route('pedidos.index') }}" class="text-gray-500 hover:text-gray-700 relative"
                                    title="Pedidos Pendientes">
                                    <i class="fas fa-bell fa-lg"></i>
                                    @if(isset($pedidosPendientes))
                                        <span id="campanaContador"
                                            class="absolute top-0 right-0 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-red-100 transform translate-x-1/2 -translate-y-1/2 bg-red-600 rounded-full">
                                            {{ $pedidosPendientes }}
                                        </span>
                                    @endif
                                </a>
                            </div>
                        </div>
                    </div>
                </header>
            @endif

            <!-- Page Content -->
            <main class="admin-contenido {{ request()->routeIs('calendario.*') ? 'h-100 p-0' : 'p-4' }}">
                {{ $slot }}
            </main>
        </div>
    </div>
    </div>

    <style>
        /* Panel administrativo más compacto: Bootstrap, Tailwind e iconos miden en rem,
           así que bajar el tamaño base reduce letras, botones, tablas y espacios a la vez. */
        html { font-size: 14px; }
        @media (min-width: 1800px) { html { font-size: 15px; } }

        /* Celular y tablet: encabezado y contenido más compactos */
        @media (max-width: 991.98px) {
            .admin-header { padding-top: .75rem !important; padding-bottom: .75rem !important; }
            .admin-header h2 { font-size: 1.1rem; margin: 0; }
            .admin-contenido:not(.p-0) { padding: .75rem !important; }
        }
        @media (max-width: 575.98px) {
            #tarifaDropdown { position: fixed !important; left: .75rem; right: .75rem; top: 118px; width: auto !important; }
        }
        /* Las tablas y formularios anchos se desplazan dentro de su caja, no empujan toda la página */
        .admin-main { overflow-x: hidden; }
    </style>

    {{-- Adaptación a celular de los módulos del panel. Ventas se deja como está por ahora. --}}
    @unless (request()->routeIs('ventas.*', 'detalle-venta.*'))
        <style>
            @media (max-width: 767.98px) {
                /* Menos espacio perdido en cajas dentro de cajas */
                .admin-contenido .p-6, .admin-contenido .sm\:p-8, .admin-contenido .p-8, .admin-contenido .p-5 { padding: .85rem !important; }
                .admin-contenido .py-12 { padding-top: .5rem !important; padding-bottom: .5rem !important; }
                .admin-contenido .max-w-7xl, .admin-contenido .max-w-xl, .admin-contenido .max-w-2xl, .admin-contenido .max-w-3xl, .admin-contenido .max-w-4xl { padding-left: .25rem; padding-right: .25rem; }
                .admin-contenido .card-body { padding: .85rem; }

                /* Campos a 16 px para que el celular no haga zoom al tocarlos */
                .admin-contenido input:not([type=checkbox]):not([type=radio]):not([type=file]), .admin-contenido select, .admin-contenido textarea { font-size: 16px !important; }

                /* Pestañas: una sola fila con scroll lateral */
                .admin-contenido .nav-tabs { flex-wrap: nowrap; overflow-x: auto; overflow-y: hidden; scrollbar-width: none; }
                .admin-contenido .nav-tabs::-webkit-scrollbar { display: none; }
                .admin-contenido .nav-tabs .nav-link { white-space: nowrap; }

                /* Controles de DataTables en columna */
                .dataTables_wrapper .dataTables_length, .dataTables_wrapper .dataTables_filter,
                .dataTables_wrapper .dataTables_info, .dataTables_wrapper .dataTables_paginate { float: none !important; text-align: left !important; margin-bottom: .5rem; }
                .dataTables_wrapper .dataTables_filter label { display: block; width: 100%; }
                .dataTables_wrapper .dataTables_filter input { width: 100% !important; margin: .25rem 0 0 !important; box-sizing: border-box; }
                .dataTables_wrapper .dataTables_length select { box-sizing: border-box; }
                .dataTables_wrapper .dataTables_paginate { text-align: center !important; }
                .dt-container .dt-layout-row { flex-direction: column; align-items: stretch !important; gap: .5rem; }
                .dt-container .dt-search, .dt-container .dt-search input { width: 100% !important; margin-left: 0 !important; box-sizing: border-box; }
                .dt-container .dt-length select { box-sizing: border-box; }
                .dt-container .dt-paging { text-align: center; }

                /* Barras con botón de crear + buscador: una debajo de la otra, a todo el ancho */
                .admin-contenido .d-flex.justify-content-between.align-items-center.border-bottom {
                    flex-direction: column; align-items: stretch !important; gap: .6rem; padding: .85rem !important;
                }
                .admin-contenido .d-flex.justify-content-between.align-items-center.border-bottom > a.btn,
                .admin-contenido .d-flex.justify-content-between.align-items-center.border-bottom > .btn,
                .admin-contenido .d-flex.justify-content-between.align-items-center.border-bottom > form { width: 100%; }
                .admin-contenido .d-flex.justify-content-between.align-items-center.border-bottom > form .input-group { width: 100%; flex-wrap: nowrap; }

                /* Botones con el mismo aspecto: redondeados y fáciles de tocar */
                .admin-contenido .btn:not(.btn-sm):not(.btn-lg) {
                    display: inline-flex; align-items: center; justify-content: center; gap: .45rem;
                    min-height: 42px; padding: .5rem 1rem; border-radius: 10px; font-weight: 600; font-size: .95rem;
                    white-space: nowrap; line-height: 1.2;
                }
                .admin-contenido .btn:not(.btn-sm):not(.btn-lg) i { margin: 0 !important; }
                .admin-contenido .input-group > .btn:not(.btn-sm) { border-radius: 0 10px 10px 0; padding: .5rem .9rem; }
                .admin-contenido .input-group > .form-control:first-child { border-radius: 10px 0 0 10px; }
                .admin-contenido .btn-sm { border-radius: 8px; }

                /* Filas de botones al final de un formulario: reparten el ancho */
                .admin-contenido .justify-end:has(> .btn, > button, > a),
                .admin-contenido .justify-content-end:has(> .btn, > button, > a),
                .admin-contenido .text-end:has(> .btn) { display: flex; gap: .6rem; flex-wrap: wrap; }
                .admin-contenido .justify-end > .btn, .admin-contenido .justify-end > button, .admin-contenido .justify-end > a,
                .admin-contenido .justify-content-end > .btn, .admin-contenido .text-end > .btn { flex: 1 1 140px; }

                .admin-contenido .flex:has(> .btn) { flex-wrap: wrap; }
                .admin-contenido .flex:has(> .btn) > .btn { flex: 1 1 140px; }
                .admin-contenido form .flex:has(> a[class*="bg-"], > button[class*="bg-"]) { flex-wrap: wrap; gap: .6rem; }
                .admin-contenido form .flex:has(> a[class*="bg-"], > button[class*="bg-"]) > a[class*="bg-"],
                .admin-contenido form .flex:has(> a[class*="bg-"], > button[class*="bg-"]) > button[class*="bg-"] {
                    flex: 1 1 130px; text-align: center; justify-content: center; border-radius: 10px; min-height: 42px; padding-top: .5rem; padding-bottom: .5rem;
                }
                /* Ubicaciones: nombre y botones del departamento ordenados */
                .departamento-header > .d-flex { flex-wrap: wrap; gap: .5rem; }
                .departamento-header > .d-flex > .d-flex { flex: 1 1 0; min-width: 0; flex-wrap: wrap; row-gap: .25rem; }
                .departamento-header .action-buttons { display: flex; gap: .4rem; flex-shrink: 0; }
                .departamento-header .action-buttons form { display: inline-flex; margin: 0; }
                .departamento-header .action-buttons .btn { width: 36px; height: 36px; padding: 0; display: inline-flex; align-items: center; justify-content: center; border-radius: 9px; }
                /* Ventanas emergentes que quepan en pantalla */
                .modal-dialog { margin: .5rem; }
                .swal2-popup { width: 92% !important; padding: 1rem !important; }

                /* Tablas: cada fila se convierte en una tarjeta con "Etiqueta: valor" */
                table.tabla-movil, table.tabla-movil tbody, table.tabla-movil tr, table.tabla-movil td { display: block; width: 100% !important; }
                table.tabla-movil { border: 0 !important; min-width: 0 !important; }
                table.tabla-movil thead, .dataTables_scrollHead { display: none !important; }
                .dataTables_scrollBody { overflow: visible !important; height: auto !important; max-height: none !important; }
                table.tabla-movil tbody tr {
                    background: #fff; border: 1px solid #f0e4ea; border-radius: 12px; padding: .35rem .85rem;
                    margin-bottom: .7rem; box-shadow: 0 1px 3px rgba(136, 14, 79, .07);
                }
                table.tabla-movil tbody td {
                    display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: .25rem 1rem;
                    text-align: right !important; padding: .45rem 0 !important; border: 0 !important;
                    border-bottom: 1px dashed #f1e6ec !important; white-space: normal !important; background: transparent !important;
                }
                table.tabla-movil tbody td:last-child { border-bottom: 0 !important; }
                table.tabla-movil tbody td::before {
                    content: attr(data-label); flex: 0 0 34%; max-width: 34%; text-align: left; font-size: .68rem;
                    font-weight: 700; letter-spacing: .05em; text-transform: uppercase; color: #8a7b83;
                }
                table.tabla-movil tbody td[data-label=""]::before { display: none; }
                table.tabla-movil tbody td[data-label=""] { justify-content: flex-end; }
                table.tabla-movil tbody td[colspan] { display: block; text-align: center !important; }
                table.tabla-movil tbody td[colspan]::before { display: none; }
            }
        </style>

        <script>
            // Pone a cada celda el nombre de su columna para que la tarjeta de celular sepa qué dato es
            (function () {
                var contenedor = document.querySelector('.admin-contenido');
                if (!contenedor) return;

                function etiquetar(tabla) {
                    if (tabla.closest('.fc, .modal, .swal2-container, [data-sin-tarjetas]') || tabla.hasAttribute('data-sin-tarjetas')) return;
                    var cabeceras = tabla.querySelectorAll('thead tr:last-child th');
                    if (!cabeceras.length) return;
                    var nombres = Array.prototype.map.call(cabeceras, function (th) {
                        return th.textContent.replace(/\s+/g, ' ').trim();
                    });
                    tabla.classList.add('tabla-movil');
                    tabla.querySelectorAll('tbody tr').forEach(function (tr) {
                        Array.prototype.forEach.call(tr.children, function (td, i) {
                            if (td.tagName === 'TD' && !td.hasAttribute('data-label')) {
                                td.setAttribute('data-label', td.colSpan > 1 ? '' : (nombres[i] || ''));
                            }
                        });
                    });
                }

                function revisar() { contenedor.querySelectorAll('table').forEach(etiquetar); }

                var espera = null;
                new MutationObserver(function () { clearTimeout(espera); espera = setTimeout(revisar, 60); })
                    .observe(contenedor, { childList: true, subtree: true });
                revisar();
            })();
        </script>
    @endunless

    @include('partials.pedidos-novedades')

    <script>
        function toggleTarifaDropdown() {
            const dropdown = document.getElementById('tarifaDropdown');
            dropdown.classList.toggle('hidden');
        }

        // Cerrar dropdown al hacer click fuera
        window.addEventListener('click', function (e) {
            const btn = document.getElementById('tarifaBtn');
            const dropdown = document.getElementById('tarifaDropdown');
            if (!btn.contains(e.target) && !dropdown.contains(e.target)) {
                dropdown.classList.add('hidden');
            }
        });
    </script>
</body>

</html>