<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Nuevo pedido de red social') }}
        </h2>
    </x-slot>

    @php
        $canales = collect(\App\Models\Pedido::CANALES)->except('web');
        $canalActual = old('canal', $canal);
    @endphp

    <style>
        .np-card { background: #fff; border-radius: 14px; box-shadow: 0 1px 3px rgba(136, 14, 79, .08); padding: 1rem 1.1rem; margin-bottom: 1rem; }
        .np-titulo { font-size: .72rem; letter-spacing: .06em; text-transform: uppercase; color: #8a7b83; font-weight: 700; margin-bottom: .6rem; }

        /* Canal */
        .np-canales { display: grid; grid-template-columns: repeat(4, 1fr); gap: .5rem; }
        .np-canal input { position: absolute; opacity: 0; pointer-events: none; }
        .np-canal label {
            display: flex; flex-direction: column; align-items: center; gap: .3rem; padding: .65rem .25rem; border-radius: 12px;
            border: 2px solid #ecdfe5; cursor: pointer; font-weight: 600; font-size: .82rem; color: #5c3d42; background: #fff; transition: all .15s;
        }
        .np-canal label i { font-size: 1.35rem; color: var(--c); }
        .np-canal input:checked + label { border-color: var(--c); background: color-mix(in srgb, var(--c) 10%, #fff); box-shadow: 0 0 0 3px color-mix(in srgb, var(--c) 18%, transparent); }
        .np-canal input:focus-visible + label { outline: 2px solid var(--c); outline-offset: 2px; }

        /* Buscador */
        .np-buscar { position: relative; }
        .np-buscar > i { position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); color: #b08aa0; pointer-events: none; }
        .np-buscar input { padding-left: 2.6rem; height: 50px; border-radius: 12px; border: 2px solid #f0c6da; font-size: 1rem; }
        .np-buscar input:focus { border-color: #d63384; box-shadow: 0 0 0 .2rem rgba(214, 51, 132, .15); }
        .np-ayuda { font-size: .78rem; color: #8a7b83; margin-top: .4rem; }

        .np-resultados { margin-top: .75rem; max-height: 440px; overflow-y: auto; border: 1px solid #f3e3ea; border-radius: 12px; }
        .np-resultados:empty { display: none; }
        .np-res { display: flex; align-items: center; gap: .75rem; padding: .6rem .75rem; border-bottom: 1px solid #fbeff4; }
        .np-res:last-child { border-bottom: 0; }
        .np-res:hover { background: #fff7fa; }
        .np-foto { flex: 0 0 48px; width: 48px; height: 48px; border-radius: 10px; background: #fce4ec; overflow: hidden; display: flex; align-items: center; justify-content: center; color: #e8a5c3; }
        .np-foto img { width: 100%; height: 100%; object-fit: cover; }
        .np-info { flex: 1; min-width: 0; line-height: 1.25; }
        .np-nombre { font-weight: 600; font-size: .92rem; color: #2b2023; overflow: hidden; text-overflow: ellipsis; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; }
        .np-sub { font-size: .76rem; color: #8a7b83; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .np-der { text-align: right; flex: 0 0 auto; }
        .np-precio { font-weight: 700; color: #111; font-size: .95rem; white-space: nowrap; }
        .np-stock { display: inline-block; font-size: .68rem; font-weight: 700; padding: 1px 8px; border-radius: 999px; color: #fff; background: #198754; }
        .np-stock.bajo { background: #e0a100; } .np-stock.cero { background: #dc3545; }
        .np-add { flex: 0 0 auto; }
        .np-vacio { padding: 1rem; color: #6c757d; font-size: .9rem; text-align: center; }

        /* Pedido */
        .np-linea { display: grid; grid-template-columns: 48px 1fr; gap: .45rem .7rem; padding: .75rem 0; border-bottom: 1px dashed #f1e6ec; }
        .np-ctrl { grid-column: 1 / -1; display: flex; align-items: center; justify-content: space-between; gap: .5rem; }
        .np-linea:last-child { border-bottom: 0; }
        .np-cant { display: inline-flex; align-items: center; border: 1px solid #e9dde3; border-radius: 10px; overflow: hidden; background: #fff; }
        .np-cant button { width: 32px; height: 34px; border: 0; background: #fbf3f7; color: #880e4f; font-weight: 700; line-height: 1; }
        .np-cant button:hover { background: #fce4ec; }
        .np-cant input { width: 44px; height: 34px; border: 0; text-align: center; font-weight: 600; -moz-appearance: textfield; padding: 0; font-size: 16px; }
        .np-cant input::-webkit-outer-spin-button, .np-cant input::-webkit-inner-spin-button { -webkit-appearance: none; margin: 0; }
        .np-quitar { border: 0; background: transparent; color: #c0392b; width: 32px; height: 32px; border-radius: 8px; flex: 0 0 auto; }
        .np-quitar:hover { background: #fde2e4; }
        .np-vacio-pedido { text-align: center; color: #8a7b83; padding: 1.6rem .5rem; }
        .np-vacio-pedido i { font-size: 1.8rem; color: #e8a5c3; display: block; margin-bottom: .4rem; }

        .np-totales .fila { display: flex; justify-content: space-between; align-items: center; padding: .3rem 0; font-size: .95rem; }
        .np-totales .total { border-top: 2px solid #f1e6ec; margin-top: .4rem; padding-top: .6rem; font-size: 1.2rem; font-weight: 700; }
        .np-envio { width: 110px; text-align: right; border-radius: 8px; }
        .np-confirmar { width: 100%; min-height: 50px; border: 0; border-radius: 12px; color: #fff; font-weight: 700; font-size: 1rem; background: #d63384; }
        .np-confirmar:hover:not(:disabled) { background: #b82a70; }
        .np-confirmar:disabled { background: #d9c5ce; cursor: not-allowed; }
        .np-pie { position: sticky; bottom: 0; background: #fff; padding-top: .6rem; }
        .np-error { background: #fdecef; border: 1px solid #f5c2c7; color: #842029; border-radius: 12px; padding: .75rem 1rem; margin-bottom: 1rem; font-size: .9rem; }


        /* Forma de pago */
        .np-pagos { display: grid; grid-template-columns: 1fr 1fr; gap: .5rem; }
        .np-pago input { position: absolute; opacity: 0; pointer-events: none; }
        .np-pago label { display: flex; flex-direction: column; align-items: center; gap: .15rem; text-align: center; padding: .65rem .4rem; border: 2px solid #ecdfe5; border-radius: 12px; cursor: pointer; background: #fff; transition: all .15s; text-transform: none; letter-spacing: 0; }
        .np-pago label i { font-size: 1.25rem; color: #b08aa0; }
        .np-pago label b { font-size: .9rem; color: #2b2023; font-weight: 700; }
        .np-pago label small { font-size: .72rem; color: #8a7b83; font-weight: 400; }
        .np-pago input:checked + label { border-color: #d63384; background: #fff3f8; box-shadow: 0 0 0 3px rgba(214, 51, 132, .15); }
        .np-pago input:checked + label i { color: #d63384; }
        .np-pago input:focus-visible + label { outline: 2px solid #d63384; outline-offset: 2px; }

        /* ---- Campos con el estilo del sistema ---- */
        #modalCliente .modal-content { border: 0; box-shadow: 0 20px 60px -15px rgba(136, 14, 79, .35); }
        #modalCliente .modal-header { border-bottom: 1px solid #f6e7ee; padding: 1rem 1.25rem; }
        #modalCliente .modal-footer { border-top: 1px solid #f6e7ee; gap: .5rem; }
        #modalCliente .modal-body { padding: 1.1rem 1.25rem; }
        #modalCliente .form-label { font-size: .72rem; font-weight: 700; letter-spacing: .05em; text-transform: uppercase; color: #8a7b83; margin-bottom: .3rem; }
        #modalCliente .form-control, #modalCliente .form-select, .np-envio {
            border: 1px solid #e9dde3; border-radius: 10px; font-size: .95rem; padding: .55rem .8rem; background-color: #fff; color: #2b2023;
        }
        #modalCliente textarea.form-control { resize: vertical; min-height: 64px; }
        #modalCliente .form-control::placeholder { color: #b9aab2; }
        #modalCliente .form-control:focus, #modalCliente .form-select:focus, .np-envio:focus {
            border-color: #d63384; box-shadow: 0 0 0 .2rem rgba(214, 51, 132, .15); outline: 0;
        }
        #modalCliente .btn-outline-secondary { border-color: #e9dde3; color: #6b5a62; border-radius: 10px; }
        #modalCliente .btn-outline-secondary:hover { background: #fbf3f7; color: #880e4f; border-color: #f0c6da; }
        #modalCliente #btnGuardar { border-radius: 10px; font-weight: 600; padding: .55rem 1.1rem; }
        #modalCliente #btnGuardar:hover { background: #b82a70 !important; }
        #modalCliente .alert { border-radius: 10px; background: #fff7fa; border-color: #f6e0ea !important; color: #5c3d42; }

        /* Select2 (departamento / municipio) */
        #modalCliente .select2-container { width: 100% !important; display: block; }
        #modalCliente .select2-container--default .select2-selection--single { height: 42px; border: 1px solid #e9dde3; border-radius: 10px; display: flex; align-items: center; background: #fff; }
        #modalCliente .select2-container--default .select2-selection--single .select2-selection__rendered { line-height: 40px; padding-left: .8rem; padding-right: 2rem; font-size: .95rem; color: #2b2023; }
        #modalCliente .select2-container--default .select2-selection--single .select2-selection__placeholder { color: #b9aab2; }
        #modalCliente .select2-container--default .select2-selection--single .select2-selection__arrow { height: 40px; right: .4rem; }
        #modalCliente .select2-container--default.select2-container--focus .select2-selection--single,
        #modalCliente .select2-container--default.select2-container--open .select2-selection--single { border-color: #d63384; box-shadow: 0 0 0 .2rem rgba(214, 51, 132, .15); }
        #modalCliente .select2-container--default.select2-container--disabled .select2-selection--single { background: #faf5f8; cursor: not-allowed; }
        .select2-dropdown { border-color: #e9dde3 !important; border-radius: 10px !important; overflow: hidden; box-shadow: 0 10px 30px rgba(136, 14, 79, .15); z-index: 2000; }
        .select2-container--default .select2-search--dropdown .select2-search__field { border-radius: 8px; border-color: #e9dde3; padding: .45rem .6rem; font-size: 16px; }
        .select2-container--default .select2-results__option { padding: .5rem .8rem; font-size: .92rem; }
        .select2-container--default .select2-results__option--highlighted[aria-selected], .select2-container--default .select2-results__option--highlighted.select2-results__option--selectable { background: #d63384; color: #fff; }
        @media (max-width: 575.98px) {
            .np-canales { grid-template-columns: repeat(2, 1fr); }
            .np-resultados { max-height: 360px; }
            .np-res { flex-wrap: wrap; }
        }
    </style>

    <div class="py-1">
        <div class="container-fluid">

            @if (session('error'))
                <div class="np-error"><i class="fas fa-exclamation-circle me-1"></i> {{ session('error') }}</div>
            @endif
            @if ($errors->any())
                <div class="np-error">
                    <i class="fas fa-exclamation-circle me-1"></i> Revisa lo siguiente:
                    <ul class="mb-0 mt-1 ps-4">
                        @foreach ($errors->all() as $mensaje)
                            <li>{{ $mensaje }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form id="formPedido" method="POST" action="{{ route('pedidos.store') }}" autocomplete="off">
                @csrf
                <input type="hidden" name="envio" id="envioHidden" value="{{ old('envio', $envio) }}">
                <div id="itemsHidden"></div>

                <div class="row g-3">
                    {{-- Izquierda: canal y búsqueda de productos --}}
                    <div class="col-lg-7">
                        <div class="np-card">
                            <div class="np-titulo">1 · ¿Por dónde llegó el pedido?</div>
                            <div class="np-canales">
                                @foreach ($canales as $clave => $c)
                                    <div class="np-canal" style="--c: {{ $c['color'] }};">
                                        <input type="radio" name="canal" id="canal-{{ $clave }}" value="{{ $clave }}" @checked($canalActual === $clave)>
                                        <label for="canal-{{ $clave }}"><i class="{{ $c['icono'] }}"></i>{{ $c['nombre'] }}</label>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="np-card">
                            <div class="np-titulo">2 · Agrega los productos</div>
                            <div class="np-buscar">
                                <i class="fas fa-search"></i>
                                <input type="search" id="buscar" class="form-control" enterkeyhint="search" autofocus
                                    placeholder="Código, nombre o marca…" aria-label="Buscar producto" autocomplete="off">
                            </div>
                            <div class="np-ayuda"><i class="fas fa-barcode me-1"></i>Escribe o escanea el código y presiona Enter. Puedes poner varias palabras en cualquier orden, por ejemplo "head shampoo".</div>
                            <div id="resultados" class="np-resultados" role="listbox"></div>
                        </div>
                    </div>

                    {{-- Derecha: el pedido --}}
                    <div class="col-lg-5">
                        <div class="np-card" id="tarjetaPedido">
                            <div class="np-titulo d-flex justify-content-between align-items-center">
                                <span>3 · Pedido</span>
                                <span id="contadorItems" class="text-muted text-lowercase fw-normal"></span>
                            </div>

                            <div id="lineas"></div>

                            <div class="np-totales mt-2">
                                <div class="fila"><span class="text-muted">Subtotal</span><strong id="subtotalTxt">Q. 0.00</strong></div>
                                <div class="fila">
                                    <span class="text-muted">Envío <small>(puedes cambiarlo)</small></span>
                                    <span class="d-inline-flex align-items-center gap-1">Q.
                                        <input type="number" id="envioInput" class="form-control form-control-sm np-envio" min="0" step="0.01" value="{{ old('envio', $envio) }}">
                                    </span>
                                </div>
                                <div class="fila total"><span>Total</span><span id="totalTxt">Q. 0.00</span></div>
                            </div>

                            <div class="np-pie">
                                <button type="button" id="btnConfirmar" class="np-confirmar" disabled>
                                    <i class="fas fa-check-circle me-1"></i> Confirmar pedido
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Datos del cliente --}}
                <div class="modal fade" id="modalCliente" tabindex="-1" aria-labelledby="modalClienteTitulo" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                        <div class="modal-content" style="border-radius: 16px;">
                            <div class="modal-header">
                                <h5 class="modal-title" id="modalClienteTitulo"><i class="fas fa-user-check me-2" style="color:#d63384"></i>Datos del cliente</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                            </div>
                            <div class="modal-body">
                                <div class="alert alert-light border small py-2" id="resumenModal"></div>

                                <div class="mb-3">
                                    <span class="form-label d-block">Forma de pago *</span>
                                    @php $formaPago = old('forma_pago', 'contra_entrega'); @endphp
                                    <div class="np-pagos">
                                        <div class="np-pago">
                                            <input type="radio" name="forma_pago" id="pago-contra" value="contra_entrega" @checked($formaPago === 'contra_entrega') required>
                                            <label for="pago-contra"><i class="fas fa-truck"></i><b>Contra entrega</b><small>Se cobra al entregar</small></label>
                                        </div>
                                        <div class="np-pago">
                                            <input type="radio" name="forma_pago" id="pago-pagado" value="pagado" @checked($formaPago === 'pagado')>
                                            <label for="pago-pagado"><i class="fas fa-circle-check"></i><b>Ya pagó</b><small>Pagó por adelantado</small></label>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="nombre" class="form-label">Nombre completo *</label>
                                    <input type="text" id="nombre" name="nombre" class="form-control" maxlength="255" value="{{ old('nombre') }}" required>
                                </div>
                                <div class="mb-3">
                                    <label for="telefono" class="form-label">Teléfono *</label>
                                    <input type="tel" id="telefono" name="telefono" class="form-control" maxlength="20" inputmode="tel" value="{{ old('telefono') }}" required>
                                </div>
                                <div class="row g-3 mb-3">
                                    <div class="col-sm-6">
                                        <label for="departamento_id" class="form-label">Departamento *</label>
                                        <select id="departamento_id" name="departamento_id" class="form-select" required>
                                            <option value="">Selecciona…</option>
                                            @foreach ($departamentos as $d)
                                                <option value="{{ $d->id }}" @selected((string) old('departamento_id') === (string) $d->id)>{{ $d->nombre }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-sm-6">
                                        <label for="municipio_id" class="form-label">Municipio *</label>
                                        <select id="municipio_id" name="municipio_id" class="form-select" required disabled>
                                            <option value="">Primero el departamento</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="direccion" class="form-label">Dirección de entrega *</label>
                                    <textarea id="direccion" name="direccion" class="form-control" rows="2" maxlength="500" required>{{ old('direccion') }}</textarea>
                                </div>
                                <div class="mb-1">
                                    <label for="notas" class="form-label">Notas <span class="text-muted">(opcional)</span></label>
                                    <textarea id="notas" name="notas" class="form-control" rows="2" maxlength="1000" placeholder="Referencias, horario, usuario de la red social…">{{ old('notas') }}</textarea>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Volver al pedido</button>
                                <button type="submit" class="btn text-white" id="btnGuardar" style="background:#d63384;">
                                    <i class="fas fa-save"></i> Guardar pedido
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        (function () {
            var URL_BUSCAR = @json(route('pedidos.productos.buscar'));
            var URL_MUNICIPIOS = @json(route('cart.checkout.municipios', ['departamento_id' => '__ID__']));
            var CARRITO_PREVIO = @json($itemsPrevios);
            var MUNICIPIO_PREVIO = @json((string) old('municipio_id'));

            var carrito = {};            // id -> producto + cantidad
            var ultimaBusqueda = [];
            var temporizador = null, pedidoHttp = null;

            var $ = function (id) { return document.getElementById(id); };
            var dinero = function (n) { return 'Q. ' + Number(n).toLocaleString('es-GT', { minimumFractionDigits: 2, maximumFractionDigits: 2 }); };
            function el(tag, clase, texto) { var e = document.createElement(tag); if (clase) e.className = clase; if (texto != null) e.textContent = texto; return e; }
            function icono(clase) { var i = document.createElement('i'); i.className = clase; return i; }

            /* ---------- búsqueda ---------- */
            function buscar(inmediata) {
                var term = $('buscar').value.trim();
                if (term.length < 2) { ultimaBusqueda = []; $('resultados').textContent = ''; return Promise.resolve([]); }
                if (pedidoHttp) pedidoHttp.abort();
                pedidoHttp = new AbortController();
                return fetch(URL_BUSCAR + '?term=' + encodeURIComponent(term), { headers: { 'Accept': 'application/json' }, signal: pedidoHttp.signal, credentials: 'same-origin' })
                    .then(function (r) { return r.ok ? r.json() : Promise.reject(); })
                    .then(function (lista) { ultimaBusqueda = lista; pintarResultados(lista, term); return lista; })
                    .catch(function () { return []; });
            }

            function pintarResultados(lista, term) {
                var cont = $('resultados'); cont.textContent = '';
                if (!lista.length) { cont.appendChild(el('div', 'np-vacio', 'No hay productos con «' + term + '».')); return; }
                lista.forEach(function (p) {
                    var sinStock = p.stock <= 0, sinPrecio = !(p.precio > 0);
                    var enPedido = carrito[p.id] ? carrito[p.id].cantidad : 0;

                    var fila = el('div', 'np-res');
                    var foto = el('div', 'np-foto');
                    if (p.imagen) { var img = document.createElement('img'); img.src = p.imagen; img.alt = ''; img.loading = 'lazy'; foto.appendChild(img); }
                    else { foto.appendChild(icono('fas fa-image')); }

                    var info = el('div', 'np-info');
                    info.appendChild(el('div', 'np-nombre', p.nombre));
                    info.appendChild(el('div', 'np-sub', (p.marca ? p.marca + ' · ' : '') + p.codigo + (enPedido ? ' · en el pedido: ' + enPedido : '')));

                    var der = el('div', 'np-der');
                    der.appendChild(el('div', 'np-precio', sinPrecio ? 'Sin precio' : dinero(p.precio)));
                    der.appendChild(el('span', 'np-stock ' + (sinStock ? 'cero' : (p.stock <= 5 ? 'bajo' : '')), sinStock ? 'Sin stock' : 'Stock ' + p.stock));

                    var btn = el('button', 'btn btn-sm text-white np-add'); btn.type = 'button';
                    btn.style.background = '#d63384';
                    btn.appendChild(icono('fas fa-plus')); btn.appendChild(document.createTextNode(' Agregar'));
                    btn.disabled = sinStock || sinPrecio;
                    btn.addEventListener('click', function () { agregar(p); pintarResultados(ultimaBusqueda, term); });

                    fila.appendChild(foto); fila.appendChild(info); fila.appendChild(der); fila.appendChild(btn);
                    cont.appendChild(fila);
                });
            }

            $('buscar').addEventListener('input', function () { clearTimeout(temporizador); temporizador = setTimeout(buscar, 250); });
            $('buscar').addEventListener('keydown', function (e) {
                if (e.key !== 'Enter') return;
                e.preventDefault();                       // Enter no envía el formulario: agrega el producto
                clearTimeout(temporizador);
                var term = this.value.trim();
                buscar().then(function (lista) {
                    if (!lista.length) return;
                    var exacto = lista.filter(function (p) { return String(p.codigo).toLowerCase() === term.toLowerCase(); })[0];
                    var elegido = exacto || (lista.length === 1 ? lista[0] : null);
                    if (elegido && elegido.stock > 0 && elegido.precio > 0) {
                        agregar(elegido);
                        $('buscar').value = ''; $('resultados').textContent = ''; ultimaBusqueda = [];
                    }
                });
            });

            /* ---------- carrito ---------- */
            function agregar(p) {
                var actual = carrito[p.id];
                if (actual) { actual.cantidad = Math.min(actual.cantidad + 1, p.stock); actual.stock = p.stock; }
                else { carrito[p.id] = { id: p.id, codigo: p.codigo, nombre: p.nombre, marca: p.marca, stock: p.stock, precio: p.precio, imagen: p.imagen, cantidad: 1 }; }
                pintarPedido();
            }

            function pintarPedido() {
                var cont = $('lineas'); cont.textContent = '';
                var ids = Object.keys(carrito), unidades = 0, subtotal = 0;

                if (!ids.length) {
                    var v = el('div', 'np-vacio-pedido'); v.appendChild(icono('fas fa-shopping-basket'));
                    v.appendChild(el('div', null, 'Aún no hay productos. Búscalos arriba y agrégalos.'));
                    cont.appendChild(v);
                }

                ids.forEach(function (id) {
                    var it = carrito[id];
                    unidades += it.cantidad; subtotal += it.cantidad * it.precio;

                    var fila = el('div', 'np-linea');
                    var foto = el('div', 'np-foto');
                    if (it.imagen) { var img = document.createElement('img'); img.src = it.imagen; img.alt = ''; foto.appendChild(img); } else { foto.appendChild(icono('fas fa-image')); }

                    var info = el('div', 'np-info');
                    info.appendChild(el('div', 'np-nombre', it.nombre));
                    info.appendChild(el('div', 'np-sub', (it.marca ? it.marca + ' · ' : '') + dinero(it.precio) + ' c/u'));

                    var cant = el('div', 'np-cant');
                    var menos = el('button', null, '−'); menos.type = 'button'; menos.setAttribute('aria-label', 'Menos');
                    var campo = el('input'); campo.type = 'number'; campo.min = 1; campo.max = it.stock; campo.value = it.cantidad; campo.setAttribute('aria-label', 'Cantidad');
                    var mas = el('button', null, '+'); mas.type = 'button'; mas.setAttribute('aria-label', 'Más');
                    cant.appendChild(menos); cant.appendChild(campo); cant.appendChild(mas);

                    var sub = el('div', 'np-precio', dinero(it.cantidad * it.precio)); sub.style.marginLeft = 'auto';
                    var quitar = el('button', 'np-quitar'); quitar.type = 'button'; quitar.title = 'Quitar'; quitar.setAttribute('aria-label', 'Quitar ' + it.nombre);
                    quitar.appendChild(icono('fas fa-trash'));

                    function poner(n) {
                        n = parseInt(n, 10); if (!n || n < 1) n = 1;
                        if (n > it.stock) { n = it.stock; avisoStock(it); }
                        it.cantidad = n; pintarPedido(); if (ultimaBusqueda.length) pintarResultados(ultimaBusqueda, $('buscar').value.trim());
                    }
                    menos.addEventListener('click', function () { poner(it.cantidad - 1); });
                    mas.addEventListener('click', function () { poner(it.cantidad + 1); });
                    campo.addEventListener('change', function () { poner(campo.value); });
                    quitar.addEventListener('click', function () { delete carrito[id]; pintarPedido(); if (ultimaBusqueda.length) pintarResultados(ultimaBusqueda, $('buscar').value.trim()); });

                    var ctrl = el('div', 'np-ctrl'); ctrl.appendChild(cant); ctrl.appendChild(sub); ctrl.appendChild(quitar);
                    fila.appendChild(foto); fila.appendChild(info); fila.appendChild(ctrl);
                    cont.appendChild(fila);
                });

                $('contadorItems').textContent = ids.length ? unidades + (unidades === 1 ? ' unidad' : ' unidades') : '';
                recalcular(subtotal);
                $('btnConfirmar').disabled = !ids.length;
            }

            function avisoStock(it) { if (window.Swal) Swal.fire({ toast: true, position: 'top', icon: 'info', title: 'Solo hay ' + it.stock + ' en existencia', showConfirmButton: false, timer: 2200 }); }

            function envioActual() { var v = parseFloat($('envioInput').value); return isNaN(v) || v < 0 ? 0 : v; }
            function recalcular(subtotal) {
                if (subtotal == null) { subtotal = 0; Object.keys(carrito).forEach(function (id) { subtotal += carrito[id].cantidad * carrito[id].precio; }); }
                $('subtotalTxt').textContent = dinero(subtotal);
                $('totalTxt').textContent = dinero(subtotal + envioActual());
                $('envioHidden').value = envioActual().toFixed(2);
            }
            $('envioInput').addEventListener('input', function () { recalcular(); });

            /* ---------- confirmar → datos del cliente ---------- */
            var modal = new bootstrap.Modal($('modalCliente'));
            $('btnConfirmar').addEventListener('click', function () {
                var canal = document.querySelector('input[name="canal"]:checked');
                var nombreCanal = canal ? canal.nextElementSibling.textContent.trim() : '';
                var subtotal = 0, uni = 0;
                Object.keys(carrito).forEach(function (id) { subtotal += carrito[id].cantidad * carrito[id].precio; uni += carrito[id].cantidad; });
                $('resumenModal').textContent = nombreCanal + ' · ' + uni + (uni === 1 ? ' unidad' : ' unidades') + ' · Total ' + dinero(subtotal + envioActual()) + ' (envío incluido)';
                modal.show();
            });

            $('formPedido').addEventListener('submit', function (e) {
                var ids = Object.keys(carrito);
                if (!ids.length) { e.preventDefault(); return; }
                var cont = $('itemsHidden'); cont.textContent = '';
                ids.forEach(function (id, i) {
                    [['producto_id', id], ['cantidad', carrito[id].cantidad]].forEach(function (par) {
                        var h = document.createElement('input'); h.type = 'hidden'; h.name = 'items[' + i + '][' + par[0] + ']'; h.value = par[1]; cont.appendChild(h);
                    });
                });
                $('btnGuardar').disabled = true;           // evita guardar dos veces
                $('btnGuardar').lastChild.textContent = ' Guardando…';
            });

            /* ---------- municipios según departamento ---------- */
            function cargarMunicipios(depId, seleccionado) {
                var sel = $('municipio_id');
                var refrescar = function () { if (window.jQuery) jQuery(sel).trigger('change.select2'); };
                sel.textContent = '';
                if (!depId) { sel.disabled = true; sel.appendChild(new Option('Primero el departamento', '')); refrescar(); return; }
                sel.disabled = true; sel.appendChild(new Option('Cargando…', '')); refrescar();
                fetch(URL_MUNICIPIOS.replace('__ID__', depId), { headers: { 'Accept': 'application/json' }, credentials: 'same-origin' })
                    .then(function (r) { return r.json(); })
                    .then(function (lista) {
                        sel.textContent = '';
                        sel.appendChild(new Option('Selecciona…', ''));
                        lista.forEach(function (m) { sel.appendChild(new Option(m.nombre, m.id, false, String(m.id) === String(seleccionado))); });
                        sel.disabled = false; refrescar();
                    })
                    .catch(function () { sel.textContent = ''; sel.appendChild(new Option('No se pudo cargar', '')); refrescar(); });
            }
            // Listas con buscador (Select2) dentro del modal; Select2 avisa los cambios por jQuery
            var jq = window.jQuery;
            var textos = { noResults: function () { return 'Sin coincidencias'; } };
            jq('#departamento_id').select2({ dropdownParent: jq('#modalCliente'), width: '100%', placeholder: 'Selecciona…', language: textos });
            jq('#municipio_id').select2({ dropdownParent: jq('#modalCliente'), width: '100%', placeholder: 'Selecciona…', language: textos });
            jq('#departamento_id').on('change', function () { cargarMunicipios(this.value, ''); });
            if ($('departamento_id').value) cargarMunicipios($('departamento_id').value, MUNICIPIO_PREVIO);

            /* ---------- arranque ---------- */
            CARRITO_PREVIO.forEach(function (p) { carrito[p.id] = p; });
            pintarPedido();
            @if ($errors->any() && !$errors->has('items') && !session('error'))
                modal.show();     // el guardado falló por datos del cliente: se vuelve a abrir el formulario
            @endif
        })();
    </script>
</x-app-layout>
