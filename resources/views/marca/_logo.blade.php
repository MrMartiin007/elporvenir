{{-- Logo de la marca: una sola imagen (clic, arrastrar o pegar con Ctrl+V) --}}
@php $logoActual = $marca->foto_marca ? asset('storage/' . $marca->foto_marca) : null; @endphp

<div class="mb-2">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-1">
        <x-input-label for="foto_marca" :value="__('Logo de la Marca')" />
        <button type="button" id="logo-buscar" class="btn btn-sm btn-outline-primary">
            <i class="fas fa-magnifying-glass me-1"></i> Buscar marca en internet
        </button>
    </div>

    <div id="logo-zona" class="border-2 border-dashed border-gray-300 rounded-lg p-2 text-center" role="button" tabindex="0">
        <img id="logo-vista" src="{{ $logoActual }}" alt="Logo" class="mx-auto" style="max-height: 150px; max-width: 100%;"
            @if(!$logoActual) hidden @endif>
        <p id="logo-texto" class="mt-1 mb-0 text-sm text-gray-600">
            Haz clic, arrastra el logo o pégalo con <strong>Ctrl+V</strong>
        </p>
        <button type="button" id="logo-quitar" class="mt-1 text-xs text-red-500" hidden>Quitar imagen nueva</button>
    </div>
    <input type="file" id="foto_marca" name="foto_marca" accept="image/*" hidden>
    <p class="mt-1 text-xs text-gray-500">
        Para usar uno de internet: en Google haz clic derecho sobre la imagen, <strong>Copiar imagen</strong>, vuelve aquí
        y presiona <strong>Ctrl+V</strong>.
    </p>
    <x-input-error :messages="$errors->get('foto_marca')" class="mt-2" />
</div>

<script>
    (function () {
        const zona = document.getElementById('logo-zona');
        const campo = document.getElementById('foto_marca');
        const vista = document.getElementById('logo-vista');
        const quitar = document.getElementById('logo-quitar');
        const actual = @json($logoActual);

        // Siempre queda un solo archivo, reducido a 800 px (PNG conserva el fondo transparente)
        async function usar(archivo) {
            if (!archivo || !archivo.type.startsWith('image/')) return;
            try {
                const imagen = await createImageBitmap(archivo);
                const escala = Math.min(1, 800 / Math.max(imagen.width, imagen.height));
                const lienzo = document.createElement('canvas');
                lienzo.width = Math.round(imagen.width * escala);
                lienzo.height = Math.round(imagen.height * escala);
                lienzo.getContext('2d').drawImage(imagen, 0, 0, lienzo.width, lienzo.height);
                const blob = await new Promise(r => lienzo.toBlob(r, 'image/png'));
                const datos = new DataTransfer();
                datos.items.add(new File([blob], 'logo.png', { type: 'image/png' }));
                campo.files = datos.files;
                vista.src = URL.createObjectURL(blob);
                vista.hidden = false;
                quitar.hidden = false;
            } catch (e) {
                Swal.fire('No se pudo leer la imagen', 'Prueba con otro formato (JPG o PNG).', 'warning');
            }
        }

        const selector = document.createElement('input');
        selector.type = 'file';
        selector.accept = 'image/*';
        selector.addEventListener('change', () => { usar(selector.files[0]); selector.value = ''; });

        zona.addEventListener('click', () => selector.click());
        zona.addEventListener('keydown', e => { if (e.target === zona && (e.key === 'Enter' || e.key === ' ')) { e.preventDefault(); selector.click(); } });
        ['dragenter', 'dragover'].forEach(n => zona.addEventListener(n, e => { e.preventDefault(); zona.classList.add('border-blue-500', 'bg-blue-50'); }));
        ['dragleave', 'drop'].forEach(n => zona.addEventListener(n, e => { e.preventDefault(); zona.classList.remove('border-blue-500', 'bg-blue-50'); }));
        zona.addEventListener('drop', e => usar(e.dataTransfer.files[0]));

        document.addEventListener('paste', e => {
            const imagen = [...(e.clipboardData?.files || [])].find(f => f.type.startsWith('image/'));
            if (!imagen) return; // pegar texto sigue funcionando igual
            e.preventDefault();
            usar(imagen);
        });

        quitar.addEventListener('click', e => {
            e.stopPropagation();
            campo.value = '';
            quitar.hidden = true;
            vista.hidden = !actual;
            vista.src = actual || '';
        });

        document.getElementById('logo-buscar').addEventListener('click', () => {
            const nombre = document.getElementById('nombre_marca').value.trim();
            if (!nombre) {
                Swal.fire('Falta el nombre', 'Escribe primero el nombre de la marca.', 'info');
                return;
            }
            window.open('https://www.google.com/search?udm=2&q=' + encodeURIComponent(nombre + ' logo'), '_blank', 'noopener');
        });
    })();
</script>
