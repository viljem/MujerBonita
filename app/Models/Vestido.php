<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Vestido extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'vestidos';

    protected $fillable = [
        'codigo',
        'nombre',
        'descripcion',
        'categoria_id',
        'talla_id',
        'color_id',
        'marca',
        'precio_renta',
        'precio_venta',
        'deposito',
        'costo_adquisicion',
        'fecha_adquisicion',
        'estado',
        'condicion',
        'caracteristicas',
        'veces_rentado',
        'ubicacion',
        'notas',
        'activo',
    ];

    protected $casts = [
        'precio_renta' => 'decimal:2',
        'precio_venta' => 'decimal:2',
        'deposito' => 'decimal:2',
        'costo_adquisicion' => 'decimal:2',
        'fecha_adquisicion' => 'date',
        'caracteristicas' => 'array',
        'activo' => 'boolean',
    ];

    // Constantes de estado
    const ESTADO_DISPONIBLE = 'disponible';
    const ESTADO_RENTADO = 'rentado';
    const ESTADO_MANTENIMIENTO = 'mantenimiento';
    const ESTADO_VENDIDO = 'vendido';
    const ESTADO_BAJA = 'baja';

    const ESTADOS = [
        self::ESTADO_DISPONIBLE => 'Disponible',
        self::ESTADO_RENTADO => 'Rentado',
        self::ESTADO_MANTENIMIENTO => 'En mantenimiento',
        self::ESTADO_VENDIDO => 'Vendido',
        self::ESTADO_BAJA => 'Dado de baja',
    ];

    // Constantes de condición
    const CONDICION_EXCELENTE = 'excelente';
    const CONDICION_BUENO = 'bueno';
    const CONDICION_REGULAR = 'regular';
    const CONDICION_MALO = 'malo';

    const CONDICIONES = [
        self::CONDICION_EXCELENTE => 'Excelente',
        self::CONDICION_BUENO => 'Bueno',
        self::CONDICION_REGULAR => 'Regular',
        self::CONDICION_MALO => 'Malo',
    ];

    // Relaciones
    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }

    public function talla(): BelongsTo
    {
        return $this->belongsTo(Talla::class);
    }

    public function color(): BelongsTo
    {
        return $this->belongsTo(Color::class);
    }

    public function imagenes(): HasMany
    {
        return $this->hasMany(VestidoImagen::class)->orderBy('orden');
    }

    public function imagenPrincipal()
    {
        return $this->hasOne(VestidoImagen::class)->where('es_principal', true);
    }

    public function rentas(): HasMany
    {
        return $this->hasMany(Renta::class);
    }

    public function mantenimientos(): HasMany
    {
        return $this->hasMany(Mantenimiento::class);
    }

    // Accessors
    public function getEstadoTextoAttribute(): string
    {
        return self::ESTADOS[$this->estado] ?? $this->estado;
    }

    public function getCondicionTextoAttribute(): string
    {
        return self::CONDICIONES[$this->condicion] ?? $this->condicion;
    }

    public function getNombreCompletoAttribute(): string
    {
        return "[{$this->codigo}] {$this->nombre}";
    }

    // Scopes
    public function scopeDisponibles($query)
    {
        return $query->where('estado', self::ESTADO_DISPONIBLE)->where('activo', true);
    }

    public function scopeActivos($query)
    {
        return $query->where('activo', true);
    }

    public function scopePorCategoria($query, $categoriaId)
    {
        return $query->where('categoria_id', $categoriaId);
    }

    public function scopePorTalla($query, $tallaId)
    {
        return $query->where('talla_id', $tallaId);
    }

    public function scopePorColor($query, $colorId)
    {
        return $query->where('color_id', $colorId);
    }

    public function scopeEnRangoPrecio($query, $min, $max)
    {
        return $query->whereBetween('precio_renta', [$min, $max]);
    }

    public function scopeBuscar($query, string $termino)
    {
        return $query->where(function ($q) use ($termino) {
            $q->where('codigo', 'like', "%{$termino}%")
              ->orWhere('nombre', 'like', "%{$termino}%")
              ->orWhere('descripcion', 'like', "%{$termino}%")
              ->orWhere('marca', 'like', "%{$termino}%");
        });
    }

    // Métodos
    public function estaDisponible(): bool
    {
        return $this->estado === self::ESTADO_DISPONIBLE && $this->activo;
    }

    public function estaDisponibleEnFecha(\DateTime $fechaInicio, \DateTime $fechaFin): bool
    {
        if (!$this->estaDisponible()) {
            return false;
        }

        return !$this->rentas()
            ->whereIn('estado', ['reservada', 'confirmada', 'entregada'])
            ->where(function ($query) use ($fechaInicio, $fechaFin) {
                $query->whereBetween('fecha_entrega', [$fechaInicio, $fechaFin])
                      ->orWhereBetween('fecha_devolucion_esperada', [$fechaInicio, $fechaFin])
                      ->orWhere(function ($q) use ($fechaInicio, $fechaFin) {
                          $q->where('fecha_entrega', '<=', $fechaInicio)
                            ->where('fecha_devolucion_esperada', '>=', $fechaFin);
                      });
            })
            ->exists();
    }

    public function marcarComoRentado(): void
    {
        $this->update(['estado' => self::ESTADO_RENTADO]);
    }

    public function marcarComoDisponible(): void
    {
        $this->update(['estado' => self::ESTADO_DISPONIBLE]);
    }

    public function marcarEnMantenimiento(): void
    {
        $this->update(['estado' => self::ESTADO_MANTENIMIENTO]);
    }

    public function incrementarRentas(): void
    {
        $this->increment('veces_rentado');
    }

    public function getRentaActual()
    {
        return $this->rentas()
            ->whereIn('estado', ['reservada', 'confirmada', 'entregada'])
            ->latest('fecha_entrega')
            ->first();
    }
}
