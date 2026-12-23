<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Pedidos Online') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto sm:px-6 lg:px-8" style="max-width: 1600px;">

            {{-- Pestañas por canal de venta: Web por defecto, luego redes sociales --}}
            @php
                $enCancelados = $canal === 'cancelados';
                $info = \App\Models\Pedido::CANALES[$canal] ?? null;
            @endphp
            <style>
                .canal-tabs { display: flex; gap: .4rem; overflow-x: auto; scrollbar-width: none; padding-bottom: 2px; margin-bottom: 1rem; }
                .canal-tabs::-webkit-scrollbar { display: none; }
                .canal-tab {
                    flex: 0 0 auto; display: inline-flex; align-items: center; gap: .5rem; padding: .55rem 1rem; border-radius: 999px;
                    background: #fff; border: 1px solid #ecdfe5; color: #5c3d42; font-weight: 600; font-size: .92rem; text-decoration: none;
                    transition: all .15s ease; white-space: nowrap;
                }
                .canal-tab:hover { background: #fff3f8; color: #880e4f; }
                .canal-tab.activa { background: var(--c); border-color: var(--c); color: #fff; box-shadow: 0 4px 10px -3px var(--c); }
                .canal-tab .cuenta { background: #dc3545; color: #fff; border-radius: 999px; font-size: .68rem; padding: 1px 7px; line-height: 1.5; }
                .canal-tab.activa .cuenta { background: #fff; color: #111; }
                /* La columna de acciones queda siempre visible, aunque la pantalla sea angosta */
                @media (min-width: 768px) {
                    td.col-acciones, th.col-acciones { position: sticky; right: 0; background: #fff; box-shadow: -8px 0 10px -10px rgba(0, 0, 0, .25); }
                    th.col-acciones { background: #f9fafb; }
                }
            </style>
            <div class="canal-tabs" role="tablist">
                @foreach(\App\Models\Pedido::CANALES as $clave => $c)
                    <a href="{{ route('pedidos.index', ['canal' => $clave]) }}" role="tab"
                        class="canal-tab {{ $canal === $clave ? 'activa' : '' }}" style="--c: {{ $c['color'] }};"
                        @if($canal === $clave) aria-selected="true" @endif>
                        <i class="{{ $c['icono'] }}"></i> {{ $c['nombre'] }}
                        @if(($pendientesPorCanal[$clave] ?? 0) > 0)
                            <span class="cuenta" title="Pedidos pendientes">{{ $pendientesPorCanal[$clave] }}</span>
                        @endif
                    </a>
                @endforeach
                <a href="{{ route('pedidos.index', ['canal' => 'cancelados']) }}" role="tab"
                    class="canal-tab {{ $enCancelados ? 'activa' : '' }}" style="--c: #dc3545;"
                    @if($enCancelados) aria-selected="true" @endif>
                    <i class="fas fa-ban"></i> Cancelados
                    @if($totalCancelados > 0)
                        <span class="cuenta" style="background: #8a7b83; color: #fff;" title="Pedidos cancelados">{{ $totalCancelados }}</span>
                    @endif
                </a>
            </div>

            @if(!$enCancelados && $canal !== 'web')
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3 p-3 bg-white shadow-sm rounded-lg" style="border-left: 4px solid {{ $info['color'] }};">
                    <div class="text-sm text-gray-600">
                        <i class="{{ $info['icono'] }} mr-1" style="color: {{ $info['color'] }};"></i>
                        Pedidos que llegaron por <strong>{{ $info['nombre'] }}</strong>. Los registras tú desde aquí y nacen confirmados (el stock se descuenta al guardarlos).
                    </div>
                    <a href="{{ route('pedidos.create', ['canal' => $canal]) }}" class="btn text-white" style="background-color: {{ $info['color'] }};">
                        <i class="fas fa-plus"></i> Nuevo pedido de {{ $info['nombre'] }}
                    </a>
                </div>
            @endif
            {{-- En Cancelados solo interesa lo que hay que devolver --}}
            @if($enCancelados)
            <div class="bg-white shadow-sm sm:rounded-lg p-4 mb-4 flex items-center gap-3" style="border-left: 4px solid #7e22ce;">
                <i class="fas fa-rotate-left text-purple-700 text-xl"></i>
                <div>
                    <div class="text-xs uppercase tracking-wide text-gray-500 font-semibold">Reembolsado (ya estaban pagados)</div>
                    <div class="text-lg font-bold text-gray-900">Q. {{ number_format($resumen['reembolsado'], 2) }}
                        <span class="text-xs font-normal text-gray-500">· {{ $resumen['cant_reembolsado'] }} {{ $resumen['cant_reembolsado'] === 1 ? 'pedido' : 'pedidos' }}</span>
                    </div>
                </div>
            </div>
            @else
            {{-- Dinero según los filtros activos (los cancelados no suman) --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-4">
                <div class="bg-white shadow-sm sm:rounded-lg p-4 flex items-center gap-3" style="border-left: 4px solid #198754;">
                    <i class="fas fa-circle-check text-green-600 text-xl"></i>
                    <div>
                        <div class="text-xs uppercase tracking-wide text-gray-500 font-semibold">Cobrado</div>
                        <div class="text-lg font-bold text-gray-900">Q. {{ number_format($resumen['cobrado'], 2) }}</div>
                    </div>
                </div>
                <div class="bg-white shadow-sm sm:rounded-lg p-4 flex items-center gap-3" style="border-left: 4px solid #e0a100;">
                    <i class="fas fa-truck text-yellow-600 text-xl"></i>
                    <div>
                        <div class="text-xs uppercase tracking-wide text-gray-500 font-semibold">Por cobrar (contra entrega)</div>
                        <div class="text-lg font-bold text-gray-900">Q. {{ number_format($resumen['por_cobrar'], 2) }}
                            <span class="text-xs font-normal text-gray-500">· {{ $resumen['cant_por_cobrar'] }} {{ $resumen['cant_por_cobrar'] === 1 ? 'pedido' : 'pedidos' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            @endif

            {{-- Filtros y Búsqueda --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 bg-white border-b border-gray-200">
                    <form method="GET" action="{{ route('pedidos.index') }}" class="flex flex-col sm:flex-row sm:flex-wrap gap-3 sm:gap-4 sm:items-end">
                        <input type="hidden" name="canal" value="{{ $canal }}">
                        @unless($enCancelados)
                        <div class="w-full sm:w-auto">
                            <label for="estado" class="block text-sm font-medium text-gray-700">Estado</label>
                            <select name="estado" id="estado" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                <option value="">Todos</option>
                                <option value="pendiente" {{ request('estado') == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                                <option value="confirmado" {{ request('estado') == 'confirmado' ? 'selected' : '' }}>Confirmado</option>
                                <option value="en_proceso" {{ request('estado') == 'en_proceso' ? 'selected' : '' }}>En proceso</option>
                                <option value="enviado" {{ request('estado') == 'enviado' ? 'selected' : '' }}>Enviado</option>
                                <option value="entregado" {{ request('estado') == 'entregado' ? 'selected' : '' }}>Entregado</option>
                            </select>
                        </div>
                        @endunless
                        <div class="w-full sm:w-auto">
                            <label for="pago" class="block text-sm font-medium text-gray-700">Pago</label>
                            <select name="pago" id="pago" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                <option value="">Todos</option>
                                <option value="pagado" {{ request('pago') == 'pagado' ? 'selected' : '' }}>Pagado (por adelantado)</option>
                                <option value="contra_entrega" {{ request('pago') == 'contra_entrega' ? 'selected' : '' }}>Contra entrega</option>
                                <option value="por_cobrar" {{ request('pago') == 'por_cobrar' ? 'selected' : '' }}>Por cobrar</option>
                                <option value="deposito" {{ request('pago') == 'deposito' ? 'selected' : '' }}>Pendiente de depósito</option>
                                <option value="reembolsado" {{ request('pago') == 'reembolsado' ? 'selected' : '' }}>Reembolsado</option>
                            </select>
                        </div>

                        <div class="flex-grow w-full sm:w-auto">
                            <label for="search" class="block text-sm font-medium text-gray-700">Buscar</label>
                            <input type="text" name="search" id="search" value="{{ request('search') }}" 
                                   placeholder="Nombre cliente o Número pedido..." 
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                        </div>

                        <div class="flex gap-2 w-full sm:w-auto"><button type="submit" class="flex-1 sm:flex-none inline-flex items-center justify-center px-4 py-2 rounded-lg font-semibold text-sm text-white hover:opacity-90 transition" style="background-color:#d63384;"><i class="fas fa-filter mr-2"></i>
                            Filtrar
                        </button>
                        
                        <a href="{{ route('pedidos.index', ['canal' => $canal]) }}" class="flex-1 sm:flex-none inline-flex items-center justify-center px-4 py-2 bg-white border border-gray-300 rounded-lg font-semibold text-sm text-gray-700 shadow-sm hover:bg-gray-50 transition">
                            Limpiar
                        </a></div>
                    </form>
                </div>
            </div>

            {{-- Tabla de Pedidos --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200 overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Pedido #
                                </th>
                                <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Fecha
                                </th>
                                <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Cliente
                                </th>
                                <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Estado
                                </th>
                                <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Pago
                                </th>
                                <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Total
                                </th>
                                <th scope="col" class="col-acciones pl-4 pr-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Acciones
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($pedidos as $pedido)
                            <tr>
                                <td class="px-4 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    @if($pedido->esNuevo())
                                        <span class="inline-block w-2.5 h-2.5 mr-1 rounded-full bg-blue-600" title="Pedido nuevo, sin abrir"></span>
                                    @endif
                                    {{ $pedido->numero_pedido }}
                                    @if($pedido->esNuevo())
                                        <span class="ml-1 px-2 rounded-full text-xs font-bold text-white bg-blue-600">Nuevo</span>
                                    @endif
                                    @if($pedido->datosEnvio?->numero_guia)
                                        <div class="mt-1 text-xs font-normal text-gray-500" title="Número de guía del envío">
                                            <i class="fas fa-truck mr-1"></i>Envío: <span class="font-mono font-semibold text-gray-700">{{ $pedido->datosEnvio->numero_guia }}</span>
                                        </div>
                                    @endif
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $pedido->created_at->format('d/m/Y H:i') }}
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <div class="text-sm font-medium text-gray-900">{{ $pedido->nombre_cliente }}</div>
                                    <div class="text-sm text-gray-500">{{ $pedido->telefono_cliente }}</div>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap">
                                    @php
                                        $colores = [
                                            'pendiente' => 'bg-yellow-100 text-yellow-800',
                                            'confirmado' => 'bg-blue-100 text-blue-800',
                                            'en_proceso' => 'bg-indigo-100 text-indigo-800',
                                            'enviado' => 'bg-purple-100 text-purple-800',
                                            'entregado' => 'bg-green-100 text-green-800',
                                            'cancelado' => 'bg-red-100 text-red-800',
                                        ];
                                        $clase = $colores[$pedido->estado] ?? 'bg-gray-100 text-gray-800';
                                    @endphp
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $clase }}">
                                        {{ ucfirst(str_replace('_', ' ', $pedido->estado)) }}
                                    </span>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap">
                                    @include('pedidos.partials.pago-badge', ['pedido' => $pedido])
                                    @if($enCancelados)
                                        <div class="mt-1 text-xs text-gray-500" title="Canal por el que llegó">
                                            <i class="{{ $pedido->canal_info['icono'] }} mr-1" style="color: {{ $pedido->canal_info['color'] }};"></i>{{ $pedido->canal_info['nombre'] }}
                                        </div>
                                    @endif
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">
                                    Q. {{ number_format($pedido->total_sin_envio, 2) }}
                                </td>
                                <td class="col-acciones pl-4 pr-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                                    <a href="{{ route('pedidos.show', $pedido->id) }}" class="text-indigo-600 hover:text-indigo-900 bg-indigo-50 hover:bg-indigo-100 px-3 py-1 rounded-md transition duration-150 ease-in-out">
                                        <i class="fas fa-eye mr-1"></i> Ver
                                    </a>
                                    {{-- Rastreo en Cargo Expreso con la guía del pedido --}}
                                    @if($pedido->datosEnvio?->numero_guia)
                                        <a href="https://cargoexpreso.com/tracking/?guia={{ rawurlencode(trim($pedido->datosEnvio->numero_guia)) }}#resultado"
                                            target="_blank" rel="noopener noreferrer"
                                            class="inline-block ml-1 px-3 py-1 rounded-md bg-green-50 hover:bg-green-100 text-green-700 hover:text-green-900 transition duration-150 ease-in-out"
                                            title="Rastrear envío {{ $pedido->datosEnvio->numero_guia }}" aria-label="Rastrear envío">
                                            <i class="fas fa-truck"></i>
                                        </a>
                                    @else
                                        <span class="inline-block ml-1 px-3 py-1 rounded-md bg-gray-50 text-gray-300 cursor-not-allowed" title="Sin número de guía todavía">
                                            <i class="fas fa-truck"></i>
                                        </span>
                                    @endif
                                    @if($pedido->pendienteDeposito())
                                        <form action="{{ route('pedidos.pago', $pedido->id) }}" method="POST" class="block mt-1 form-deposito"
                                            data-mensaje="Pedido {{ $pedido->numero_pedido }} por Q. {{ number_format($pedido->total_sin_envio, 2) }}. Contará en los reportes y no se puede deshacer.">
                                            @csrf
                                            <input type="hidden" name="accion" value="depositar">
                                            <button type="submit" class="px-2 py-1 rounded-md text-xs bg-orange-500 hover:bg-orange-600 text-white transition duration-150 ease-in-out" title="Confirmar que ya te depositaron">
                                                <i class="fas fa-check mr-1"></i>Depositado
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="px-4 py-4 whitespace-nowrap text-sm text-gray-500 text-center">
                                    No se encontraron pedidos{{ $enCancelados ? ' cancelados' : ($canal !== 'web' ? ' de ' . $info['nombre'] : '') }}.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                    
                    <div class="mt-4">
                        {{ $pedidos->withQueryString()->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        document.querySelectorAll('.form-deposito').forEach(function (form) {
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                if (!window.Swal) {
                    if (confirm('¿Ya te depositaron? ' + form.dataset.mensaje)) form.submit();
                    return;
                }
                Swal.fire({
                    title: '¿Ya te depositaron?', text: form.dataset.mensaje, icon: 'question', showCancelButton: true,
                    confirmButtonText: 'Sí, confirmar depósito', cancelButtonText: 'Cancelar', confirmButtonColor: '#d63384'
                }).then(function (r) { if (r.isConfirmed) form.submit(); });
            });
        });
    </script>
</x-app-layout>