{{-- Descripción del producto: se puede escribir a mano o pedir un borrador a la IA --}}
<div>
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
        <x-input-label for="descripcion" :value="__('Descripción')" />
        <button type="button" id="btn-generar-descripcion" class="btn btn-sm text-white" style="background-color: #d63384;">
            <i class="fas fa-wand-magic-sparkles me-1"></i> Generar con IA
        </button>
    </div>
    <textarea id="descripcion" name="descripcion" rows="14" maxlength="10000"
        class="block mt-1 w-full border-gray-300 rounded-md shadow-sm" style="resize: vertical; min-height: 18rem;"
        placeholder="Beneficios, modo de uso, contenido, tonos...">{{ old('descripcion', $producto->descripcion) }}</textarea>
    <p class="mt-1 text-xs text-gray-500">
        Revisa el texto antes de guardar: la IA puede equivocarse.
        <span id="descripcion-contador" class="float-end"></span>
    </p>
    <x-input-error :messages="$errors->get('descripcion')" class="mt-2" />
</div>

<script>
    (function () {
        const caja = document.getElementById('descripcion');
        const boton = document.getElementById('btn-generar-descripcion');
        const contador = document.getElementById('descripcion-contador');
        const contar = () => contador.textContent = caja.value.length + ' / 10000';
        caja.addEventListener('input', contar);
        contar();

        boton.addEventListener('click', async () => {
            const nombre = document.getElementById('detalle_producto').value.trim();
            const marca = document.getElementById('marcas_id').value;

            if (!nombre) {
                Swal.fire('Falta el nombre', 'Escribe primero el detalle del producto.', 'info');
                return;
            }
            if (caja.value.trim()) {
                const r = await Swal.fire({
                    title: '¿Reemplazar la descripción?', text: 'El texto actual se cambiará por el nuevo.',
                    icon: 'question', showCancelButton: true, confirmButtonText: 'Sí, reemplazar', cancelButtonText: 'Cancelar'
                });
                if (!r.isConfirmed) return;
            }

            const original = boton.innerHTML;
            boton.disabled = true;
            boton.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Generando...';

            try {
                const respuesta = await fetch(@json(route('productos.descripcion')), {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': @json(csrf_token()) },
                    body: JSON.stringify({ detalle_producto: nombre, marcas_id: marca || null })
                });
                const datos = await respuesta.json().catch(() => ({}));
                if (!respuesta.ok) throw new Error(datos.message || 'No se pudo generar la descripción.');
                caja.value = datos.descripcion;
                contar();
            } catch (e) {
                Swal.fire('No se pudo generar', e.message, 'warning');
            } finally {
                boton.disabled = false;
                boton.innerHTML = original;
            }
        });
    })();
</script>
