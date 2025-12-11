<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class Renta extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'rentas';

    protected $fillable = [
        'folio',
        'cliente_id',
        'vestido_id',
        'usuario_id',
        'fecha_evento',
        'fecha_entrega',
        'fecha_devolucion_esperada',
        'fecha_devolucion_real',
        'precio_renta',
        'deposito',
        'descuento',
        'cargo_extra',
        'motivo_cargo_extra',
        'total',
        'estado',
        'medidas_cliente',
        'ajustes_requeridos',
        'condicion_entrega',
        'condicion_devolucion',
        'notas',
    ];

    protected $casts = [
        'fecha_evento' => 'date',
        'fecha_entrega' => 'datetime',
        'fecha_devolucion_esperada' => 'datetime',
        'fecha_devolucion_real' => 'datetime',
        'precio_renta' => 'decimal:2',
        'deposito' => 'decimal:2',
        'descuento' => 'decimal:2',
        'cargo_extra' => 'decimal:2',
        'total' => 'decimal:2',
        'medidas_cliente' => 'array',
    ];

    // Constantes de estado
    const ESTADO_RESERVADA = 'reservada';
    const ESTADO_CONFIRMADA = 'confirmada';
    const ESTADO_ENTREGADA = 'entregada';
    const ESTADO_DEVUELTA = 'devuelta';
    const ESTADO_CANCELADA = 'cancelada';
    const ESTADO_VENCIDA = 'vencida';

    const ESTADOS = [
        self::ESTADO_RESERVADA => 'Reservada',
        self::ESTADO_CONFIRMADA => 'Confirmada',
        self::ESTADO_ENTREGADA => 'Entregada',
        self::ESTADO_DEVUELTA => 'Devuelta',
        self::ESTADO_CANCELADA => 'Cancelada',
        self::ESTADO_VENCIDA => 'Vencida',
    ];

    // Boot
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($renta) {
            if (empty($renta->folio)) {
                $renta->folio = self::generarFolio();
            }
            if (empty($renta->total)) {
                $renta->calcularTotal();
            }
        });

        static::updating(function ($renta) {
            if ($renta->isDirty(['precio_renta', 'deposito', 'descuento', 'cargo_extra'])) {
                $renta->calcularTotal();
            }
        });
    }

    // Relaciones
    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }

    public function vestido(): BelongsTo
    {
        return $this->belongsTo(Vestido::class);
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function pagos(): HasMany
    {
        return $this->hasMany(Pago::class);
    }

    public function mantenimientos(): HasMany
    {
        return $this->hasMany(Mantenimiento::class);
    }

    public function accesorios(): BelongsToMany
    {
        return $this->belongsToMany(Accesorio::class, 'renta_accesorios')
            ->withPivot(['precio', 'incluido'])
            ->withTimestamps();
    }

    // Accessors
    public function getEstadoTextoAttribute(): string
    {
        return self::ESTADOS[$this->estado] ?? $this->estado;
    }

    public function getDiasRentaAttribute(): int
    {
        return $this->fecha_entrega->diffInDays($this->fecha_devolucion_esperada);
    }

    public function getDiasRetrasoAttribute(): int
    {
        if (!$this->fecha_devolucion_real || $this->fecha_devolucion_real <= $this->fecha_devolucion_esperada) {
            return 0;
        }
        return $this->fecha_devolucion_esperada->diffInDays($this->fecha_devolucion_real);
    }

    public function getEstaVencidaAttribute(): bool
    {
        return $this->estado === self::ESTADO_ENTREGADA
            && $this->fecha_devolucion_esperada < now();
    }

    public function getTotalPagadoAttribute(): float
    {
        return $this->pagos()
            ->whereIn('tipo', ['anticipo', 'liquidacion', 'deposito'])
            ->sum('monto');
    }

    public function getSaldoPendienteAttribute(): float
    {
        $totalConDeposito = $this->total + $this->deposito;
        return max(0, $totalConDeposito - $this->total_pagado);
    }

    public function getDepositoPagadoAttribute(): float
    {
        return $this->pagos()->where('tipo', 'deposito')->sum('monto');
    }

    // Scopes
    public function scopePorEstado($query, $estado)
    {
        return $query->where('estado', $estado);
    }

    public function scopeActivas($query)
    {
        return $query->whereIn('estado', [
            self::ESTADO_RESERVADA,
            self::ESTADO_CONFIRMADA,
            self::ESTADO_ENTREGADA,
        ]);
    }

    public function scopeVencidas($query)
    {
        return $query->where('estado', self::ESTADO_ENTREGADA)
            ->where('fecha_devolucion_esperada', '<', now());
    }

    public function scopeDelMes($query, $mes = null, $anio = null)
    {
        $mes = $mes ?? now()->month;
        $anio = $anio ?? now()->year;

        return $query->whereMonth('fecha_evento', $mes)
            ->whereYear('fecha_evento', $anio);
    }

    public function scopeProximasADevolver($query, $dias = 3)
    {
        return $query->where('estado', self::ESTADO_ENTREGADA)
            ->whereBetween('fecha_devolucion_esperada', [now(), now()->addDays($dias)]);
    }

    // Métodos estáticos
    public static function generarFolio(): string
    {
        $prefijo = 'R' . date('Ym');
        $ultimoFolio = self::where('folio', 'like', $prefijo . '%')
            ->orderBy('folio', 'desc')
            ->value('folio');

        if ($ultimoFolio) {
            $numero = (int) substr($ultimoFolio, -4) + 1;
        } else {
            $numero = 1;
        }

        return $prefijo . str_pad($numero, 4, '0', STR_PAD_LEFT);
    }

    // Métodos de instancia
    public function calcularTotal(): void
    {
        $this->total = $this->precio_renta - $this->descuento + $this->cargo_extra;
    }

    public function confirmar(): bool
    {
        if ($this->estado !== self::ESTADO_RESERVADA) {
            return false;
        }

        $this->update(['estado' => self::ESTADO_CONFIRMADA]);
        return true;
    }

    public function entregar(string $condicion = null): bool
    {
        if (!in_array($this->estado, [self::ESTADO_RESERVADA, self::ESTADO_CONFIRMADA])) {
            return false;
        }

        $this->update([
            'estado' => self::ESTADO_ENTREGADA,
            'fecha_entrega' => $this->fecha_entrega ?? now(),
            'condicion_entrega' => $condicion,
        ]);

        $this->vestido->marcarComoRentado();

        return true;
    }

    public function devolver(string $condicion = null, float $cargoExtra = 0, string $motivoCargo = null): bool
    {
        if ($this->estado !== self::ESTADO_ENTREGADA) {
            return false;
        }

        $data = [
            'estado' => self::ESTADO_DEVUELTA,
            'fecha_devolucion_real' => now(),
            'condicion_devolucion' => $condicion,
        ];

        if ($cargoExtra > 0) {
            $data['cargo_extra'] = $this->cargo_extra + $cargoExtra;
            $data['motivo_cargo_extra'] = $motivoCargo;
        }

        $this->update($data);
        $this->vestido->marcarComoDisponible();
        $this->vestido->incrementarRentas();

        return true;
    }

    public function cancelar(string $motivo = null): bool
    {
        if (in_array($this->estado, [self::ESTADO_DEVUELTA, self::ESTADO_CANCELADA])) {
            return false;
        }

        $notas = $this->notas ?? '';
        if ($motivo) {
            $notas .= "\n[Cancelación] " . now()->format('d/m/Y H:i') . ": {$motivo}";
        }

        $this->update([
            'estado' => self::ESTADO_CANCELADA,
            'notas' => $notas,
        ]);

        if ($this->estado === self::ESTADO_ENTREGADA) {
            $this->vestido->marcarComoDisponible();
        }

        return true;
    }

    public function registrarPago(float $monto, string $tipo, string $metodoPago, string $referencia = null): Pago
    {
        return $this->pagos()->create([
            'monto' => $monto,
            'tipo' => $tipo,
            'metodo_pago' => $metodoPago,
            'referencia' => $referencia,
            'fecha_pago' => now(),
            'usuario_id' => auth()->id(),
        ]);
    }

    public function estaPagadaCompletamente(): bool
    {
        return $this->saldo_pendiente <= 0;
    }
}
