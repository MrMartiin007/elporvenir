<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    {{-- SEO Meta Tags - Dinámicos para cada producto --}}
    <x-seo-meta
        title="{{ $producto->detalle_producto }} - {{ $producto->marca->nombre_marca ?? 'El Porvenir' }} | El Porvenir Puerto Barrios"
        description="Compra {{ $producto->detalle_producto }} de {{ $producto->marca->nombre_marca ?? 'las mejores marcas' }} en El Porvenir, Puerto Barrios, Guatemala. {{ $producto->ultimaEntrada ? 'Precio: Q. ' . number_format((float) $producto->precio_actual, 2) : '' }} ¡Envío a toda Guatemala!"
        keywords="{{ $producto->detalle_producto }}, {{ $producto->marca->nombre_marca ?? '' }}, cosméticos, belleza, Puerto Barrios, Guatemala"
        :image="$producto->foto_producto ? asset('storage/' . $producto->foto_producto) : asset('logo.jpg')"
        url="{{ route('producto.show', ['hash' => $producto->hash_id, 'slug' => $producto->slug]) }}" type="product" />

    {{-- Bootstrap 5 CDN --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- Font Awesome --}}
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    {{-- Google Fonts --}}
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Lato:wght@300;400;700&display=swap"
        rel="stylesheet">

    {{-- Schema.org: Product (oferta, envío, GTIN) y migas de pan. Se arma en PHP para escapar bien comillas y acentos. --}}
    @php
        $ldFlags = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP;
        $nombreMarca = $producto->marca->nombre_marca ?? null;
        $envioProducto = \Illuminate\Support\Facades\Cache::remember(
            'tarifa_envio_activa',
            600,
            fn () => (float) (\App\Models\TarifaEnvio::where('activo', true)->latest()->value('costo') ?? 35.00)
        );

        $ldProducto = [
            '@context' => 'https://schema.org/',
            '@type' => 'Product',
            'name' => $producto->detalle_producto,
            'image' => [$producto->imagen_url ?? asset('logo.jpg')],
            'description' => $producto->descripcion ? \Illuminate\Support\Str::limit($producto->descripcion, 500) : $producto->detalle_producto
                . ($nombreMarca ? ' de ' . $nombreMarca : '')
                . '. Disponible en El Porvenir Beauty Center, Puerto Barrios, con envío a toda Guatemala.',
            'sku' => $producto->codigo_producto,
            'brand' => ['@type' => 'Brand', 'name' => $nombreMarca ?? 'El Porvenir Beauty Center'],
            'url' => $producto->url,
        ];
        if ($producto->gtin) {
            $ldProducto['gtin'] = $producto->gtin;
        }
        if ($producto->precio_actual) {
            $ldProducto['offers'] = [
                '@type' => 'Offer',
                'url' => $producto->url,
                'priceCurrency' => 'GTQ',
                'price' => $producto->precio_actual,
                'priceValidUntil' => now()->addDays(30)->toDateString(),
                'itemCondition' => 'https://schema.org/NewCondition',
                'availability' => 'https://schema.org/' . ($producto->en_stock ? 'InStock' : 'OutOfStock'),
                'seller' => ['@type' => 'Organization', 'name' => 'El Porvenir Beauty Center'],
                'shippingDetails' => [
                    '@type' => 'OfferShippingDetails',
                    'shippingRate' => ['@type' => 'MonetaryAmount', 'value' => number_format($envioProducto, 2, '.', ''), 'currency' => 'GTQ'],
                    'shippingDestination' => ['@type' => 'DefinedRegion', 'addressCountry' => 'GT'],
                ],
            ];
        }

        $ldMigasProducto = [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => array_values(array_filter([
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Inicio', 'item' => route('home')],
                $producto->marca ? ['@type' => 'ListItem', 'position' => 2, 'name' => $nombreMarca, 'item' => $producto->marca->url()] : null,
                ['@type' => 'ListItem', 'position' => $producto->marca ? 3 : 2, 'name' => $producto->detalle_producto],
            ])),
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($ldProducto, $ldFlags) !!}</script>
    <script type="application/ld+json">{!! json_encode($ldMigasProducto, $ldFlags) !!}</script>

    @vite(['resources/css/shop-product.css', 'resources/css/shop-filas.css', 'resources/css/shop-buscador.css', 'resources/css/shop-tema.css'])
    @include('partials.temporada')
