{{-- Oferta: interruptor + porcentaje de descuento, con vista previa del precio --}}
@php
    $enOferta = old('_token') ? (bool) old('oferta') : (bool) $producto->oferta;
    $precioBase = (float) ($producto->ultimaEntrada->precio_venta ?? 0);
@endphp
<div class="mt-4 p-4 rounded-lg bg-light border">
    <div class="form-check form-switch d-flex align-items-center">
        <input class="form-check-input mb-0 me-3" type="checkbox" role="switch" id="oferta" name="oferta" value="1"
            @checked($enOferta) style="width: 3em; height: 1.5em; cursor: pointer;">
        <label class="form-check-label mb-0" for="oferta" style="font-size: 1.05rem; cursor: pointer;">
            🌟 Producto en oferta / destacado
        </label>
    </div>
    <p class="mt-2 mb-0 text-muted" style="font-size: .9rem;">
        Aparece primero en la tienda y en la sección Ofertas, con la etiqueta "Oferta".
    </p>

    <div id="oferta-descuento" class="row g-3 mt-1 align-items-end" @if(!$enOferta) hidden @endif>
        <div class="col-12 col-sm-4">
            <label for="descuento_oferta" class="form-label mb-1">Descuento (%)</label>
            <div class="input-group">
                <input type="number" class="form-control" id="descuento_oferta" name="descuento_oferta" min="1" max="90"
                    step="1" inputmode="numeric" placeholder="Ej. 10" value="{{ old('descuento_oferta', $producto->descuento_oferta) }}">
                <span class="input-group-text">%</span>
            </div>
        </div>
        <div class="col-12 col-sm-8">
            <div id="oferta-vista" class="pb-2" aria-live="polite"></div>
        </div>
        <div class="col-12">
            <small class="text-muted">Déjalo vacío para marcarlo como oferta sin rebajar el precio. El descuento aplica en la
                tienda en línea y en pedidos en línea; en Venta de mostrador se cobra el precio normal.</small>
        </div>
    </div>
    <x-input-error :messages="$errors->get('descuento_oferta')" class="mt-2" />
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const casilla = document.getElementById('oferta');
        const zona = document.getElementById('oferta-descuento');
        const porcentaje = document.getElementById('descuento_oferta');
        const vista = document.getElementById('oferta-vista');
        const campoPrecio = document.getElementById('precio_venta'); // solo existe al crear
        const precioGuardado = @json($precioBase);

        function pintar() {
            zona.hidden = !casilla.checked;
            const base = campoPrecio ? parseFloat(campoPrecio.value) || 0 : precioGuardado;
            const d = parseInt(porcentaje.value, 10);
            if (!base || !d || d < 1 || d > 90) { vista.innerHTML = ''; return; }
            const final = Math.round(base * (100 - d)) / 100;
            vista.innerHTML = 'En la tienda: <span class="text-muted text-decoration-line-through">Q. ' + base.toFixed(2) +
                '</span> <strong class="ms-1" style="font-size:1.15rem">Q. ' + final.toFixed(2) + '</strong> ' +
                '<span class="badge bg-danger ms-1">-' + d + '%</span>';
        }

        casilla.addEventListener('change', pintar);
        porcentaje.addEventListener('input', pintar);
        campoPrecio?.addEventListener('input', pintar);
        pintar();
    });
</script>
