{{-- Sección de productos de la portada, en fila que avanza sola. Recibe $titulo, $productos y opcionalmente $enlace y $textoEnlace (botón "ver más" debajo de la fila). --}}
@if($productos->isNotEmpty())
    <section class="container-xl portada-section" aria-labelledby="sec-{{ \Illuminate\Support\Str::slug($titulo) }}">
        <div class="section-head">
            <h2 id="sec-{{ \Illuminate\Support\Str::slug($titulo) }}">{{ $titulo }}</h2>
            @isset($botonCabecera)
                <a href="{{ route('tienda') }}" class="btn btn-theme btn-sm px-3"><i class="fas fa-store me-1" aria-hidden="true"></i> {{ $botonCabecera }}</a>
            @endisset
        </div>
        <div class="fila-productos" data-fila>
            <div class="fila-pista {{ $productos->count() > 4 ? 'fila-pista--doble' : '' }}" data-pista>
                @foreach($productos as $p)
                    @include('partials.product-card-mini', ['p' => $p])
                @endforeach
            </div>
            @if($productos->count() > 2)
                <button type="button" class="fila-flecha fila-flecha--prev" data-dir="-1" aria-label="Anteriores"><i class="fas fa-chevron-left" aria-hidden="true"></i></button>
                <button type="button" class="fila-flecha fila-flecha--next" data-dir="1" aria-label="Siguientes"><i class="fas fa-chevron-right" aria-hidden="true"></i></button>
            @endif
        </div>
        @isset($enlace)
            <div class="text-center mt-3">
                <a href="{{ $enlace }}" class="btn btn-theme px-4">{{ $textoEnlace ?? 'Ver más' }} <i class="fas fa-arrow-right ms-1" aria-hidden="true"></i></a>
            </div>
        @endisset
    </section>
@endif
