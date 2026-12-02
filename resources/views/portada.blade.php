@extends('layouts.shop')

@section('seo')
    <x-seo-meta title="El Porvenir Guatemala | Beauty Center en Puerto Barrios"
        description="El Porvenir, tienda de cosméticos y Beauty Center en Puerto Barrios, Guatemala. Maquillaje, skincare, perfumes y cuidado personal con envíos a toda Guatemala."
        keywords="cosméticos, belleza, cuidado personal, maquillaje, skincare, perfumes, Puerto Barrios, Izabal, Guatemala, productos de belleza, beauty center"
        :image="$banners->first()?->imagen ? asset('storage/' . $banners->first()->imagen) : asset('logo.jpg')"
        :url="route('home')" type="website" />
    @include('partials.seo-negocio')
@endsection

@push('head')
    @vite(['resources/css/shop-portada.css'])
@endpush

@section('content')
    <a href="https://wa.me/50238995635" class="whatsapp-float" target="_blank" rel="noopener" title="Contáctanos por WhatsApp">
        <i class="fab fa-whatsapp"></i>
    </a>


    {{-- ===== 1. Banner principal ===== --}}
    <section class="hero-full" aria-label="Promociones">
        @if($banners->isNotEmpty())
            @php $heroMovil = $banners->every(fn ($b) => filled($b->imagen_movil)); @endphp
            <div id="heroPortada" class="carousel slide carousel-fade hero{{ $heroMovil ? 'hero--movil' : '' }}"
                @if($banners->count() > 1) data-bs-ride="carousel" data-bs-interval="3000" data-bs-pause="false" @endif>
                @if($banners->count() > 1)
                    <div class="carousel-indicators">
                        @foreach($banners as $i => $b)
                            <button type="button" data-bs-target="#heroPortada" data-bs-slide-to="{{ $i }}"
                                class="{{ $i === 0 ? 'active' : '' }}" @if($i === 0) aria-current="true" @endif
                                aria-label="Banner {{ $i + 1 }}"></button>
                        @endforeach
                    </div>
                @endif

                <div class="carousel-inner h-100">
                    @foreach($banners as $i => $b)
                        @php
                            $srcDesktop = \App\Services\ImageVariants::srcset($b->imagen, \App\Services\ImageVariants::BANNER_WIDTHS);
                            $srcMovil = ($heroMovil && $b->imagen_movil) ? \App\Services\ImageVariants::srcset($b->imagen_movil, \App\Services\ImageVariants::BANNER_MOBILE_WIDTHS) : null;
                            $conTexto = filled($b->subtitulo) || filled($b->texto_boton);
                        @endphp
                        <div class="carousel-item {{ $i === 0 ? 'active' : '' }}">
                            @if($b->enlace_url)<a href="{{ $b->enlace_url }}" class="hero-link">@endif
                                <picture>
                                    @if($heroMovil && $srcMovil)
                                        <source media="(max-width: 767px)" type="image/webp" srcset="{{ $srcMovil }}" sizes="100vw">
                                    @endif
                                    @if($heroMovil)
                                        <source media="(max-width: 767px)" srcset="{{ asset('storage/' . $b->imagen_movil) }}">
                                    @endif
                                    @if($srcDesktop)
                                        <source type="image/webp" srcset="{{ $srcDesktop }}" sizes="(min-width: 1320px) 1296px, 100vw">
                                    @endif
                                    <img src="{{ asset('storage/' . $b->imagen) }}" alt="{{ $b->titulo }}" class="hero-img"
                                        width="1920" height="640" decoding="async"
                                        @if($i === 0) fetchpriority="high" loading="eager" @else loading="lazy" @endif>
                                </picture>
                                @if($conTexto)
                                    <div class="hero-caption">
                                        <p class="hero-title">{{ $b->titulo }}</p>
                                        @if($b->subtitulo)<p class="hero-sub">{{ $b->subtitulo }}</p>@endif
                                        @if($b->texto_boton)<span class="hero-btn">{{ $b->texto_boton }}</span>@endif
                                    </div>
                                @endif
                            @if($b->enlace_url)</a>@endif
                        </div>
                    @endforeach
                </div>

                @if($banners->count() > 1)
                    <button class="carousel-control-prev hero-flecha" type="button" data-bs-target="#heroPortada" data-bs-slide="prev">
                        <span class="hero-flecha-icono" aria-hidden="true"><i class="fas fa-chevron-left"></i></span>
                        <span class="visually-hidden">Anterior</span>
                    </button>
                    <button class="carousel-control-next hero-flecha" type="button" data-bs-target="#heroPortada" data-bs-slide="next">
                        <span class="hero-flecha-icono" aria-hidden="true"><i class="fas fa-chevron-right"></i></span>
                        <span class="visually-hidden">Siguiente</span>
                    </button>
                @endif
            </div>
        @else
            {{-- Mientras no haya banners cargados desde el admin --}}
            <div class="hero hero--default">
                <div>
                    <p class="hero-title mb-1" style="font-family:'Playfair Display',serif;font-size:clamp(1.5rem,4vw,2.6rem);font-weight:700;">Belleza y cuidado personal</p>
                    <p class="mb-3 text-muted">Maquillaje, cuidado del cabello, skincare y perfumes. Envíos a toda Guatemala.</p>
                    <a href="{{ route('tienda') }}" class="btn btn-theme px-4">Ver la tienda</a>
                </div>
            </div>
        @endif
    </section>

    {{-- ===== Cinta de frases en movimiento ===== --}}
    @php
        $frasesCinta = [
            'Cuidarte es lo que mejor sabemos hacer',
            'Envíos a toda Guatemala',
            'Belleza y cuidado personal para ti y los tuyos',
            'Compra fácil, rápido y desde donde estés',
            'Productos 100% originales',
        ];
    @endphp
    <div class="cinta-frases" role="marquee" aria-label="Mensajes de la tienda">
        <div class="cinta-pista">
            {{-- 4 copias para que nunca quede un hueco en pantallas anchas; el movimiento recorre la mitad y reinicia sin saltos --}}
            @foreach([1, 2, 3, 4] as $copia)
                <div class="cinta-grupo" @if($copia > 1) aria-hidden="true" @endif>
                    @foreach($frasesCinta as $frase)
                        <span>{{ $frase }}</span><i class="cinta-sep" aria-hidden="true">✦</i>
                    @endforeach
                </div>
            @endforeach
        </div>
    </div>

    {{-- Titular y descripción solo para buscadores y lectores de pantalla (no se ven en pantalla) --}}
    <div class="visually-hidden">
        <h1>El Porvenir: cosméticos y cuidado personal en Puerto Barrios, Guatemala</h1>
        <p>Maquillaje, skincare, cuidado del cabello y perfumes de las mejores marcas, con envíos a toda Guatemala.</p>
    </div>

    {{-- ===== Avisos de confianza (solo celular) ===== --}}
    <section class="container-xl d-md-none mt-3">
        <div class="trust-row">
            <div class="trust-item"><i class="fas fa-shipping-fast" aria-hidden="true"></i> Envíos a toda Guatemala: Q. {{ number_format(\App\Models\TarifaEnvio::costoVigente(), 2) }}</div>
            <div class="trust-item"><i class="fas fa-gift" aria-hidden="true"></i> Promociones exclusivas</div>
            <div class="trust-item"><i class="fas fa-lock" aria-hidden="true"></i> Compra 100% segura</div>
        </div>
    </section>

    {{-- ===== 2. Nuestras marcas (carrusel a todo el ancho) ===== --}}
    @if($marcasLogo->isNotEmpty())
        @php
            // Se repite la lista hasta llenar de sobra la pantalla; así el carrusel nunca deja huecos
            $repeticiones = max(1, (int) ceil(24 / $marcasLogo->count()));
            $velocidadMarcas = max(30, $marcasLogo->count() * $repeticiones * 2.6);
        @endphp
        <section class="portada-section marcas-full" aria-labelledby="sec-marcas">
            <div class="container-xl">
                <div class="section-head">
                    <h2 id="sec-marcas">Nuestras marcas</h2>
                    <a href="{{ route('tienda.marcas') }}">Ver todas <i class="fas fa-arrow-right ms-1" aria-hidden="true"></i></a>
                </div>
            </div>
            <div class="marcas-carrusel">
                <div class="marcas-pista" style="animation-duration: {{ $velocidadMarcas }}s">
                    @foreach([1, 2] as $copia)
                        <div class="marcas-grupo" @if($copia > 1) aria-hidden="true" @endif>
                            @for($r = 0; $r < $repeticiones; $r++)
                                @foreach($marcasLogo as $m)
                                    <a href="{{ $m->url() }}" class="brand-chip" title="{{ $m->nombre_marca }}" @if($copia > 1 || $r > 0) tabindex="-1" @endif>
                                        <x-marca-logo :marca="$m" :tam="84" class="d-block mx-auto mb-1" />
                                        <span>{{ $m->nombre_marca }}</span>
                                    </a>
                                @endforeach
                            @endfor
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ===== 3. Ofertas ===== --}}
    @include('partials.portada-seccion', ['titulo' => 'Ofertas', 'productos' => $ofertas, 'enlace' => route('tienda', ['ofertas' => 1]), 'textoEnlace' => 'Ver todas las ofertas', 'botonCabecera' => 'Ir a la tienda'])

    {{-- ===== 4. Video (solo si hay uno activo) ===== --}}
    @if($video && $video->video)
        <section class="container-xl portada-section" aria-labelledby="sec-video">
            <div class="section-head">
                <h2 id="sec-video">{{ $video->titulo }}</h2>
                @if($video->enlace_url)
                    <a href="{{ $video->enlace_url }}">{{ $video->texto_boton ?: 'Ver más' }} <i class="fas fa-arrow-right ms-1" aria-hidden="true"></i></a>
                @endif
            </div>
            @if($video->subtitulo)<p class="text-muted mb-2">{{ $video->subtitulo }}</p>@endif
            <div class="video-wrap" data-video-wrap>
                <video muted loop playsinline preload="none" aria-label="{{ $video->titulo }}"
                    @if($video->imagen) poster="{{ asset('storage/' . $video->imagen) }}" @endif
                    data-src="{{ asset('storage/' . $video->video) }}"></video>
                <button type="button" class="video-play" aria-label="Reproducir video"><i class="fas fa-play" aria-hidden="true"></i></button>
            </div>
        </section>
    @endif

    {{-- ===== 5. Novedades y más vendidos ===== --}}
    @include('partials.portada-seccion', ['titulo' => 'Novedades', 'productos' => $novedades, 'enlace' => route('tienda', ['sort' => 'newest']), 'textoEnlace' => 'Ver todas las novedades'])
    @include('partials.portada-seccion', ['titulo' => 'Los más vendidos', 'productos' => $masVendidos, 'enlace' => route('tienda'), 'textoEnlace' => 'Ver más productos'])


