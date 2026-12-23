<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editar Marca') }}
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

                    <form class="guardar" action="{{ route('marcas.update', $marca->id) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PATCH')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <x-input-label for="nombre_marca" :value="__('Nombre de la Marca')" />
                                <x-text-input id="nombre_marca" class="block mt-1 w-full" type="text"
                                    name="nombre_marca" :value="old('nombre_marca', $marca->nombre_marca)" required
                                    autocomplete="nombre_marca" placeholder="Ingrese el nombre de la marca" />
                                <x-input-error :messages="$errors->get('nombre_marca')" class="mt-2" />
                            </div>

                            @include('marca._logo')

                            <div class="flex items-center mt-6 space-x-4">
                                <a href="{{ route('marcas.index') }}">
                                    <button type="button"
                                        class="bg-red-500 hover:bg-red-800 text-white font-bold py-2 px-4 border border-red-700 rounded">
                                        Regresar
                                    </button>
                                </a>

                                <button type="submit"
                                    class="bg-blue-500 hover:bg-blue-800 text-white font-bold py-2 px-4 border border-blue-700 rounded">
                                    Actualizar Marca
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.querySelectorAll('.guardar').forEach(form => {
            form.addEventListener('submit', function (e) {
                if (!form.checkValidity()) {
                    form.reportValidity();
                    return;
                }
                let timerInterval;
                Swal.fire({
                    title: 'Actualizando...',
                    text: 'Por favor espera un momento',
                    allowOutsideClick: false,
                    showConfirmButton: false,
                    didOpen: () => {
                        Swal.showLoading();
                        form.submit();
                    }
                }).then((result) => {
                    if (result.dismiss === Swal.DismissReason.timer) {
                        console.log("I was closed by the timer");
                    }
                });
            });
        });
    </script>
</x-app-layout>