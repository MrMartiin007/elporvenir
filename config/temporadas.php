<?php

/*
 * Plantillas de ambientación de temporada de la tienda. Se activan desde Apariencia en el panel.
 *
 *   vars       Variables de color del tema (reemplazan las de shop-tema.css)
 *   efectos    Capas de partículas. Cada capa:
 *                tipo      'caer' | 'subir' | 'flotar' (cruza la pantalla de lado a lado)
 *                simbolos  Emojis o símbolos a repartir  (o bien)
 *                forma     'pelota' (pelota de playa de colores) | 'burbuja'
 *                cantidad  [computadora, celular]
 *                tam       [mínimo, máximo] en px      dur  [mínimo, máximo] en segundos
 *                color/sombra  Solo para símbolos de texto (nieve, confeti)
 *   adornos    Figuras fijas en las esquinas de abajo (o 'top'): emoji, lado izq|der, offset, bottom|top, tam, anim
 *              (balanceo | rebote | girar | brillo). 'movil' => true también los muestra en celular.
 *   tira       Franja bajo la barra superior: ['tipo' => 'luces', 'colores' => [...]] o ['tipo' => 'olas']
 *   logo       Adorno sobre el logo: ['svg' => 'gorro'] (gorro de Santa) o ['emoji' => '🌺']
 *   preview    Muestras de color para la tarjeta del panel
 *
 * Con "Efectos animados" apagado en el panel solo quedan los colores y el mensaje.
 */
