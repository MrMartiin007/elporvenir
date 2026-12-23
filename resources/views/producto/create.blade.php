<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Crear Producto') }}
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

                    <form class="guardar" action="{{ route('productos.store') }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf

                        <div class="max-w-4xl w-full mx-auto sm:px-4 lg:px-6">
                            @include('producto._fotos')

                            <!-- Inputs agrupados en 2 líneas de 3 elementos cada una -->
                            <div class="space-y-6">
                                <div class="flex flex-col md:flex-row md:justify-between gap-4">
                                    <div class="flex-1 min-w-0">
                                        <x-input-label for="detalle_producto" :value="__('Detalle del Producto')" />
                                        <x-text-input id="detalle_producto" class="block mt-1 w-full" type="text"
                                            name="detalle_producto" :value="old('detalle_producto')" required
                                            autocomplete="detalle_producto" />
                                        <x-input-error :messages="$errors->get('detalle_producto')" class="mt-2" />
                                    </div>

                                    <div class="w-full md:w-1/2">
                                        <x-input-label for="Marca_Producto" :value="__('Marca del Producto')" />
                                        <select name="marcas_id" id="marcas_id" class="form-select">
                                            <option value="">Selecciona una marca</option>
                                            @foreach ($marcas as $marca)
                                                <option value="{{ $marca->id }}" {{ old('marcas_id') == $marca->id ? 'selected' : '' }}>
                                                    {{ $marca->nombre_marca }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <x-input-error :messages="$errors->get('marcas_id')" class="mt-1" />
                                    </div>
                                </div>


                                <!-- Segunda fila: Precio Venta, Precio Docena, Código -->
                                <div class="row mb-3">
                                    <div class="col-md-4">
                                        <label for="precio_costo" class="form-label">Precio Costo</label>
                                        <x-text-input type="number" step="0.01" class="form-control" id="precio_costo"
                                            name="precio_costo" value="{{ old('precio_costo', '0.00') }}" required />
                                        <x-input-error :messages="$errors->get('precio_costo')" class="mt-1" />
                                    </div>
                                    <div class="col-md-4">
                                        <label for="precio_venta" class="form-label">Precio Venta</label>
                                        <x-text-input type="number" step="0.01" class="form-control" id="precio_venta"
                                            name="precio_venta" value="{{ old('precio_venta', '0.00') }}" required />
                                        <x-input-error :messages="$errors->get('precio_venta')" class="mt-1" />
                                    </div>
                                    <div class="col-md-4">
                                        <label for="precio_docena" class="form-label">Precio Docena</label>
                                        <x-text-input type="number" step="0.01" class="form-control" id="precio_docena"
                                            name="precio_docena" value="{{ old('precio_docena', '0.00') }}" required />
                                        <x-input-error :messages="$errors->get('precio_docena')" class="mt-1" />
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <x-input-label for="cantidad" :value="__('Cantidad del Producto a Ingresar *')" />
                                        <x-text-input id="cantidad" name="cantidad" type="number" min="1"
                                            class="mt-1 block w-full" value="{{ old('cantidad') }}" required />
                                        <x-input-error :messages="$errors->get('cantidad')" class="mt-2" />
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <x-input-label for="codigo_producto" :value="__('Código del Producto')" />
                                        <x-text-input id="codigo_producto" class="block mt-1 w-full" type="text"
                                            name="codigo_producto" :value="old('codigo_producto', $codigoPrellenado ?? '')" required
                                            autocomplete="codigo_producto" />
                                        <x-input-error :messages="$errors->get('codigo_producto')" class="mt-2" />
                                    </div>
                                </div>
                                
                                @include('producto._descripcion')

                                @include('producto._codigos_extra')

                                @include('producto._oferta')
                            </div>
                        </div>

                        <!-- Botones -->
                        <div class="flex items-center mt-6 space-x-4">
                            <a href="{{ url()->previous() }}">
                                <button type="button"
                                    class="bg-red-500 hover:bg-red-800 text-white font-bold py-2 px-4 border border-red-700 rounded">
                                    Regresar
                                </button>
                            </a>

                            <button type="submit"
                                class="bg-blue-500 hover:bg-blue-800 text-white font-bold py-2 px-4 border border-blue-700 rounded">
                                Guardar Producto
                            </button>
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

    <script>
        document.querySelectorAll('.guardar').forEach(form => {
            form.addEventListener('submit', function (e) {
                if (!form.checkValidity()) {
                    form.reportValidity();
                    return;
                }
                Swal.fire({
                    title: 'Cargando...',
                    text: 'Por favor espera un momento',
                    allowOutsideClick: false,
                    showConfirmButton: false,
                    didOpen: () => {
                        Swal.showLoading();
                        form.submit();
                    }
                });
            });
        });
    </script>
    <script>
        const formatCurrencyInputs = ['precio_costo', 'precio_venta', 'precio_docena'];

        formatCurrencyInputs.forEach(id => {
            const input = document.getElementById(id);
            if (input) {
                input.value = '0.00';

                input.addEventListener('input', () => {
                    let raw = input.value.replace(/\D/g, ''); // quitar todo lo que no sea número
                    if (raw.length === 0) raw = '0';

                    let formatted = (parseInt(raw) / 100).toFixed(2);
                    input.value = formatted;
                });

                input.addEventListener('blur', () => {
                    if (input.value === '' || isNaN(input.value)) {
                        input.value = '0.00';
                    }
                });
            }
        });
    </script>
    <script>
        const inputCosto = document.getElementById('precio_costo');
        const inputVenta = document.getElementById('precio_venta');
        const inputDocena = document.getElementById('precio_docena');

        function formatCurrency(value) {
            let raw = value.replace(/\D/g, '');
            if (raw.length === 0) raw = '0';
            return (parseInt(raw) / 100).toFixed(2);
        }

        // Formateo y cálculos automáticos desde el precio costo
        inputCosto.addEventListener('input', () => {
            const formatted = formatCurrency(inputCosto.value);
            inputCosto.value = formatted;

            let costoFloat = parseFloat(formatted);

            if (!isNaN(costoFloat)) {
                // Precio venta: 30%
                let venta = (costoFloat * 1.25).toFixed(2);
                inputVenta.value = venta;

                // Precio docena: 15%
                let docena = (costoFloat * 1.15).toFixed(2);
                inputDocena.value = docena;
            }
        });

        inputCosto.addEventListener('blur', () => {
            if (inputCosto.value === '' || isNaN(inputCosto.value)) {
                inputCosto.value = '0.00';
            }
        });

        // Formateo para los otros campos (opcional si quieres mantener el input limpio)
        [inputVenta, inputDocena].forEach(input => {
            input.value = '0.00';

            input.addEventListener('input', () => {
                input.value = formatCurrency(input.value);
            });

            input.addEventListener('blur', () => {
                if (input.value === '' || isNaN(input.value)) {
                    input.value = '0.00';
                }
            });
        });
    </script>



</x-app-layout>