<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    protected $fillable = [
        'nombre_cliente',
        'telefono_cliente',
        'email_cliente',
        'direccion_cliente',
        'departamento_id',
        'municipio_id',
        'notas_cliente',
        'subtotal',
        'descuento',
        'total',
        'envio',
        'cantidad_productos',
        'estado',
        'numero_pedido',
        'canal',
        'creado_por',
        'forma_pago',
        'pagado_en',
        'pagado_por',
        'reembolsado_en',
        'visto_en',
    ];

    /** Canales de venta. 'web' es la tienda en línea; los demás se cargan a mano desde el panel. */
    public const CANALES = [
        'web' => ['nombre' => 'Web', 'icono' => 'fas fa-globe', 'color' => '#0d6efd'],
        'whatsapp' => ['nombre' => 'WhatsApp', 'icono' => 'fa-brands fa-whatsapp', 'color' => '#25d366'],
        'facebook' => ['nombre' => 'Facebook', 'icono' => 'fa-brands fa-facebook-f', 'color' => '#1877f2'],
        'tiktok' => ['nombre' => 'TikTok', 'icono' => 'fa-brands fa-tiktok', 'color' => '#111111'],
        'instagram' => ['nombre' => 'Instagram', 'icono' => 'fa-brands fa-instagram', 'color' => '#d62976'],
    ];

    /** Solo los canales de redes sociales (los que se registran desde el panel). */
    public static function canalesSociales(): array
    {
        return array_values(array_diff(array_keys(self::CANALES), ['web']));
    }

    public function getCanalInfoAttribute(): array
    {
        return self::CANALES[$this->canal ?? 'web'] ?? self::CANALES['web'];
    }

    public function esWeb(): bool
    {
        return ($this->canal ?? 'web') === 'web';
    }

    public const FORMAS_PAGO = [
        'contra_entrega' => 'Contra entrega',
        'pagado' => 'Pagado',
    ];

    /** Monto de los productos, sin el envío: es lo que se muestra en el listado y se suma en totales. */
    public const SQL_SIN_ENVIO = 'GREATEST(total - IFNULL(envio, 0), 0)';

    public function getTotalSinEnvioAttribute(): float
    {
        return max((float) $this->total - (float) $this->envio, 0);
    }

    /** ¿Ya entró el dinero de este pedido? */
    public function estaPagado(): bool
    {
        return $this->pagado_en !== null;
    }

    /** Pedidos cuyo dinero ya se cobró y no fueron cancelados: son los que cuentan en los reportes. */
    public function scopeCobrados($query)
    {
        return $query->whereNotNull('pagado_en')->where('estado', '!=', 'cancelado');
    }

    /** Contra entrega que todavía no se cobra (dinero por recibir). */
    public function scopePorCobrar($query)
    {
        return $query->where('forma_pago', 'contra_entrega')->whereNull('pagado_en')
            ->whereNotIn('estado', ['cancelado', 'pendiente']);
    }

    /** Contra entrega ya entregado cuyo dinero todavía no deposita la paquetería. */
    public function scopePorDepositar($query)
    {
        return $query->where('forma_pago', 'contra_entrega')->whereNull('pagado_en')->where('estado', 'entregado');
    }

    public function pendienteDeposito(): bool
    {
        return $this->forma_pago === 'contra_entrega' && $this->pagado_en === null && $this->estado === 'entregado';
    }

    /** Registra el cobro (si aún no estaba registrado). */
    public function marcarPagado(?int $usuarioId = null): void
    {
        if ($this->pagado_en === null) {
            $this->pagado_en = now();
            $this->pagado_por = $usuarioId;
            $this->save();
        }
    }

    /** Los pedidos que carga el personal ya se conocen: solo los de la web llegan como "nuevos". */
    protected static function booted(): void
    {
        static::creating(function (Pedido $pedido) {
            if (!$pedido->esWeb()) {
                $pedido->visto_en = now();
            }
        });
    }

    public function esNuevo(): bool
    {
        return $this->esWeb() && $this->visto_en === null && $this->estado !== 'cancelado';
    }

    public function marcarVisto(): void
    {
        if ($this->visto_en === null) {
            $this->forceFill(['visto_en' => now()])->save();
        }
    }

    protected $casts = [
        'visto_en' => 'datetime',
        'pagado_en' => 'datetime',
        'reembolsado_en' => 'datetime',
        'subtotal' => 'decimal:2',
        'descuento' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    public function detalles()
    {
        return $this->hasMany(DetallePedido::class, 'pedidos_id');
    }

    public function departamento()
    {
        return $this->belongsTo(Departamento::class, 'departamento_id');
    }

    public function municipio()
    {
        return $this->belongsTo(Municipio::class, 'municipio_id');
    }

    public function datosEnvio()
    {
        return $this->hasOne(DatosEnvio::class, 'pedidos_id');
    }

    // Generar número de pedido único
    public static function generarNumeroPedido()
    {
        $fecha = now()->format('Ymd');
        $ultimo = self::whereDate('created_at', today())->count() + 1;
        return 'PED-' . $fecha . '-' . str_pad($ultimo, 4, '0', STR_PAD_LEFT);
    }
}
