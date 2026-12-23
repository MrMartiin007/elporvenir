<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

/**
 * Redacta la descripción de un producto con la API de Gemini (Google).
 * Solo se envían la marca y el nombre del producto; el texto siempre lo revisa una persona antes de guardar.
 */
class DescripcionProducto
{
    private const URL = 'https://generativelanguage.googleapis.com/v1beta/interactions';

    private const INSTRUCCIONES = <<<'TXT'
Eres redactor de una tienda de cosméticos y belleza en Guatemala. Escribes en español, claro y amable.
Con la marca y el nombre del producto, redacta su descripción para la tienda en línea:
un párrafo corto de presentación, luego "Beneficios:" y "Modo de uso:" como listas con guiones.
Reglas:
- Texto plano. No uses Markdown, asteriscos, almohadillas ni emojis.
- No inventes ingredientes, porcentajes, certificaciones, tonos, medidas ni efectos médicos.
- Si el nombre no dice claramente qué es el producto, escribe solo una presentación breve y general.
- No menciones precios, existencias ni envíos.
- Responde únicamente con la descripción.
TXT;

    public function generar(string $nombre, ?string $marca): string
    {
        $clave = config('services.gemini.key');

        if (!$clave) {
            throw new RuntimeException('Falta la clave de Gemini. Agrega GEMINI_API_KEY en el archivo .env.');
        }

        // Los modelos gratuitos a veces están saturados: si el principal falla, se prueba con el siguiente
        $modelos = array_unique([config('services.gemini.model'), 'gemini-3.6-flash', 'gemini-3.5-flash-lite']);
        $respuesta = null;

        foreach ($modelos as $modelo) {
            try {
                $respuesta = Http::withHeaders(['x-goog-api-key' => $clave])
                    ->acceptJson()
                    ->timeout(30)
                    ->post(self::URL, [
                        'model' => $modelo,
                        'system_instruction' => self::INSTRUCCIONES,
                        'input' => 'Marca: ' . ($marca ?: 'sin marca') . "\nProducto: " . $nombre,
                    ]);
            } catch (\Illuminate\Http\Client\ConnectionException $e) {
                $respuesta = null;
                Log::warning('Gemini no contestó', ['modelo' => $modelo]);
                continue;
            }

            // Solo vale la pena cambiar de modelo si está saturado, sin cupo o no disponible
            if (!in_array($respuesta->status(), [404, 429, 500, 502, 503, 504], true)) {
                break;
            }
            Log::warning('Gemini no disponible', ['modelo' => $modelo, 'estado' => $respuesta->status()]);
        }

        if (!$respuesta) {
            throw new RuntimeException('No se pudo conectar con Gemini. Revisa el internet e intenta de nuevo.');
        }

        if ($respuesta->failed()) {
            Log::warning('Gemini respondió con error', ['estado' => $respuesta->status(), 'cuerpo' => $respuesta->json('error.message')]);

            throw new RuntimeException(match ($respuesta->status()) {
                429 => 'Se alcanzó el límite gratuito de Gemini. Intenta más tarde.',
                400, 401, 403 => 'Gemini rechazó la solicitud. Revisa que la clave GEMINI_API_KEY sea correcta.',
                default => 'Gemini no respondió bien (error ' . $respuesta->status() . '). Intenta de nuevo.',
            });
        }

        // El texto viene repartido en los pasos de tipo "model_output"
        $texto = collect($respuesta->json('steps', []))
            ->where('type', 'model_output')
            ->flatMap(fn ($paso) => $paso['content'] ?? [])
            ->where('type', 'text')
            ->pluck('text')
            ->implode('');

        $texto = trim(str_replace(['**', '__'], '', $texto));

        if ($texto === '') {
            Log::warning('Gemini no devolvió texto', ['respuesta' => $respuesta->json()]);

            throw new RuntimeException('Gemini no devolvió texto. Intenta de nuevo.');
        }

        return $texto;
    }
}