@endsection

@push('scripts')
    @include('partials.cart-ajax')
    <script>
        // Las diapositivas del banner (menos la primera) se descargan cuando la página ya terminó de cargar,
        // para que al rotar no aparezca un hueco, sin restarle velocidad a la carga inicial.
        window.addEventListener('load', function () {
            var precargar = function () {
                document.querySelectorAll('#heroPortada img[loading="lazy"]').forEach(function (i) { i.loading = 'eager'; });
            };
            ('requestIdleCallback' in window) ? requestIdleCallback(precargar, { timeout: 2500 }) : setTimeout(precargar, 1200);
        });
    </script>
    <script>
        // Filas de productos: avanzan solas cada 3 segundos, se detienen al pasar el mouse o tocar,
        // y vuelven al inicio al llegar al final. Igual en PC, tablet y celular.
        (function () {

            document.querySelectorAll('[data-fila]').forEach(function (fila, n) {
                var pista = fila.querySelector('[data-pista]');
                var pausado = false, visible = false, timer = null, reanuda = null;

                function paso() {
                    var carta = pista.firstElementChild;
                    return carta ? carta.getBoundingClientRect().width + parseFloat(getComputedStyle(pista).columnGap || 0) : 0;
                }
                function enElFinal() { return pista.scrollLeft + pista.clientWidth >= pista.scrollWidth - 4; }
                function mover(dir) {
                    if (pista.scrollWidth <= pista.clientWidth + 4) return;
                    if (dir > 0 && enElFinal()) { pista.scrollTo({ left: 0, behavior: 'smooth' }); return; }
                    if (dir < 0 && pista.scrollLeft <= 4) { pista.scrollTo({ left: pista.scrollWidth, behavior: 'smooth' }); return; }
                    pista.scrollBy({ left: dir * paso() * (window.innerWidth < 768 ? 1 : 2), behavior: 'smooth' });
                }
                function iniciar() {
                    if (timer) return;
                    // Cada fila arranca con un pequeño desfase para que no se muevan todas a la vez
                    timer = setInterval(function () { if (!pausado && visible && !document.hidden) mover(1); }, 3000 + n * 400);
                }
                function pausar(ms) {
                    pausado = true;
                    clearTimeout(reanuda);
                    if (ms) reanuda = setTimeout(function () { pausado = false; }, ms);
                }

                fila.querySelectorAll('[data-dir]').forEach(function (b) {
                    b.addEventListener('click', function () { mover(parseInt(b.dataset.dir, 10)); pausar(8000); });
                });
                // Solo con mouse: en pantallas táctiles el "hover" simulado quedaba pegado y detenía la fila para siempre
                fila.addEventListener('pointerenter', function (e) { if (e.pointerType === 'mouse') pausar(); });
                fila.addEventListener('pointerleave', function (e) { if (e.pointerType === 'mouse') { clearTimeout(reanuda); pausado = false; } });
                fila.addEventListener('focusin', function () { pausar(); });
                fila.addEventListener('focusout', function () { pausado = false; });
                pista.addEventListener('touchstart', function () { pausar(8000); }, { passive: true });

                if ('IntersectionObserver' in window) {
                    new IntersectionObserver(function (e) { visible = e[0].isIntersecting; }, { threshold: 0.3 }).observe(fila);
                } else { visible = true; }
                iniciar();
            });
        })();
    </script>
    <script>
        (function () {
            var wrap = document.querySelector('[data-video-wrap]');
            if (!wrap) return;
            var video = wrap.querySelector('video');
            var btn = wrap.querySelector('.video-play');
            var ahorro = window.matchMedia('(prefers-reduced-motion: reduce)').matches ||
                (navigator.connection && navigator.connection.saveData);

            function cargar() { if (!video.src) video.src = video.getAttribute('data-src'); }
            function pedirToque() { wrap.classList.add('needs-tap'); }

            btn.addEventListener('click', function () {
                cargar();
                video.muted = false;
                video.controls = true;
                wrap.classList.remove('needs-tap');
                video.play().catch(pedirToque);
            });

            if (ahorro || !('IntersectionObserver' in window)) { pedirToque(); return; }

            // El video solo se descarga y reproduce cuando se ve en pantalla, y se pausa al salir.
            new IntersectionObserver(function (entries) {
                entries.forEach(function (e) {
                    if (e.isIntersecting) { cargar(); video.play().catch(pedirToque); }
                    else { video.pause(); }
                });
            }, { threshold: 0.35 }).observe(wrap);
        })();
    </script>
@endpush
