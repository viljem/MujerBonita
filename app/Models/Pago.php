<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pago extends Model
{
    use HasFactory;

    protected $table = 'pagos';

    protected $fillable = [
        'renta_id',
        'usuario_id',
        'monto',
        'tipo',
        'metodo_pago',
        'referencia',
        'notas',
        'fecha_pago',
    ];

    protected $casts = [
        'monto' => 'decimal:2',
        'fecha_pago' => 'datetime',
    ];

    // Constantes de tipo
    const TIPO_ANTICIPO = 'anticipo';
    const TIPO_LIQUIDACION = 'liquidacion';
    const TIPO_DEPOSITO = 'deposito';
    const TIPO_DEVOLUCION_DEPOSITO = 'devolucion_deposito';

    const TIPOS = [
        self::TIPO_ANTICIPO => 'Anticipo',
        self::TIPO_LIQUIDACION => 'Liquidación',
        self::TIPO_DEPOSITO => 'Depósito',
        self::TIPO_DEVOLUCION_DEPOSITO => 'Devolución de depósito',
    ];

    // Constantes de método de pago
    const METODO_EFECTIVO = 'efectivo';
    const METODO_TARJETA = 'tarjeta';
    const METODO_TRANSFERENCIA = 'transferencia';

    const METODOS_PAGO = [
        self::METODO_EFECTIVO => 'Efectivo',
        self::METODO_TARJETA => 'Tarjeta',
        self::METODO_TRANSFERENCIA => 'Transferencia',
    ];

    // Relaciones
    public function renta(): BelongsTo
    {
        return $this->belongsTo(Renta::class);
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Accessors
    public function getTipoTextoAttribute(): string
    {
        return self::TIPOS[$this->tipo] ?? $this->tipo;
    }

    public function getMetodoPagoTextoAttribute(): string
    {
        return self::METODOS_PAGO[$this->metodo_pago] ?? $this->metodo_pago;
    }

    public function getEsIngresoAttribute(): bool
    {
        return $this->tipo !== self::TIPO_DEVOLUCION_DEPOSITO;
    }

    // Scopes
    public function scopePorTipo($query, $tipo)
    {
        return $query->where('tipo', $tipo);
    }

    public function scopeDelDia($query, $fecha = null)
    {
        $fecha = $fecha ?? today();
        return $query->whereDate('fecha_pago', $fecha);
    }

    public function scopeDelMes($query, $mes = null, $anio = null)
    {
        $mes = $mes ?? now()->month;
        $anio = $anio ?? now()->year;

        return $query->whereMonth('fecha_pago', $mes)
            ->whereYear('fecha_pago', $anio);
    }

    public function scopeIngresos($query)
    {
        return $query->whereIn('tipo', [
            self::TIPO_ANTICIPO,
            self::TIPO_LIQUIDACION,
            self::TIPO_DEPOSITO,
        ]);
    }

    public function scopeEgresos($query)
    {
        return $query->where('tipo', self::TIPO_DEVOLUCION_DEPOSITO);
    }
}