</head>

<body>
    @include('partials.aviso-superior')

    <!-- WhatsApp Button -->
    <a href="https://wa.me/50238995635" class="whatsapp-float" target="_blank" title="Contáctanos por WhatsApp">
        <i class="fab fa-whatsapp"></i>
    </a>

    <!-- Navbar -->
    @include('partials.cabecera')


    <!-- Content -->
    <div class="container mt-4 mb-5">

        <!-- Product Detail -->
        <div class="product-layout">
            {{-- Image --}}
            <div class="product-img-section">
                @if($producto->descuento)<span class="badge-descuento">-{{ $producto->descuento }}%</span>@endif
                @if($producto->foto_producto)
                    @php
                        $fotos = $producto->rutasDeFotos();
                        $altFoto = $producto->detalle_producto . ' - ' . ($producto->marca->nombre_marca ?? '') . ' - El Porvenir Beauty Center';
                    @endphp
                    <div class="galeria-producto">
                        <div class="galeria-principal">
                            @foreach($fotos as $i => $ruta)
                                <div class="galeria-vista {{ $i ? 'd-none' : '' }}">
                                    <x-product-img :path="$ruta" :alt="$altFoto" sizes="(max-width: 768px) 90vw, 500px"
                                        :loading="$i ? 'lazy' : 'eager'" />
                                </div>
                            @endforeach
                        </div>
                        @if(count($fotos) > 1)
                            <div class="galeria-miniaturas">
                                @foreach($fotos as $i => $ruta)
                                    <button type="button" class="{{ $i ? '' : 'activa' }}" data-foto="{{ $i }}" aria-label="Ver foto {{ $i + 1 }}">
                                        <img src="{{ \App\Services\ImageVariants::url($ruta, 400) }}" alt="" loading="lazy">
                                    </button>
                                @endforeach
                            </div>
                        @endif
                    </div>
                    <style>
                        .galeria-producto { width: 100%; display: flex; flex-direction: column; align-items: center; gap: .75rem; }
                        .galeria-principal, .galeria-vista { width: 100%; display: flex; justify-content: center; }
                        .galeria-vista.d-none { display: none !important; }
                        .galeria-miniaturas { display: flex; flex-wrap: wrap; justify-content: center; gap: .5rem; padding-bottom: .5rem; }
                        .galeria-miniaturas button { width: 68px; height: 68px; padding: 3px; background: #fff; border: 2px solid #ecdfe5; border-radius: 10px; }
                        .galeria-miniaturas button.activa { border-color: var(--bs-primary-dark); }
                        .galeria-miniaturas button img { width: 100% !important; height: 100% !important; max-height: none !important; object-fit: contain; padding: 0 !important; }
                    </style>
                    <script>
                        document.querySelectorAll('.galeria-miniaturas button').forEach(function (boton) {
                            boton.addEventListener('click', function () {
                                var n = Number(boton.dataset.foto);
                                document.querySelectorAll('.galeria-vista').forEach(function (v, i) { v.classList.toggle('d-none', i !== n); });
                                document.querySelectorAll('.galeria-miniaturas button').forEach(function (b, i) { b.classList.toggle('activa', i === n); });
                            });
                        });
                    </script>
                @else
                    <div class="text-muted text-center">
                        <i class="fas fa-image fa-5x mb-3"></i>
                        <p>Imagen no disponible</p>
                    </div>
                @endif
            </div>

            {{-- Info --}}
            <div class="product-info-content">
                @if($producto->oferta)
                    <span class="badge bg-danger text-white mb-2 py-1 px-3 mt-1"
                        style="font-size: 0.85rem; box-shadow: 0 4px 6px rgba(0,0,0,0.1); border-radius: 50px;">{{ $producto->descuento ? '-' . $producto->descuento . '% DE DESCUENTO' : '🌟 OFERTA DESTACADA' }}</span>
                @endif

                <h1 class="product-title">{{ $producto->detalle_producto }}</h1>

                {{-- Marca: logo arriba y nombre debajo, justo antes del precio --}}
                @if($producto->marca)
                    <a href="{{ $producto->marca->url() }}"
                        class="product-brand text-decoration-none d-flex flex-column align-items-center text-center gap-2" style="width: fit-content; min-width: 84px;">
                        <x-marca-logo :marca="$producto->marca" :tam="84" />
                        <span>{{ $producto->marca->nombre_marca }}</span>
                    </a>
                @endif

                @if($producto->ultimaEntrada && $producto->ultimaEntrada->precio_venta)
                    <div class="product-price">
                        @if($producto->descuento)<del class="precio-antes">Q. {{ number_format((float) $producto->precio_normal, 2) }}</del>@endif
                        Q. {{ number_format((float) $producto->precio_actual, 2) }}
                    </div>
                @else
                    <div class="product-price text-muted" style="font-size: 1.2rem;">
                        Precio no disponible
                    </div>
                @endif

                {{-- Stock Status --}}
                @php $stockActual = (int)$producto->stock; @endphp
                @if($stockActual > 5)
                    <div class="stock-badge in-stock">
                        <i class="fas fa-check-circle me-2"></i> Disponible
                    </div>
                @elseif($stockActual > 0)
                    <div class="stock-badge low-stock">
                        <i class="fas fa-exclamation-circle me-2"></i> ¡Pocas unidades!
                    </div>
                @else
                    <div class="stock-badge out-of-stock"
                        style="background:#fdecea; color:#c0392b; border:1px solid #f5c6cb;">
                        <i class="fas fa-times-circle me-2"></i> No disponible
                    </div>
                @endif

                <div class="divider"></div>

                {{-- Cantidad (PC y celular): se copia a los dos formularios de "Añadir al carrito" --}}
                @if($stockActual > 0 && $producto->ultimaEntrada && $producto->ultimaEntrada->precio_venta)
                    <div class="compra-cantidad">
                        {{-- El número solo se muestra cuando quedan 6 o menos; con más, basta la etiqueta "Disponible" --}}
                        @if($stockActual <= 6)
                            <p class="compra-disponibles">{{ $stockActual }} {{ $stockActual === 1 ? 'disponible' : 'disponibles' }}</p>
                        @endif
                        <div class="compra-fila">
                            <label for="cantidad-compra">Cantidad</label>
                            <button type="button" class="compra-paso" data-paso="-1" aria-label="Quitar uno">&minus;</button>
                            <input type="number" id="cantidad-compra" value="1" min="1" max="{{ $stockActual }}" inputmode="numeric">
                            <button type="button" class="compra-paso" data-paso="1" aria-label="Agregar uno">+</button>
                        </div>
                    </div>
                @endif

                <style>
                    /* Logo de la marca en cuadrito junto a su nombre */
                    .product-brand .marca-logo, .product-brand .marca-logo img { border-radius: 10px; }
                    /* El espaciado entre letras añade un hueco al final que descentra el nombre */
                    .product-brand > span:last-child { padding-left: .12em; margin: 0; }
                    .product-brand .marca-logo { flex: 0 0 auto; border: 1px solid #ecdfe5; }
                    .compra-disponibles { color: #8a8a8a; font-size: .9rem; margin-bottom: 1rem; }
                    .compra-fila { display: flex; align-items: center; gap: .5rem; margin-bottom: 1rem; }
                    .compra-fila label { margin-right: .25rem; }
                    .compra-paso, .compra-fila input { width: 48px; height: 46px; border: 0; border-radius: 4px; text-align: center; }
                    .compra-paso { background: color-mix(in srgb, var(--bs-primary-dark) 78%, #000); color: #fff; font-size: 1.5rem; line-height: 1; }
                    .compra-paso:disabled { opacity: .35; }
                    .compra-fila input { background: #f3f3f3; font-weight: 600; -moz-appearance: textfield; }
                    .compra-fila input::-webkit-outer-spin-button, .compra-fila input::-webkit-inner-spin-button { -webkit-appearance: none; margin: 0; }
                    .desktop-actions .btn-whatsapp-product { max-width: 290px; border-radius: 4px !important; }
                    .desktop-actions form .btn.btn-add-cart {
                        max-width: 290px; border-radius: 4px !important; text-transform: uppercase;
                        letter-spacing: .18em; font-size: .8rem !important; padding: .95rem 1rem !important;
                    }
                </style>

                {{-- Actions (desktop only) --}}
                <div class="d-flex flex-column gap-3 desktop-actions">
                    @if($producto->ultimaEntrada && $producto->ultimaEntrada->precio_venta)
                        @if($stockActual === 0)
                            {{-- Sin stock: botón deshabilitado --}}
                            <button type="button" class="btn btn-add-cart w-100" disabled
                                style="opacity:0.6; cursor:not-allowed; background:#6c757d; color:white; border:none;">
                                <i class="fas fa-ban me-2"></i> No disponible
                            </button>
                        @else
                            <form action="{{ route('cart.agregar') }}" method="POST">
                                @csrf
                                <input type="hidden" name="producto_id" value="{{ $producto->id }}">
                                <input type="hidden" name="cantidad" value="1">
                                <button type="submit" class="btn btn-add-cart w-100 {{ $enCarrito ? 'added' : '' }}">
                                    @if($enCarrito)
                                        <i class="fas fa-check me-2"></i> Añadido al carrito
                                    @else
                                        <i class="fas fa-cart-plus me-2"></i> Añadir al carrito
                                    @endif
                                </button>
                            </form>
                        @endif
                    @endif

                    <a href="https://wa.me/50238995635?text={{ urlencode('Hola, me interesa el producto: ' . $producto->detalle_producto . ' (Código: ' . $producto->codigo_producto . '). ¿Está disponible?') }}"
                        target="_blank" class="btn btn-whatsapp-product w-100">
                        <i class="fab fa-whatsapp me-2"></i> Consultar por WhatsApp
                    </a>
                </div>

            </div>
        </div>
        @if($producto->descripcion)
            <div class="bg-white rounded-3 shadow-sm p-3 p-md-4 mt-4">
                <h2 class="h5 fw-bold mb-3">Descripción</h2>
                <div style="white-space: pre-line; line-height: 1.7; color: #444; overflow-wrap: anywhere;">{{ $producto->descripcion }}</div>
            </div>
        @endif

        <!-- Productos recomendados: carrusel que avanza solo -->
        @if($relacionados->count() > 0)
            <div class="related-section">
                <h2 class="related-title">Productos recomendados</h2>
                <div class="fila-productos" data-fila>
                    <div class="fila-pista fila-pista--recom" data-pista>
                        @foreach($relacionados as $p)
                            @include('partials.product-card-mini', ['p' => $p])
                        @endforeach
                    </div>
                    @if($relacionados->count() > 2)
                        <button type="button" class="fila-flecha fila-flecha--prev" data-dir="-1" aria-label="Anteriores"><i class="fas fa-chevron-left" aria-hidden="true"></i></button>
                        <button type="button" class="fila-flecha fila-flecha--next" data-dir="1" aria-label="Siguientes"><i class="fas fa-chevron-right" aria-hidden="true"></i></button>
                    @endif
                </div>
            </div>
        @endif
    </div>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5>El Porvenir Beauty Center</h5>
                    <p>Tu destino número uno para productos de belleza y cuidado personal. Calidad y servicio
                        garantizados.</p>
                </div>
                <div class="col-md-4 mb-4 text-center">
                    <h5>Enlaces Rápidos</h5>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('home') }}" class="text-decoration-none text-muted">Inicio</a></li>
                        <li><a href="{{ route('contact') }}" class="text-decoration-none text-muted">Contacto</a>
                        </li>
                    </ul>
                </div>
                <div class="col-md-4 mb-4 text-md-end">
                    <h5>Síguenos</h5>
                    @include('partials.redes-sociales')
                    <p class="mt-3 small">&copy; {{ date('Y') }} Todos los derechos reservados.</p>
                </div>
            </div>
        </div>
        @include('partials.enlaces-legales')
    </footer>

    {{-- Mobile Sticky Action Bar --}}
    <div class="mobile-action-bar">
        @if($producto->ultimaEntrada && $producto->ultimaEntrada->precio_venta)
            <span class="mobile-price">@if($producto->descuento)<del class="precio-antes d-block">Q. {{ number_format((float) $producto->precio_normal, 2) }}</del>@endif Q. {{ number_format((float) $producto->precio_actual, 2) }}</span>
            @if($stockActual === 0)
                {{-- Sin stock: botón deshabilitado --}}
                <button type="button" class="btn-add-cart-mobile w-100" disabled
                    style="flex:1; opacity:0.6; cursor:not-allowed; background:#6c757d; color:white; border:none; border-radius:50px; padding:0.7rem 1rem; font-weight:600; font-size:0.85rem;">
                    <i class="fas fa-ban me-1"></i> No disponible
                </button>
            @else
                <form action="{{ route('cart.agregar') }}" method="POST" style="flex: 1;">
                    @csrf
                    <input type="hidden" name="producto_id" value="{{ $producto->id }}">
                    <input type="hidden" name="cantidad" value="1">
                    <button type="submit" class="btn-add-cart-mobile w-100 {{ $enCarrito ? 'added' : '' }}">
                        @if($enCarrito)
                            <i class="fas fa-check me-1"></i> Añadido al carrito
                        @else
                            <i class="fas fa-cart-plus me-1"></i> Añadir al carrito
                        @endif
                    </button>
                </form>
            @endif
        @endif
        <a href="https://wa.me/50238995635?text={{ urlencode('Hola, me interesa el producto: ' . $producto->detalle_producto . ' (Código: ' . $producto->codigo_producto . '). ¿Está disponible?') }}"
            target="_blank" class="btn-wa-mobile">
            <i class="fab fa-whatsapp"></i>
        </a>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @include('partials.cart-ajax')
    @include('partials.filas-productos-js')
    <script>
        (function () {
            var campo = document.getElementById('cantidad-compra');
            if (!campo) return;
            var botones = document.querySelectorAll('.compra-paso');
            var max = parseInt(campo.max, 10);

            function fijar(valor) {
                var n = Math.min(max, Math.max(1, parseInt(valor, 10) || 1));
                campo.value = n;
                // Solo los formularios de este producto (no los de los recomendados)
                document.querySelectorAll('.desktop-actions input[name="cantidad"], .mobile-action-bar input[name="cantidad"]')
                    .forEach(function (oculto) { oculto.value = n; });
                botones[0].disabled = n <= 1;
                botones[1].disabled = n >= max;
            }

            botones.forEach(function (b) {
                b.addEventListener('click', function () { fijar(parseInt(campo.value, 10) + parseInt(b.dataset.paso, 10)); });
            });
            campo.addEventListener('change', function () { fijar(campo.value); });
            fijar(campo.value);
        })();
    </script>
</body>

</html>