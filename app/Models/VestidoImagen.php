<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class VestidoImagen extends Model
{
    use HasFactory;

    protected $table = 'vestido_imagenes';

    protected $fillable = [
        'vestido_id',
        'ruta',
        'nombre_original',
        'es_principal',
        'orden',
    ];

    protected $casts = [
        'es_principal' => 'boolean',
    ];

    // Relaciones
    public function vestido(): BelongsTo
    {
        return $this->belongsTo(Vestido::class);
    }

    // Accessors
    public function getUrlAttribute(): string
    {
        return Storage::url($this->ruta);
    }

    // Métodos
    public function marcarComoPrincipal(): void
    {
        // Quitar marca de principal a otras imágenes del mismo vestido
        self::where('vestido_id', $this->vestido_id)
            ->where('id', '!=', $this->id)
            ->update(['es_principal' => false]);

        $this->update(['es_principal' => true]);
    }
}
