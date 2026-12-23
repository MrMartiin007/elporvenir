<?php

namespace App\Services;

use App\Models\Producto;
use App\Models\ProductoFoto;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * Galería de un producto (máximo 5 fotos). La primera es la principal y se guarda en
 * productos.foto_producto, que es la que usan las tarjetas, ventas y pedidos.
 */
class FotosProducto
{
    public const MAXIMO = 5;

    public function __construct(private ImageVariants $variantes)
    {
    }

    /**
     * @param array $orden    Lista final en orden: "e:ruta" (foto que se conserva) o "n:indice" (foto nueva).
     * @param array $archivos Fotos nuevas subidas, por índice.
     */
    public function guardar(Producto $producto, array $orden, array $archivos): void
    {
        $actuales = $producto->rutasDeFotos();
        $finales = [];

        foreach ($orden as $item) {
            [$tipo, $valor] = array_pad(explode(':', (string) $item, 2), 2, '');

            if ($tipo === 'e' && in_array($valor, $actuales, true)) {
                $finales[] = $valor;
            } elseif ($tipo === 'n' && isset($archivos[(int) $valor]) && count($finales) < self::MAXIMO) {
                $ruta = $archivos[(int) $valor]->store('productos', 'public');
                $this->variantes->generate($ruta);
                $finales[] = $ruta;
            }
        }

        $finales = array_slice(array_values(array_unique($finales)), 0, self::MAXIMO);

        DB::transaction(function () use ($producto, $finales) {
            $producto->update(['foto_producto' => $finales[0] ?? '']);
            $producto->fotosExtra()->delete();

            foreach (array_slice($finales, 1) as $i => $ruta) {
                $producto->fotosExtra()->create(['ruta' => $ruta, 'orden' => $i + 1]);
            }
        });

        $producto->unsetRelation('fotosExtra');
        $this->borrarArchivos(array_diff($actuales, $finales));
    }

    /** Borra del disco las fotos que ya ningún producto usa. */
    public function borrarArchivos(array $rutas): void
    {
        foreach ($rutas as $ruta) {
            if (Producto::where('foto_producto', $ruta)->exists() || ProductoFoto::where('ruta', $ruta)->exists()) {
                continue;
            }
            Storage::disk('public')->delete($ruta);
            $this->variantes->delete($ruta);
        }
    }
}
