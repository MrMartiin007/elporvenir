<?php

namespace App\Http\Controllers;

use App\Models\Temporada;
use Illuminate\Http\Request;

/**
 * Apariencia de la tienda: activar o apagar la ambientación de temporada (Navidad, Otoño, etc.).
 */
class AparienciaController extends Controller
{
    public function index()
    {
        $plantillas = config('temporadas');
        $guardadas = Temporada::whereIn('clave', array_keys($plantillas))->get()->keyBy('clave');

        $temporadas = [];
        foreach ($plantillas as $clave => $plantilla) {
            $temporadas[$clave] = [
                'plantilla' => $plantilla,
                'registro' => $guardadas->get($clave),
            ];
        }

        $vigente = Temporada::vigente();

        return view('apariencia.index', compact('temporadas', 'vigente'));
    }

    public function update(Request $request, string $clave)
    {
        abort_unless(config('temporadas.' . $clave), 404);

        $data = $request->validate([
            'mensaje' => 'nullable|string|max:120',
            'inicia_en' => 'nullable|date',
            'termina_en' => 'nullable|date|after_or_equal:inicia_en',
        ]);

        $activar = $request->boolean('activo');

        // Una sola ambientación a la vez: al activar una se apagan las demás.
        if ($activar) {
            Temporada::where('clave', '!=', $clave)->where('activo', true)->get()->each->update(['activo' => false]);
        }

        Temporada::updateOrCreate(['clave' => $clave], [
            'activo' => $activar,
            'efectos' => $request->boolean('efectos'),
            'mensaje' => filled($data['mensaje'] ?? null) ? trim($data['mensaje']) : null,
            'inicia_en' => $data['inicia_en'] ?? null,
            'termina_en' => $data['termina_en'] ?? null,
        ]);

        $nombre = config('temporadas.' . $clave . '.nombre');

        return redirect()->route('apariencia.index')
            ->with('success', $activar ? "Activada: {$nombre}. Ya se ve en la tienda." : "Guardado: {$nombre} está apagada.");
    }

    /** Apaga cualquier ambientación: la tienda vuelve a su apariencia normal. */
    public function apagar()
    {
        Temporada::where('activo', true)->get()->each->update(['activo' => false]);

        return redirect()->route('apariencia.index')->with('success', 'La tienda volvió a su apariencia normal.');
    }
}
