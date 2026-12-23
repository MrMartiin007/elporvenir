<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editar Producto') }}
        </h2>
    </x-slot>

    <div class="py-1">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg bg-div">
                <div class="p-6 text-gray-900">
                    @if (session('bad_status'))
                        <div class="mb-4">
                            <div class="alert alert-warning">
                                {{ session('bad_status') }}
                            </div>
                        </div>
                    @endif

                    <form class="guardar" action="{{ route('productos.update', $producto->id) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PATCH')

                        <div class="max-w-4xl w-full mx-auto sm:px-4 lg:px-6">
                            @include('producto._fotos')

                            <!-- Inputs -->
                            <div class="space-y-6">
                                <div class="flex flex-col md:flex-row md:justify-between gap-4">
                                    <div class="flex-1 min-w-0">
                                        <x-input-label for="detalle_producto" :value="__('Detalle del Producto')" />
                                        <x-text-input id="detalle_producto" class="block mt-1 w-full" type="text"
                                            name="detalle_producto" :value="old('detalle_producto', $producto->detalle_producto)" required />
                                        <x-input-error :messages="$errors->get('detalle_producto')" class="mt-2" />
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <x-input-label for="marcas_id" :value="__('Marca del Producto')" />
                                        <select name="marcas_id" id="marcas_id"
                                            class="select2 block mt-1 w-full h-10 border-gray-300 rounded-md shadow-sm">
                                            <option value="">Selecciona una marca</option>
                                            @foreach ($marcas as $marca)
                                                <option value="{{ $marca->id }}" {{ $producto->marcas_id == $marca->id ? 'selected' : '' }}>
                                                    {{ $marca->nombre_marca }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <x-input-error :messages="$errors->get('marcas_id')" class="mt-2" />
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div class="flex-1 min-w-0">
                                        <x-input-label for="codigo_producto" :value="__('Código del Producto')" />
                                        <x-text-input id="codigo_producto" class="block mt-1 w-full" type="text"
                                            name="codigo_producto" :value="old('codigo_producto', $producto->codigo_producto)" required />
                                        <x-input-error :messages="$errors->get('codigo_producto')" class="mt-2" />
                                    </div>
                                </div>

                                @include('producto._descripcion')

                                @include('producto._codigos_extra')

                                @include('producto._oferta')
                            </div>

                            <div class="flex items-center mt-6 space-x-4">
                                <a href="{{ route('productos.index') }}">
                                    <button type="button"
                                        class="bg-red-500 hover:bg-red-800 text-white font-bold py-2 px-4 border border-red-700 rounded">
                                        Cancelar
                                    </button>
                                </a>

                                <button type="submit"
                                    class="bg-blue-500 hover:bg-blue-800 text-white font-bold py-2 px-4 border border-blue-700 rounded">
                                    Actualizar Producto
                                </button>
                            </div>

                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script>
        $(document).ready(function () {
            $('#marcas_id').select2({
                placeholder: "Selecciona una Marca",
                width: '100%',
                dropdownAutoWidth: true,
            });

            // Ajuste visual del contenedor select2 para que coincida con los inputs
            $('.select2-selection').css({
                'height': '2.5rem',
                'padding': '0.5rem 0.75rem',
                'font-size': '1rem',
                'border-radius': '0.375rem',
                'border': '1px solid #d1d5db',
                'display': 'flex',
                'align-items': 'center'
            });

            $('.select2-selection__rendered').css({
                'line-height': 'normal',
                'font-size': '1rem'
            });

            $('.select2-selection__arrow').css({
                'height': '100%'
            });
        });
    </script>

</x-app-layout>