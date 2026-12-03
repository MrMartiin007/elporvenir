<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Apariencia de la tienda') }}
        </h2>
    </x-slot>

    @if (session('success'))
        <script>Swal.fire(@json(session('success')), '', 'success');</script>
    @endif

    <div class="py-1">
        <div class="container-fluid">
            <div class="bg-white shadow-sm sm:rounded-lg mb-4 p-4">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div>
                        <h3 class="h5 mb-1">Ambientación de temporada</h3>
                        <p class="text-muted mb-0 small">
                            Activa una temporada y la tienda se ambienta sola: colores, efectos y un mensaje en la barra superior.
                            Solo puede haber una activa a la vez. Los cambios se ven en la tienda en menos de un minuto.
                        </p>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        @if($vigente)
                            <span class="badge bg-success fs-6">Ahora: {{ $vigente['nombre'] }}</span>
                            <form action="{{ route('apariencia.apagar') }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-outline-secondary btn-sm">Apagar y volver a lo normal</button>
                            </form>
                        @else
                            <span class="badge bg-secondary fs-6">Ahora: apariencia normal</span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="row g-4">
                @foreach($temporadas as $clave => $t)
                    @php
                        $p = $t['plantilla'];
                        $r = $t['registro'];
                        $enVigor = $vigente && $vigente['clave'] === $clave;
                        $programada = $r && $r->activo && !$r->estaVigente();
                    @endphp
                    <div class="col-12 col-md-6 col-xl-4">
                        <div class="bg-white shadow-sm sm:rounded-lg h-100 border {{ $enVigor ? 'border-success border-2' : '' }}">
                            <div class="p-4">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div class="d-flex align-items-center gap-2">
                                        <span style="font-size:2rem; line-height:1;">{{ $p['emoji'] }}</span>
                                        <h4 class="h5 mb-0">{{ $p['nombre'] }}</h4>
                                    </div>
                                    @if($enVigor)
                                        <span class="badge bg-success">En la tienda</span>
                                    @elseif($programada)
                                        <span class="badge bg-warning text-dark">Programada</span>
                                    @else
                                        <span class="badge bg-light text-muted border">Apagada</span>
                                    @endif
                                </div>

                                <p class="text-muted small mb-3">{{ $p['descripcion'] }}</p>

                                <div class="d-flex gap-1 mb-3">
                                    @foreach($p['preview'] as $color)
                                        <span style="width:34px; height:22px; border-radius:6px; background: {{ $color }}; border: 1px solid #0001;"></span>
                                    @endforeach
                                </div>

                                <form action="{{ route('apariencia.update', $clave) }}" method="POST" class="guardar-tema">
                                    @csrf
                                    @method('PUT')

                                    <div class="p-3 mb-3 rounded border" style="background:#f8f9fa;">
                                        <label class="flex items-center gap-2 cursor-pointer m-0">
                                            <input type="checkbox" name="activo" value="1" class="rounded border-gray-300"
                                                @checked(old('activo', $r?->activo))>
                                            <span class="text-sm font-semibold text-gray-700">Activar esta temporada</span>
                                        </label>
                                        <label class="flex items-center gap-2 cursor-pointer m-0 mt-2">
                                            <input type="checkbox" name="efectos" value="1" class="rounded border-gray-300"
                                                @checked(old('efectos', $r?->efectos ?? true))>
                                            <span class="text-sm text-gray-700">Efectos y adornos animados</span>
                                        </label>
                                    </div>

                                    <x-input-label :for="'mensaje-'.$clave" value="Mensaje en la barra superior" />
                                    <x-text-input :id="'mensaje-'.$clave" class="block mt-1 w-full" type="text" name="mensaje" maxlength="120"
                                        :value="old('mensaje', $r?->mensaje)" :placeholder="$p['mensaje']" />

                                    <div class="row g-2 mt-1">
                                        <div class="col-6">
                                            <x-input-label :for="'inicia-'.$clave" value="Desde (opcional)" />
                                            <x-text-input :id="'inicia-'.$clave" class="block mt-1 w-full" type="datetime-local" name="inicia_en"
                                                :value="old('inicia_en', $r?->inicia_en?->format('Y-m-d\TH:i'))" />
                                        </div>
                                        <div class="col-6">
                                            <x-input-label :for="'termina-'.$clave" value="Hasta (opcional)" />
                                            <x-text-input :id="'termina-'.$clave" class="block mt-1 w-full" type="datetime-local" name="termina_en"
                                                :value="old('termina_en', $r?->termina_en?->format('Y-m-d\TH:i'))" />
                                        </div>
                                    </div>
                                    <p class="mt-1 text-xs text-gray-500">Con fechas, se prende y se apaga sola (por ejemplo, Navidad del 1 de diciembre al 6 de enero).</p>
                                    @if($errors->any() && old('_clave') === $clave)
                                        <x-input-error :messages="$errors->all()" class="mt-2" />
                                    @endif
                                    <input type="hidden" name="_clave" value="{{ $clave }}">

                                    <div class="flex items-center justify-between mt-4 gap-2">
                                        <a href="{{ url('/') }}?tema={{ $clave }}" target="_blank" rel="noopener"
                                            class="text-sm text-blue-600 hover:text-blue-800">
                                            <i class="fas fa-eye me-1"></i> Ver cómo queda
                                        </a>
                                        <button type="submit"
                                            class="bg-blue-500 hover:bg-blue-800 text-white font-bold py-2 px-4 border border-blue-700 rounded">
                                            Guardar
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>
