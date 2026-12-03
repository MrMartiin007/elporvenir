<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

/**
 * Ambientación de temporada de la tienda. La plantilla (colores, efectos) está en config/temporadas.php;
 * esta tabla guarda cuál está activa y sus opciones.
 */
class Temporada extends Model
{
    protected $table = 'temporadas';

    protected $fillable = ['clave', 'activo', 'efectos', 'mensaje', 'inicia_en', 'termina_en'];

    protected $casts = [
        'activo' => 'boolean',
        'efectos' => 'boolean',
        'inicia_en' => 'datetime',
        'termina_en' => 'datetime',
    ];

    protected static function booted()
    {
        $olvidar = fn () => Cache::forget('temporada.actual');
        static::saved($olvidar);
        static::deleted($olvidar);
    }

    /** Se muestra ahora mismo: activa y dentro de sus fechas (si las tiene). */
    public function estaVigente(): bool
    {
        return $this->activo
            && (!$this->inicia_en || $this->inicia_en->lte(now()))
            && (!$this->termina_en || $this->termina_en->gte(now()));
    }

    public function plantilla(): ?array
    {
        return config('temporadas.' . $this->clave);
    }

    /** Datos de la temporada vigente para pintarla en la tienda, o null. Se guarda en caché 1 minuto. */
    public static function vigente(): ?array
    {
        $datos = Cache::remember('temporada.actual', 60, function () {
            $t = static::where('activo', true)->orderByDesc('updated_at')->get()
                ->first(fn ($x) => $x->estaVigente());

            return $t && $t->plantilla() ? self::armar($t) : false;
        });

        return $datos ?: null;
    }

    /**
     * Lo que usa la tienda: la vigente, o (solo para el administrador con sesión) la vista previa ?tema=clave.
     */
    public static function paraTienda(?Request $request = null): ?array
    {
        $request ??= request();
        $previa = $request->query('tema');

        if (is_string($previa) && config('temporadas.' . $previa) && auth()->check() && auth()->user()->hasRole('superadmin')) {
            $t = static::where('clave', $previa)->first() ?? new static(['clave' => $previa, 'efectos' => true]);

            return self::armar($t);
        }

        return static::vigente();
    }

    private static function armar(self $t): array
    {
        $p = $t->plantilla();

        return [
            'clave' => $t->clave,
            'nombre' => $p['nombre'],
            'mensaje' => filled($t->mensaje) ? $t->mensaje : $p['mensaje'],
            'vars' => $p['vars'],
            // Con "Efectos animados" apagado solo quedan los colores y el mensaje
            'efectos' => $t->efectos ? ($p['efectos'] ?? []) : [],
            'adornos' => $t->efectos ? ($p['adornos'] ?? []) : [],
            'tira' => $t->efectos ? ($p['tira'] ?? null) : null,
            'logo' => $t->efectos ? ($p['logo'] ?? null) : null,
        ];
    }
}