return [
    'navidad' => [
        'nombre' => 'Navidad',
        'emoji' => '🎄',
        'descripcion' => 'Rojo y verde, nieve cayendo, lucecitas, gorro de Santa en el logo, regalos y muñeco de nieve.',
        'mensaje' => '🎄 ¡Feliz Navidad!',
        'vars' => [
            '--lx-rose' => '#b3202a', '--lx-rose-deep' => '#8c1820', '--lx-gold' => '#c9a24a',
            '--lx-blush' => '#fbeeee', '--lx-espresso' => '#16372a', '--lx-champagne' => '#f3e6c4',
            '--lx-gold-soft' => '#e6d29c', '--lx-ivory' => '#fbf8f3', '--lx-cream' => '#f5eee4',
        ],
        'efectos' => [
            ['tipo' => 'caer', 'simbolos' => ['❄', '❅', '❆'], 'cantidad' => [28, 12], 'tam' => [11, 26], 'dur' => [9, 19], 'color' => '#b9d6ee', 'sombra' => '#4f84a8'],
            ['tipo' => 'caer', 'simbolos' => ['🎁', '🔔', '⭐', '🎄', '🧦'], 'cantidad' => [6, 3], 'tam' => [16, 24], 'dur' => [14, 24]],
        ],
        'adornos' => [
            ['emoji' => '🎄', 'lado' => 'izq', 'offset' => 10, 'bottom' => 6, 'tam' => 56, 'anim' => 'balanceo', 'movil' => true],
            ['emoji' => '🎁', 'lado' => 'izq', 'offset' => 68, 'bottom' => 4, 'tam' => 30, 'anim' => 'rebote'],
            ['emoji' => '🎁', 'lado' => 'izq', 'offset' => 98, 'bottom' => 4, 'tam' => 24, 'anim' => 'rebote'],
            ['emoji' => '⛄', 'lado' => 'der', 'offset' => 100, 'bottom' => 6, 'tam' => 54, 'anim' => 'balanceo', 'movil' => true],
            ['emoji' => '🦌', 'lado' => 'der', 'offset' => 160, 'bottom' => 4, 'tam' => 40, 'anim' => 'rebote'],
        ],
        'tira' => ['tipo' => 'luces', 'colores' => ['#e63946', '#2a9d5c', '#f4c542', '#3a86ff']],
        'logo' => ['svg' => 'gorro'],
        'preview' => ['#b3202a', '#16372a', '#c9a24a'],
    ],
    'verano' => [
        'nombre' => 'Verano',
        'emoji' => '🏖',
        'descripcion' => 'Playa de Puerto Barrios: mar turquesa, olas, palmeras, pelotas de colores, burbujas, sol y frutas tropicales.',
        'mensaje' => '🏖 ¡Llegó el verano!',
        'vars' => [
            '--lx-rose' => '#ef6c4d', '--lx-rose-deep' => '#c44a2e', '--lx-gold' => '#f0a500',
            '--lx-blush' => '#fff1e8', '--lx-espresso' => '#0b4a5a', '--lx-champagne' => '#fde7b0',
            '--lx-gold-soft' => '#f6d68a', '--lx-ivory' => '#fffaf0', '--lx-cream' => '#fdf0d8',
            '--lx-line' => '#f3e3c2',
        ],
        'efectos' => [
            ['tipo' => 'flotar', 'forma' => 'pelota', 'cantidad' => [8, 3], 'tam' => [24, 44], 'dur' => [20, 36]],
            ['tipo' => 'subir', 'forma' => 'burbuja', 'cantidad' => [16, 7], 'tam' => [10, 28], 'dur' => [8, 16]],
            ['tipo' => 'caer', 'simbolos' => ['🌺', '🍍', '🐚', '🥥', '🌴'], 'cantidad' => [8, 3], 'tam' => [16, 26], 'dur' => [12, 22]],
        ],
        'adornos' => [
            ['emoji' => '🌴', 'lado' => 'izq', 'offset' => 6, 'bottom' => 2, 'tam' => 76, 'anim' => 'balanceo', 'movil' => true],
            ['emoji' => '🏖', 'lado' => 'izq', 'offset' => 84, 'bottom' => 4, 'tam' => 40, 'anim' => 'brillo'],
            ['emoji' => '🦀', 'lado' => 'izq', 'offset' => 130, 'bottom' => 4, 'tam' => 28, 'anim' => 'rebote'],
            ['emoji' => '🌴', 'lado' => 'der', 'offset' => 100, 'bottom' => 2, 'tam' => 66, 'anim' => 'balanceo', 'movil' => true],
            ['emoji' => '🍹', 'lado' => 'der', 'offset' => 168, 'bottom' => 4, 'tam' => 34, 'anim' => 'rebote'],
            ['emoji' => '☀️', 'lado' => 'der', 'offset' => 14, 'top' => 120, 'tam' => 46, 'anim' => 'girar'],
        ],
        'tira' => ['tipo' => 'olas'],
        'logo' => ['emoji' => '🌺'],
        'preview' => ['#ef6c4d', '#0b4a5a', '#f0a500'],
    ],
    'otono' => [
        'nombre' => 'Otoño',
        'emoji' => '🍂',
        'descripcion' => 'Tonos cobre y naranja quemado con lluvia de hojas, hongos y espigas.',
        'mensaje' => '🍂 Llegó el otoño',
        'vars' => [
            '--lx-rose' => '#b5651d', '--lx-rose-deep' => '#8a4a12', '--lx-gold' => '#c08a2e',
            '--lx-blush' => '#faeee1', '--lx-espresso' => '#3b2416', '--lx-champagne' => '#efd9b4',
            '--lx-gold-soft' => '#e3c89a', '--lx-ivory' => '#fcf7ef', '--lx-cream' => '#f4e8d6',
        ],
        'efectos' => [
            ['tipo' => 'caer', 'simbolos' => ['🍂', '🍁', '🍃'], 'cantidad' => [24, 10], 'tam' => [14, 30], 'dur' => [9, 18]],
            ['tipo' => 'caer', 'simbolos' => ['🌰', '🍄', '🌾'], 'cantidad' => [5, 2], 'tam' => [14, 22], 'dur' => [14, 24]],
        ],
        'adornos' => [
            ['emoji' => '🌾', 'lado' => 'izq', 'offset' => 10, 'bottom' => 4, 'tam' => 50, 'anim' => 'balanceo', 'movil' => true],
            ['emoji' => '🍄', 'lado' => 'izq', 'offset' => 66, 'bottom' => 4, 'tam' => 30, 'anim' => 'rebote'],
            ['emoji' => '🍁', 'lado' => 'der', 'offset' => 100, 'bottom' => 4, 'tam' => 44, 'anim' => 'balanceo', 'movil' => true],
            ['emoji' => '🦔', 'lado' => 'der', 'offset' => 154, 'bottom' => 4, 'tam' => 34, 'anim' => 'rebote'],
        ],
        'logo' => ['emoji' => '🍁'],
        'preview' => ['#b5651d', '#3b2416', '#c08a2e'],
    ],
    'san_valentin' => [
        'nombre' => 'San Valentín',
        'emoji' => '💝',
        'descripcion' => 'Rosados y rojos intensos con corazones que suben, rosas y lucecitas.',
        'mensaje' => '💝 Feliz San Valentín',
        'vars' => [
            '--lx-rose' => '#d6336c', '--lx-rose-deep' => '#a61e4d', '--lx-gold' => '#c9a24a',
            '--lx-blush' => '#fff0f5', '--lx-espresso' => '#4a1530', '--lx-champagne' => '#f8dbe5',
            '--lx-ivory' => '#fff9fb', '--lx-cream' => '#fbeaf0',
        ],
        'efectos' => [
            ['tipo' => 'subir', 'simbolos' => ['💗', '💕', '❤', '💖'], 'cantidad' => [22, 10], 'tam' => [14, 30], 'dur' => [8, 17]],
            ['tipo' => 'subir', 'simbolos' => ['🌹', '💌', '✨'], 'cantidad' => [5, 2], 'tam' => [16, 24], 'dur' => [12, 22]],
        ],
        'adornos' => [
            ['emoji' => '💝', 'lado' => 'izq', 'offset' => 10, 'bottom' => 6, 'tam' => 46, 'anim' => 'rebote', 'movil' => true],
            ['emoji' => '🧸', 'lado' => 'izq', 'offset' => 64, 'bottom' => 4, 'tam' => 40, 'anim' => 'balanceo'],
            ['emoji' => '🌹', 'lado' => 'der', 'offset' => 100, 'bottom' => 4, 'tam' => 46, 'anim' => 'balanceo', 'movil' => true],
            ['emoji' => '💘', 'lado' => 'der', 'offset' => 156, 'bottom' => 6, 'tam' => 34, 'anim' => 'brillo'],
        ],
        'tira' => ['tipo' => 'luces', 'colores' => ['#ff6b9d', '#ffffff', '#d6336c', '#ffc2d6']],
        'logo' => ['emoji' => '💘'],
        'preview' => ['#d6336c', '#4a1530', '#f8dbe5'],
    ],
    'dia_madre' => [
        'nombre' => 'Día de la Madre',
        'emoji' => '🌷',
        'descripcion' => 'Rosa suave y lila con lluvia de flores y mariposas.',
        'mensaje' => '🌷 Feliz Día de la Madre',
        'vars' => [
            '--lx-rose' => '#c2589a', '--lx-rose-deep' => '#963a74', '--lx-gold' => '#b08d57',
            '--lx-blush' => '#fbeef6', '--lx-espresso' => '#3b2347', '--lx-champagne' => '#efdcee',
            '--lx-ivory' => '#fdf8fc', '--lx-cream' => '#f6ebf4',
        ],
        'efectos' => [
            ['tipo' => 'caer', 'simbolos' => ['🌸', '🌷', '🌺', '🌼'], 'cantidad' => [24, 10], 'tam' => [14, 30], 'dur' => [9, 18]],
            ['tipo' => 'flotar', 'simbolos' => ['🦋'], 'cantidad' => [5, 2], 'tam' => [18, 28], 'dur' => [20, 32]],
        ],
        'adornos' => [
            ['emoji' => '💐', 'lado' => 'izq', 'offset' => 10, 'bottom' => 4, 'tam' => 52, 'anim' => 'balanceo', 'movil' => true],
            ['emoji' => '🎀', 'lado' => 'izq', 'offset' => 70, 'bottom' => 6, 'tam' => 32, 'anim' => 'rebote'],
            ['emoji' => '🌷', 'lado' => 'der', 'offset' => 100, 'bottom' => 4, 'tam' => 46, 'anim' => 'balanceo', 'movil' => true],
            ['emoji' => '🌸', 'lado' => 'der', 'offset' => 154, 'bottom' => 4, 'tam' => 34, 'anim' => 'brillo'],
        ],
        'logo' => ['emoji' => '🌸'],
        'preview' => ['#c2589a', '#3b2347', '#efdcee'],
    ],
    'halloween' => [
        'nombre' => 'Halloween',
        'emoji' => '🎃',
        'descripcion' => 'Naranja y morado oscuro con calabazas, murciélagos, fantasmas y telarañas.',
        'mensaje' => '🎃 Feliz Halloween',
        'vars' => [
            '--lx-rose' => '#e8590c', '--lx-rose-deep' => '#b8430a', '--lx-gold' => '#d9a21b',
            '--lx-blush' => '#fff1e6', '--lx-espresso' => '#2a1a3d', '--lx-champagne' => '#f3dfc2',
            '--lx-ivory' => '#fcf8f3', '--lx-cream' => '#f4eadd',
        ],
        'efectos' => [
            ['tipo' => 'caer', 'simbolos' => ['🎃', '🕸', '👻', '🍬'], 'cantidad' => [14, 7], 'tam' => [16, 28], 'dur' => [10, 20]],
            ['tipo' => 'flotar', 'simbolos' => ['🦇'], 'cantidad' => [6, 3], 'tam' => [18, 30], 'dur' => [14, 26]],
        ],
        'adornos' => [
            ['emoji' => '🎃', 'lado' => 'izq', 'offset' => 10, 'bottom' => 4, 'tam' => 56, 'anim' => 'rebote', 'movil' => true],
            ['emoji' => '🕷', 'lado' => 'izq', 'offset' => 74, 'bottom' => 6, 'tam' => 28, 'anim' => 'rebote'],
            ['emoji' => '👻', 'lado' => 'der', 'offset' => 100, 'bottom' => 8, 'tam' => 50, 'anim' => 'brillo', 'movil' => true],
            ['emoji' => '🦇', 'lado' => 'der', 'offset' => 160, 'top' => 130, 'tam' => 34, 'anim' => 'balanceo'],
        ],
        'tira' => ['tipo' => 'luces', 'colores' => ['#ff7518', '#7b2cbf', '#ff7518', '#39d353']],
        'logo' => ['emoji' => '🕸'],
        'preview' => ['#e8590c', '#2a1a3d', '#d9a21b'],
    ],
    'independencia' => [
        'nombre' => 'Independencia de Guatemala',
        'emoji' => '🇬🇹',
        'descripcion' => 'Azul y blanco patrio con confeti, banderas y lucecitas.',
        'mensaje' => '🇬🇹 ¡Viva Guatemala!',
        'vars' => [
            '--lx-rose' => '#2a7ab8', '--lx-rose-deep' => '#1d5a8c', '--lx-gold' => '#c9a24a',
            '--lx-blush' => '#eef6fc', '--lx-espresso' => '#12304d', '--lx-champagne' => '#d7e8f5',
            '--lx-gold-soft' => '#e6d29c', '--lx-ivory' => '#fafcfe', '--lx-cream' => '#edf4fa',
        ],
        'efectos' => [
            ['tipo' => 'caer', 'simbolos' => ['✦', '●', '★'], 'cantidad' => [26, 11], 'tam' => [10, 22], 'dur' => [8, 16], 'color' => '#5aa9e6', 'sombra' => '#2a7ab8'],
            ['tipo' => 'caer', 'simbolos' => ['🇬🇹', '🕊'], 'cantidad' => [5, 2], 'tam' => [16, 24], 'dur' => [14, 24]],
        ],
        'adornos' => [
            ['emoji' => '🇬🇹', 'lado' => 'izq', 'offset' => 10, 'bottom' => 6, 'tam' => 44, 'anim' => 'balanceo', 'movil' => true],
            ['emoji' => '🇬🇹', 'lado' => 'der', 'offset' => 100, 'bottom' => 6, 'tam' => 44, 'anim' => 'balanceo', 'movil' => true],
            ['emoji' => '🎆', 'lado' => 'der', 'offset' => 160, 'bottom' => 4, 'tam' => 36, 'anim' => 'brillo'],
        ],
        'tira' => ['tipo' => 'luces', 'colores' => ['#4aa3df', '#ffffff', '#4aa3df', '#ffffff']],
        'logo' => ['emoji' => '🇬🇹'],
        'preview' => ['#2a7ab8', '#12304d', '#ffffff'],
    ],
];
