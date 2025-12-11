<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Cliente extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'clientes';

    protected $fillable = [
        'nombre',
        'apellido_paterno',
        'apellido_materno',
        'email',
        'telefono',
        'telefono_alternativo',
        'direccion',
        'ciudad',
        'codigo_postal',
        'fecha_nacimiento',
        'identificacion_tipo',
        'identificacion_numero',
        'notas',
        'activo',
    ];

    protected $casts = [
        'fecha_nacimiento' => 'date',
        'activo' => 'boolean',
    ];

    // Accessors
    public function getNombreCompletoAttribute(): string
    {
        $nombre = "{$this->nombre} {$this->apellido_paterno}";
        if ($this->apellido_materno) {
            $nombre .= " {$this->apellido_materno}";
        }
        return $nombre;
    }

    // Relaciones
    public function rentas(): HasMany
    {
        return $this->hasMany(Renta::class);
    }

    // Scopes
    public function scopeActivos($query)
    {
        return $query->where('activo', true);
    }

    public function scopeBuscar($query, string $termino)
    {
        return $query->where(function ($q) use ($termino) {
            $q->where('nombre', 'like', "%{$termino}%")
              ->orWhere('apellido_paterno', 'like', "%{$termino}%")
              ->orWhere('apellido_materno', 'like', "%{$termino}%")
              ->orWhere('email', 'like', "%{$termino}%")
              ->orWhere('telefono', 'like', "%{$termino}%");
        });
    }

    // Métodos
    public function getTotalRentas(): int
    {
        return $this->rentas()->count();
    }

    public function getRentasActivas()
    {
        return $this->rentas()->whereIn('estado', ['reservada', 'confirmada', 'entregada'])->get();
    }

    public function tieneRentasPendientes(): bool
    {
        return $this->rentas()->whereIn('estado', ['reservada', 'confirmada', 'entregada'])->exists();
    }
}
