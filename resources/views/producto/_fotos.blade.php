{{-- Galería del producto: hasta 5 fotos; la primera es la principal --}}
@php
    $actuales = collect($producto->exists ? $producto->rutasDeFotos() : [])
        ->map(fn ($ruta) => ['ref' => $ruta, 'url' => asset('storage/' . $ruta)])->values();
@endphp

<div class="mb-3" id="galeria">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-1">
        <x-input-label :value="__('Fotos del Producto (máximo 5)')" />
        <button type="button" id="galeria-buscar" class="btn btn-sm btn-outline-primary">
            <i class="fas fa-magnifying-glass me-1"></i> Buscar imágenes en internet
        </button>
    </div>

    <div id="galeria-zona" class="border-2 border-dashed border-gray-300 rounded-lg p-2">
        <div id="galeria-lista" class="galeria-lista"></div>
    </div>
    <p class="mt-1 text-xs text-gray-500">
        Para usar una foto de internet: en Google haz clic derecho sobre ella, <strong>Copiar imagen</strong>, vuelve aquí y
        presiona <strong>Ctrl+V</strong>. También puedes usar <strong>Agregar</strong> o arrastrar archivos. La primera foto es la principal; usa la estrella para cambiarla.
    </p>

    <input type="hidden" name="fotos_gestion" value="1">
    <input type="file" id="galeria-archivos" name="fotos[]" accept="image/*" multiple hidden>
    <div id="galeria-orden"></div>
    <x-input-error :messages="collect($errors->get('fotos'))->merge(collect($errors->get('fotos.*'))->flatten())->all()" class="mt-2" />
</div>

