{{--
    Ambientación de temporada de la tienda (se activa desde Apariencia en el panel).
    Se incluye en el <head> de las páginas de la tienda, DESPUÉS de shop-tema.css, para reemplazar sus colores.
    Sin temporada activa no imprime nada. Las plantillas están en config/temporadas.php.
--}}
@php $temporada = \App\Models\Temporada::paraTienda(request()); @endphp
@if($temporada)
    <style>
        :root {
            @foreach($temporada['vars'] as $variable => $valor)
                {{ $variable }}: {{ $valor }};
            @endforeach
        }

        /* ---------- Franja bajo la barra superior ---------- */
        .tema-tira { position: relative; overflow: hidden; background: var(--lx-espresso); }
        .tema-tira--luces { height: 16px; }
        .tema-tira--luces span {
            position: absolute; top: 3px; width: 8px; height: 11px;
            border-radius: 50% 50% 55% 55%;
            background: var(--c); box-shadow: 0 0 9px 3px var(--c);
            animation: tema-titilar 1.8s ease-in-out infinite;
        }
        .tema-tira--luces::before {
            content: ""; position: absolute; left: 0; right: 0; top: 2px; height: 2px;
            background: rgba(255, 255, 255, .25);
        }
        @keyframes tema-titilar { 0%, 100% { opacity: 1; } 50% { opacity: .3; } }

        .tema-tira--olas { height: 20px; background: #0b4a5a; }
        .tema-ola {
            position: absolute; left: 0; right: 0; bottom: 0; height: 14px;
            background-repeat: repeat-x; background-size: 60px 14px;
            animation: tema-ola 7s linear infinite;
        }
        .tema-ola--1 {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='60' height='14' viewBox='0 0 60 14'%3E%3Cpath d='M0 7 Q15 -1 30 7 T60 7 V14 H0Z' fill='%2338b6d8' fill-opacity='.55'/%3E%3C/svg%3E");
            animation-duration: 9s; animation-direction: reverse; bottom: 3px;
        }
        .tema-ola--2 {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='60' height='14' viewBox='0 0 60 14'%3E%3Cpath d='M0 8 Q15 0 30 8 T60 8 V14 H0Z' fill='%23aee9f5'/%3E%3C/svg%3E");
        }
        @keyframes tema-ola { to { background-position-x: 60px; } }

        /* ---------- Adorno sobre el logo ---------- */
        .tema-logo-adorno {
            position: absolute; top: -9px; left: -8px; line-height: 1;
            pointer-events: none; z-index: 2;
            transform: rotate(-18deg); transform-origin: bottom right;
            animation: tema-gorro 3.2s ease-in-out infinite alternate;
        }
        .tema-logo-adorno svg { display: block; width: 34px; height: 30px; filter: drop-shadow(0 1px 1px rgba(0, 0, 0, .25)); }
        .tema-logo-adorno--emoji { font-size: 22px; top: -8px; left: -6px; }
        @keyframes tema-gorro { from { transform: rotate(-22deg); } to { transform: rotate(-12deg); } }

        /* ---------- Partículas: caen, suben o cruzan la pantalla ---------- */
        .tema-p {
            position: fixed; left: var(--x); top: 0; pointer-events: none; z-index: 1040;
            opacity: .9; will-change: transform; user-select: none;
            animation: var(--anim) var(--d) linear var(--r) infinite;
        }
        .tema-p--caer { --anim: tema-caer; top: -50px; }
        .tema-p--subir { --anim: tema-subir; top: auto; bottom: -50px; }
        .tema-p--flotar { --anim: tema-cruzar; left: -12vw; top: var(--y); }
        .tema-p > i {
            display: block; font-style: normal; line-height: 1; font-size: var(--s);
            animation: tema-vaiven var(--v) ease-in-out infinite alternate;
        }
        @keyframes tema-caer { to { transform: translate3d(var(--dx), 110vh, 0); } }
        @keyframes tema-subir { to { transform: translate3d(var(--dx), -110vh, 0); } }
        @keyframes tema-cruzar {
            0% { transform: translate3d(0, 0, 0); }
            50% { transform: translate3d(65vw, var(--dy), 0); }
            100% { transform: translate3d(128vw, 0, 0); }
        }
        @keyframes tema-vaiven {
            from { transform: translateX(-16px) rotate(-18deg); }
            to { transform: translateX(16px) rotate(18deg); }
        }

        /* Pelota de playa de colores y burbuja (hechas con CSS) */
        .tema-pelota {
            display: block; width: var(--s); height: var(--s); border-radius: 50%;
            background: conic-gradient(var(--c1) 0 16.66%, #fff 0 33.33%, var(--c2) 0 50%, #fff 0 66.66%, var(--c3) 0 83.33%, #fff 0);
            box-shadow: inset -4px -4px 8px rgba(0, 0, 0, .22), inset 3px 3px 6px rgba(255, 255, 255, .5), 0 3px 6px rgba(0, 0, 0, .18);
            animation: tema-girar calc(var(--v) * 4) linear infinite;
        }
        .tema-burbuja {
            display: block; width: var(--s); height: var(--s); border-radius: 50%;
            background: radial-gradient(circle at 30% 28%, rgba(255, 255, 255, .95) 0 12%, rgba(255, 255, 255, 0) 30%),
                        radial-gradient(circle at 50% 50%, rgba(120, 205, 240, .12), rgba(120, 205, 240, .38));
            border: 1px solid rgba(255, 255, 255, .85);
            box-shadow: 0 0 6px rgba(90, 190, 235, .45);
        }
        .tema-p--flotar > i.tema-pelota, .tema-p > i.tema-burbuja { animation-name: tema-vaiven-suave; }
        .tema-p > i.tema-pelota { animation: tema-girar calc(var(--v) * 4) linear infinite; }
        @keyframes tema-girar { to { transform: rotate(360deg); } }
        @keyframes tema-vaiven-suave { from { transform: translateX(-10px); } to { transform: translateX(10px); } }

        /* ---------- Adornos fijos en las esquinas ---------- */
        .tema-adorno {
            position: fixed; z-index: 1039; pointer-events: none; line-height: 1;
            font-size: var(--s); transform-origin: 50% 100%;
            filter: drop-shadow(0 2px 2px rgba(0, 0, 0, .18));
        }
        .tema-adorno--balanceo { animation: tema-balanceo 3.6s ease-in-out infinite alternate; }
        .tema-adorno--rebote { animation: tema-rebote 1.9s ease-in-out infinite; }
        .tema-adorno--girar { animation: tema-girar 28s linear infinite; transform-origin: 50% 50%; }
        .tema-adorno--brillo { animation: tema-brillo 2.4s ease-in-out infinite; transform-origin: 50% 50%; }
        @keyframes tema-balanceo { from { transform: rotate(-6deg); } to { transform: rotate(6deg); } }
        @keyframes tema-rebote { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-9px); } }
        @keyframes tema-brillo { 0%, 100% { transform: scale(1); opacity: 1; } 50% { transform: scale(1.14); opacity: .8; } }
        /* Adornos de las esquinas: los principales (movil) se ven siempre; los demás solo en pantallas anchas, donde no tapan contenido */
        .tema-adorno:not(.tema-adorno--movil) { display: none; }
        @media (min-width: 1200px) { .tema-adorno:not(.tema-adorno--movil) { display: block; } }
        /* En el producto, en celular, abajo hay una barra de compra fija: no se dibuja nada encima */
        @media (max-width: 767px) { body:has(.mobile-action-bar) .tema-adorno { display: none; } }
        /* Adorno del logo más chico en celular */
        @media (max-width: 767px) {
            .tema-logo-adorno svg { width: 26px; height: 23px; }
            .tema-logo-adorno--emoji { font-size: 16px; top: -6px; left: -4px; }
            .tema-p { opacity: .8; }
        }

        @media print { .tema-p, .tema-adorno { display: none; } }
    </style>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var T = @json($temporada);
            var body = document.body;
            body.classList.add('tema-' + T.clave);
            var rnd = function (a, b) { return a + Math.random() * (b - a); };
            var movil = window.innerWidth < 768;

            /* Franja bajo la barra superior: lucecitas u olas */
            var aviso = document.querySelector('.aviso-superior');
            if (aviso && T.tira) {
                var tira = document.createElement('div');
                tira.className = 'tema-tira tema-tira--' + T.tira.tipo;
                tira.setAttribute('aria-hidden', 'true');
                if (T.tira.tipo === 'luces') {
                    var cuantas = Math.ceil(window.innerWidth / 36);
                    for (var i = 0; i < cuantas; i++) {
                        var l = document.createElement('span');
                        l.style.left = (i * 36 + 8) + 'px';
                        l.style.setProperty('--c', T.tira.colores[i % T.tira.colores.length]);
                        l.style.animationDelay = ((i % 5) * 0.35) + 's';
                        tira.appendChild(l);
                    }
                } else {
                    tira.innerHTML = '<div class="tema-ola tema-ola--1"></div><div class="tema-ola tema-ola--2"></div>';
                }
                aviso.insertAdjacentElement('afterend', tira);
            }

            /* Adorno sobre el logo: gorro de Santa o una florecita/emoji */
            var logo = document.querySelector('.cab3-logo');
            if (logo && T.logo) {
                logo.style.position = 'relative';
                var ad = document.createElement('span');
                ad.setAttribute('aria-hidden', 'true');
                if (T.logo.svg === 'gorro') {
                    ad.className = 'tema-logo-adorno';
                    ad.innerHTML = '<svg viewBox="0 0 34 30" xmlns="http://www.w3.org/2000/svg">'
                        + '<path d="M4 24 C6 8 18 2 29 9 C26 12 24 18 25 24 Z" fill="#d62828"/>'
                        + '<path d="M4 24 C6 14 10 9 15 6 C13 13 14 19 16 24 Z" fill="#b01e1e"/>'
                        + '<rect x="2" y="22" width="26" height="7" rx="3.5" fill="#fff"/>'
                        + '<circle cx="29" cy="8" r="4.2" fill="#fff"/></svg>';
                } else if (T.logo.emoji) {
                    ad.className = 'tema-logo-adorno tema-logo-adorno--emoji';
                    ad.textContent = T.logo.emoji;
                }
                logo.appendChild(ad);
                // El contenedor del logo puede ser más ancho que la imagen (celular): se ancla a la esquina de la imagen
                var imgLogo = logo.querySelector('img');
                var anclar = function () {
                    if (!imgLogo) return;
                    var dx = movil ? -4 : -8;
                    ad.style.left = (imgLogo.offsetLeft + dx) + 'px';
                    ad.style.top = (imgLogo.offsetTop - (movil ? 6 : 9)) + 'px';
                };
                anclar();
                if (imgLogo && !imgLogo.complete) imgLogo.addEventListener('load', anclar);
                window.addEventListener('resize', anclar);
            }

            /* Adornos fijos en las esquinas de abajo */
            (T.adornos || []).forEach(function (a) {
                var e = document.createElement('span');
                e.className = 'tema-adorno tema-adorno--' + a.anim + (a.movil ? ' tema-adorno--movil' : '');
                e.setAttribute('aria-hidden', 'true');
                e.textContent = a.emoji;
                e.style.setProperty('--s', Math.round(a.tam * (movil ? 0.7 : 1)) + 'px');
                e.style[a.lado === 'der' ? 'right' : 'left'] = a.offset + 'px';
                if (a.top !== undefined) { e.style.top = a.top + 'px'; } else { e.style.bottom = (a.bottom || 0) + 'px'; }
                e.style.animationDelay = (-Math.random() * 3).toFixed(1) + 's';
                body.appendChild(e);
            });

            /* Partículas */
            var palabras = [['#ef476f', '#ffd166', '#118ab2'], ['#ff6b35', '#ffd23f', '#1fb5e0'], ['#e63946', '#f4c542', '#2ec4b6'], ['#9b5de5', '#fee440', '#00bbf9']];
            (T.efectos || []).forEach(function (capa) {
                // Se muestra solo un poco más de la mitad de lo definido en config/temporadas.php (efecto más sutil)
                var n = Math.max(1, Math.round((movil ? capa.cantidad[1] : capa.cantidad[0]) * 0.55));
                for (var k = 0; k < n; k++) {
                    var p = document.createElement('span');
                    p.className = 'tema-p tema-p--' + capa.tipo;
                    p.setAttribute('aria-hidden', 'true');
                    p.style.setProperty('--x', rnd(0, 100).toFixed(1) + 'vw');
                    p.style.setProperty('--y', rnd(8, 82).toFixed(0) + 'vh');
                    p.style.setProperty('--d', rnd(capa.dur[0], capa.dur[1]).toFixed(1) + 's');
                    p.style.setProperty('--r', (-rnd(0, capa.dur[1])).toFixed(1) + 's');
                    p.style.setProperty('--dx', rnd(-70, 70).toFixed(0) + 'px');
                    p.style.setProperty('--dy', rnd(-90, 90).toFixed(0) + 'px');
                    p.style.setProperty('--v', rnd(2.2, 4.8).toFixed(1) + 's');
                    p.style.setProperty('--s', (rnd(capa.tam[0], capa.tam[1]) * (movil ? 0.78 : 1)).toFixed(0) + 'px');
                    var i2 = document.createElement('i');
                    if (capa.forma === 'pelota') {
                        var c = palabras[k % palabras.length];
                        i2.className = 'tema-pelota';
                        i2.style.setProperty('--c1', c[0]); i2.style.setProperty('--c2', c[1]); i2.style.setProperty('--c3', c[2]);
                    } else if (capa.forma === 'burbuja') {
                        i2.className = 'tema-burbuja';
                    } else {
                        i2.textContent = capa.simbolos[k % capa.simbolos.length];
                        if (capa.color) i2.style.color = capa.color;
                        if (capa.sombra) i2.style.textShadow = '0 0 3px ' + capa.sombra;
                    }
                    p.appendChild(i2);
                    body.appendChild(p);
                }
            });
        });
    </script>
@endif
