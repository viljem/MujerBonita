<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Accesorio extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'accesorios';

    protected $fillable = [
        'codigo',
        'nombre',
        'descripcion',
        'tipo',
        'precio_renta',
        'deposito',
        'estado',
        'condicion',
        'imagen',
        'activo',
    ];

    protected $casts = [
        'precio_renta' => 'decimal:2',
        'deposito' => 'decimal:2',
        'activo' => 'boolean',
    ];

    // Constantes de tipo
    const TIPO_VELO = 'velo';
    const TIPO_TIARA = 'tiara';
    const TIPO_JOYERIA = 'joyeria';
    const TIPO_ZAPATOS = 'zapatos';
    const TIPO_BOLSO = 'bolso';
    const TIPO_CHAL = 'chal';
    const TIPO_GUANTES = 'guantes';
    const TIPO_OTRO = 'otro';

    const TIPOS = [
        self::TIPO_VELO => 'Velo',
        self::TIPO_TIARA => 'Tiara/Corona',
        self::TIPO_JOYERIA => 'Joyería',
        self::TIPO_ZAPATOS => 'Zapatos',
        self::TIPO_BOLSO => 'Bolso',
        self::TIPO_CHAL => 'Chal/Estola',
        self::TIPO_GUANTES => 'Guantes',
        self::TIPO_OTRO => 'Otro',
    ];

    // Constantes de estado (reutilizamos las de Vestido)
    const ESTADO_DISPONIBLE = 'disponible';
    const ESTADO_RENTADO = 'rentado';
    const ESTADO_MANTENIMIENTO = 'mantenimiento';
    const ESTADO_BAJA = 'baja';

    // Relaciones
    public function rentas(): BelongsToMany
    {
        return $this->belongsToMany(Renta::class, 'renta_accesorios')
            ->withPivot(['precio', 'incluido'])
            ->withTimestamps();
    }

    // Accessors
    public function getTipoTextoAttribute(): string
    {
        return self::TIPOS[$this->tipo] ?? $this->tipo;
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

    public function scopePorTipo($query, $tipo)
    {
        return $query->where('tipo', $tipo);
    }

    // Métodos
    public function estaDisponible(): bool
    {
        return $this->estado === self::ESTADO_DISPONIBLE && $this->activo;
    }

    public function marcarComoRentado(): void
    {
        $this->update(['estado' => self::ESTADO_RENTADO]);
    }

    public function marcarComoDisponible(): void
    {
        $this->update(['estado' => self::ESTADO_DISPONIBLE]);
    }
}