<style>
    .galeria-lista { display: flex; flex-wrap: wrap; gap: .6rem; }
    .galeria-item, .galeria-agregar { width: 120px; height: 120px; border-radius: .5rem; position: relative; }
    .galeria-item { border: 1px solid #e5e7eb; background: #fff; }
    .galeria-item img { width: 100%; height: 100%; object-fit: contain; border-radius: .5rem; }
    .galeria-item.principal { border: 2px solid #d63384; }
    .galeria-item button { position: absolute; top: 4px; width: 26px; height: 26px; border: 0; border-radius: 50%; color: #fff; font-size: .75rem; }
    .galeria-quitar { right: 4px; background: #dc3545; }
    .galeria-estrella { left: 4px; background: rgba(0, 0, 0, .55); }
    .galeria-etiqueta { position: absolute; bottom: 4px; left: 4px; right: 4px; background: #d63384; color: #fff; font-size: .68rem; text-align: center; border-radius: 4px; }
    .galeria-agregar { border: 2px dashed #d1d5db; background: #fafafa; color: #6b7280; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: .25rem; font-size: .8rem; }
    #galeria-zona.arrastrando { border-color: #d63384; background: #fff3f8; }
</style>

<script>
    (function () {
        const MAXIMO = 5;
        const lista = document.getElementById('galeria-lista');
        const zona = document.getElementById('galeria-zona');
        const entrada = document.getElementById('galeria-archivos');
        const orden = document.getElementById('galeria-orden');
        const selector = document.createElement('input');
        selector.type = 'file';
        selector.accept = 'image/*';
        selector.multiple = true;

        let fotos = @json($actuales);

        // Reduce las fotos grandes (las pegadas suelen pesar mucho) a 1600 px en JPG
        async function preparar(archivo) {
            const imagen = await createImageBitmap(archivo);
            const escala = Math.min(1, 1600 / Math.max(imagen.width, imagen.height));
            const lienzo = document.createElement('canvas');
            lienzo.width = Math.round(imagen.width * escala);
            lienzo.height = Math.round(imagen.height * escala);
            const ctx = lienzo.getContext('2d');
            ctx.fillStyle = '#fff';
            ctx.fillRect(0, 0, lienzo.width, lienzo.height);
            ctx.drawImage(imagen, 0, 0, lienzo.width, lienzo.height);
            const blob = await new Promise(r => lienzo.toBlob(r, 'image/jpeg', 0.88));
            return new File([blob], 'foto-' + Date.now() + '-' + Math.random().toString(36).slice(2, 7) + '.jpg', { type: 'image/jpeg' });
        }

        async function agregar(archivos) {
            let sobran = false;
            for (const archivo of archivos) {
                if (!archivo.type.startsWith('image/')) continue;
                if (fotos.length >= MAXIMO) { sobran = true; break; }
                try {
                    const lista_ = await preparar(archivo);
                    if (fotos.length >= MAXIMO) { sobran = true; break; }
                    fotos.push({ file: lista_, url: URL.createObjectURL(lista_) });
                } catch (e) {
                    Swal.fire('No se pudo leer la imagen', 'Prueba con otro formato (JPG o PNG).', 'warning');
                }
            }
            if (sobran) Swal.fire('Máximo 5 fotos', 'Quita una para agregar otra.', 'info');
            pintar();
        }

        function boton(clase, icono, titulo, accion) {
            const b = document.createElement('button');
            b.type = 'button';
            b.className = clase;
            b.title = titulo;
            b.setAttribute('aria-label', titulo);
            b.innerHTML = '<i class="fas ' + icono + '"></i>';
            b.addEventListener('click', accion);
            return b;
        }

        function pintar() {
            lista.innerHTML = '';
            orden.innerHTML = '';
            const archivos = new DataTransfer();

            fotos.forEach((foto, i) => {
                const item = document.createElement('div');
                item.className = 'galeria-item' + (i === 0 ? ' principal' : '');
                const img = document.createElement('img');
                img.src = foto.url;
                img.alt = 'Foto ' + (i + 1);
                item.appendChild(img);
                item.appendChild(boton('galeria-quitar', 'fa-xmark', 'Quitar', () => { fotos.splice(i, 1); pintar(); }));
                if (i === 0) {
                    item.insertAdjacentHTML('beforeend', '<span class="galeria-etiqueta">Principal</span>');
                } else {
                    item.appendChild(boton('galeria-estrella', 'fa-star', 'Usar como principal', () => { fotos.unshift(fotos.splice(i, 1)[0]); pintar(); }));
                }
                lista.appendChild(item);

                const campo = document.createElement('input');
                campo.type = 'hidden';
                campo.name = 'fotos_orden[]';
                if (foto.file) {
                    campo.value = 'n:' + archivos.items.length;
                    archivos.items.add(foto.file);
                } else {
                    campo.value = 'e:' + foto.ref;
                }
                orden.appendChild(campo);
            });

            entrada.files = archivos.files;

            if (fotos.length < MAXIMO) {
                const mas = document.createElement('button');
                mas.type = 'button';
                mas.className = 'galeria-agregar';
                mas.innerHTML = '<i class="fas fa-plus"></i><span>Agregar (' + fotos.length + '/' + MAXIMO + ')</span>';
                mas.addEventListener('click', () => selector.click());
                lista.appendChild(mas);
            }
        }

        selector.addEventListener('change', async () => { await agregar([...selector.files]); selector.value = ''; });

        ['dragenter', 'dragover'].forEach(n => zona.addEventListener(n, e => { e.preventDefault(); zona.classList.add('arrastrando'); }));
        ['dragleave', 'drop'].forEach(n => zona.addEventListener(n, e => { e.preventDefault(); zona.classList.remove('arrastrando'); }));
        zona.addEventListener('drop', e => agregar([...e.dataTransfer.files]));

        document.addEventListener('paste', e => {
            const imagenes = [...(e.clipboardData?.files || [])].filter(f => f.type.startsWith('image/'));
            if (!imagenes.length) return; // pegar texto sigue funcionando igual
            e.preventDefault();
            agregar(imagenes);
        });

        document.getElementById('galeria-buscar').addEventListener('click', () => {
            const nombre = document.getElementById('detalle_producto').value.trim();
            const select = document.getElementById('marcas_id');
            const marca = select.value ? select.options[select.selectedIndex].text.trim() : '';
            if (!nombre) {
                Swal.fire('Falta el nombre', 'Escribe primero el detalle del producto.', 'info');
                return;
            }
            window.open('https://www.google.com/search?udm=2&q=' + encodeURIComponent((marca + ' ' + nombre).trim()), '_blank', 'noopener');
        });

        pintar();
    })();
</script>
