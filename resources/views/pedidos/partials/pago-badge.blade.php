{{-- Insignia de forma de pago de un pedido: pagado por adelantado, contra entrega ya cobrado, o contra entrega por cobrar --}}
@php
    if ($pedido->reembolsado_en) {
        [$texto, $icono, $clase, $ayuda] = ['Reembolsado', 'fa-rotate-left', 'bg-purple-100 text-purple-800', 'Se canceló el pedido y se devuelve el dinero (' . $pedido->reembolsado_en->format('d/m/Y H:i') . ')'];
    } elseif ($pedido->forma_pago === 'pagado') {
        [$texto, $icono, $clase, $ayuda] = ['Pagado', 'fa-circle-check', 'bg-green-100 text-green-800', 'El cliente pagó por adelantado'];
    } elseif ($pedido->pagado_en) {
        [$texto, $icono, $clase, $ayuda] = ['Contra entrega · cobrado', 'fa-hand-holding-dollar', 'bg-sky-100 text-sky-800', 'Se cobró el ' . $pedido->pagado_en->format('d/m/Y H:i')];
    } else {
        [$texto, $icono, $clase, $ayuda] = ['Contra entrega', 'fa-truck', 'bg-yellow-100 text-yellow-800', 'Se cobra al entregar'];
    }
@endphp
@if (!empty($bloque))
    <span class="px-3 py-1 flex items-center justify-center gap-1 text-xs leading-4 font-semibold rounded-lg text-center {{ $clase }}" title="{{ $ayuda }}">
@else
    <span class="px-2 inline-flex items-center gap-1 text-xs leading-5 font-semibold rounded-full whitespace-nowrap {{ $clase }}" title="{{ $ayuda }}">
@endif
    <i class="fas {{ $icono }}"></i> {{ $texto }}
</span>
