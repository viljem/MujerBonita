<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Mantenimiento extends Model
{
    use HasFactory;

    protected $table = 'mantenimientos';

    protected $fillable = [
        'vestido_id',
        'renta_id',
        'usuario_id',
        'tipo',
        'descripcion',
        'costo',
        'proveedor',
        'fecha_inicio',
        'fecha_fin',
        'estado',
        'notas',
    ];

    protected $casts = [
        'costo' => 'decimal:2',
        'fecha_inicio' => 'date',
        'fecha_fin' => 'date',
    ];

    // Constantes de tipo
    const TIPO_LIMPIEZA = 'limpieza';
    const TIPO_REPARACION = 'reparacion';
    const TIPO_AJUSTE = 'ajuste';
    const TIPO_PLANCHADO = 'planchado';

    const TIPOS = [
        self::TIPO_LIMPIEZA => 'Limpieza',
        self::TIPO_REPARACION => 'Reparación',
        self::TIPO_AJUSTE => 'Ajuste',
        self::TIPO_PLANCHADO => 'Planchado',
    ];

    // Constantes de estado
    const ESTADO_PENDIENTE = 'pendiente';
    const ESTADO_EN_PROCESO = 'en_proceso';
    const ESTADO_COMPLETADO = 'completado';

    const ESTADOS = [
        self::ESTADO_PENDIENTE => 'Pendiente',
        self::ESTADO_EN_PROCESO => 'En proceso',
        self::ESTADO_COMPLETADO => 'Completado',
    ];

    // Relaciones
    public function vestido(): BelongsTo
    {
        return $this->belongsTo(Vestido::class);
    }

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

    public function getEstadoTextoAttribute(): string
    {
        return self::ESTADOS[$this->estado] ?? $this->estado;
    }

    // Scopes
    public function scopePendientes($query)
    {
        return $query->whereIn('estado', [self::ESTADO_PENDIENTE, self::ESTADO_EN_PROCESO]);
    }

    public function scopeCompletados($query)
    {
        return $query->where('estado', self::ESTADO_COMPLETADO);
    }

    public function scopePorTipo($query, $tipo)
    {
        return $query->where('tipo', $tipo);
    }

    // Métodos
    public function iniciar(): bool
    {
        if ($this->estado !== self::ESTADO_PENDIENTE) {
            return false;
        }

        $this->update(['estado' => self::ESTADO_EN_PROCESO]);
        $this->vestido->marcarEnMantenimiento();

        return true;
    }

    public function completar(): bool
    {
        if ($this->estado === self::ESTADO_COMPLETADO) {
            return false;
        }

        $this->update([
            'estado' => self::ESTADO_COMPLETADO,
            'fecha_fin' => now(),
        ]);

        // Verificar si hay otros mantenimientos pendientes
        $otrosPendientes = $this->vestido->mantenimientos()
            ->where('id', '!=', $this->id)
            ->pendientes()
            ->exists();

        if (!$otrosPendientes) {
            $this->vestido->marcarComoDisponible();
        }

        return true;
    }
}
