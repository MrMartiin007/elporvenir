<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TarifaEnvio extends Model
{
    use HasFactory;

    protected $table = 'tarifas_envios';

    protected $fillable = [
        'nombre',
        'costo',
        'activo',
    ];

    /** Costo de envío vigente para mostrar en la tienda (caché 5 min; 35 si no hay tarifa). Se borra al guardar una tarifa. */
    public static function costoVigente(): float
    {
        return (float) \Illuminate\Support\Facades\Cache::remember('tarifa.envio.aviso', 300, function () {
            try {
                return (float) (static::where('activo', true)->latest()->first()->costo ?? 35);
            } catch (\Throwable $e) {
                return 35.0;
            }
        });
    }
}
