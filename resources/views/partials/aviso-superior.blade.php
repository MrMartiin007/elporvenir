{{-- Barra fina sobre el menú. Solo datos confirmados; el horario no va aquí hasta confirmarlo. --}}
@php
    $temporadaAviso = \App\Models\Temporada::paraTienda(request());
    // Tarifa de envío vigente (la misma que se cobra en el checkout); 35 si no hay una configurada
    $envioAviso = \App\Models\TarifaEnvio::costoVigente();
@endphp
<div class="aviso-superior" role="note">
    @if($temporadaAviso && filled($temporadaAviso['mensaje']))
        <span><strong>{{ $temporadaAviso['mensaje'] }}</strong></span>
    @endif
    <span><span class="aviso-icono" aria-hidden="true">🚚</span>Envíos a toda Guatemala: Q. {{ number_format($envioAviso, 2) }}</span>
    <span><span class="aviso-icono" aria-hidden="true">🏪</span>Tienda física en Puerto Barrios</span>
    <span><i class="fab fa-whatsapp aviso-icono aviso-icono--wa" aria-hidden="true"></i>WhatsApp 3899 5635</span>
</div>
<script>
    /* Solo en celular: los avisos se turnan cada 3 segundos, con la misma animación del banner */
    (function () {
        var barra = document.querySelector('.aviso-superior');
        if (!barra) return;
        var avisos = Array.prototype.filter.call(barra.children, function (e) { return e.tagName === 'SPAN'; });
        if (avisos.length < 2) return;
        var movil = window.matchMedia('(max-width: 767px)');
        var actual = 0, timer = null;

        function mostrar(i) {
            avisos.forEach(function (a, n) { a.classList.toggle('activo', n === i); });
        }
        function arrancar() {
            barra.classList.add('rotando');
            actual = 0; mostrar(0);
            if (!timer) timer = setInterval(function () {
                if (document.hidden) return;
                actual = (actual + 1) % avisos.length;
                mostrar(actual);
            }, 3000);
        }
        function parar() {
            barra.classList.remove('rotando');
            clearInterval(timer); timer = null;
            avisos.forEach(function (a) { a.classList.remove('activo'); });
        }
        function revisar() { movil.matches ? arrancar() : parar(); }

        revisar();
        (movil.addEventListener ? movil.addEventListener('change', revisar) : movil.addListener(revisar));
    })();
</script>
