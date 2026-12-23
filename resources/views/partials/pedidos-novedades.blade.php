{{-- Aviso de pedidos nuevos de la tienda: actualiza la campana, suena y muestra un aviso sin quitar el cursor de donde está --}}
<div id="avisoPedido" role="status" aria-live="polite" hidden>
    <i class="fas fa-bell"></i>
    <div>
        <strong id="avisoPedidoTitulo">Pedido nuevo</strong>
        <a href="{{ route('pedidos.index') }}" target="_blank" rel="noopener">Ver pedidos (se abre en otra pestaña)</a>
    </div>
    <button type="button" aria-label="Cerrar aviso">&times;</button>
</div>
<style>
    #avisoPedido { position: fixed; right: 1rem; bottom: 1rem; z-index: 3000; display: flex; align-items: center; gap: .9rem; background: #fff; border: 2px solid #d63384; border-radius: 14px; padding: .9rem 1rem; box-shadow: 0 10px 30px rgba(0,0,0,.18); max-width: calc(100vw - 2rem); }
    #avisoPedido[hidden] { display: none; }
    #avisoPedido > i { color: #d63384; font-size: 1.6rem; animation: campaneo 1s ease-in-out 4; }
    #avisoPedido strong { display: block; color: #2b2024; }
    #avisoPedido a { font-size: .85rem; color: #d63384; }
    #avisoPedido button { border: 0; background: none; font-size: 1.5rem; line-height: 1; color: #999; }
    @keyframes campaneo { 0%, 100% { transform: rotate(0); } 25% { transform: rotate(18deg); } 75% { transform: rotate(-18deg); } }
</style>
<script>
    (function () {
        const URL_NOVEDADES = @json(route('pedidos.novedades', [], false));
        const CADA = 20000; // revisa cada 20 segundos
        const CLAVE = 'ultimoPedidoWeb';
        const aviso = document.getElementById('avisoPedido');
        let audio = null, sonidoPendiente = false;

        // El navegador solo deja sonar después de un clic o una tecla (el lector de códigos cuenta)
        function activarSonido() {
            const Contexto = window.AudioContext || window.webkitAudioContext;
            if (!Contexto) return;
            audio = audio || new Contexto();
            const listo = audio.state === 'suspended' ? audio.resume() : Promise.resolve();
            listo.then(function () { if (sonidoPendiente) { sonidoPendiente = false; sonar(); } });
        }
        ['pointerdown', 'keydown'].forEach(e => document.addEventListener(e, activarSonido, { capture: true }));

        function sonar() {
            if (!audio || audio.state !== 'running') { sonidoPendiente = true; return; }
            [0, .22, .7, .92].forEach(function (inicio, i) {
                const nota = audio.createOscillator(), volumen = audio.createGain(), t = audio.currentTime + inicio;
                nota.frequency.value = i % 2 ? 1175 : 880;
                volumen.gain.setValueAtTime(0.0001, t);
                volumen.gain.exponentialRampToValueAtTime(0.35, t + .02);
                volumen.gain.exponentialRampToValueAtTime(0.0001, t + .35);
                nota.connect(volumen).connect(audio.destination);
                nota.start(t);
                nota.stop(t + .4);
            });
        }

        aviso.querySelector('button').addEventListener('click', () => aviso.hidden = true);

        async function revisar() {
            try {
                const desde = localStorage.getItem(CLAVE);
                const res = await fetch(URL_NOVEDADES + (desde === null ? '' : '?desde=' + desde), { headers: { Accept: 'application/json' } });
                if (!res.ok || res.redirected) return;
                const d = await res.json();

                const contador = document.getElementById('campanaContador');
                if (contador) contador.textContent = d.pendientes;

                if (desde !== null && d.nuevos > 0) {
                    document.getElementById('avisoPedidoTitulo').textContent = d.nuevos === 1 ? 'Llegó 1 pedido nuevo' : 'Llegaron ' + d.nuevos + ' pedidos nuevos';
                    aviso.hidden = false;
                    sonar();
                }
                localStorage.setItem(CLAVE, d.ultimo);
            } catch (e) { /* sin conexión: se intenta en la siguiente vuelta */ }
        }

        revisar();
        setInterval(revisar, CADA);
    })();
</script>
