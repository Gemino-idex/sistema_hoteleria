<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Table(name: 'habitaciones', timestamps: false)]
#[Fillable(['numero', 'tipo', 'precio_noche', 'estado'])]
class Habitacion extends Model
{
    public const DISPONIBLE = 'disponible';

    public const OCUPADA = 'ocupada';

    protected function casts(): array
    {
        return [
            'precio_noche' => 'decimal:2',
        ];
    }

    public function estadias(): HasMany
    {
        return $this->hasMany(Estadia::class);
    }

    /** Estadía abierta (sin fecha de salida) de la habitación, si existe. */
    public function estadiaActual(): HasOne
    {
        return $this->hasOne(Estadia::class)
            ->ofMany(['id' => 'max'], fn (Builder $query) => $query->whereNull('fecha_salida'));
    }

    public function scopeDisponibles(Builder $query): Builder
    {
        return $query->where('estado', self::DISPONIBLE);
    }

    public function scopeOcupadas(Builder $query): Builder
    {
        return $query->where('estado', self::OCUPADA);
    }

    public function estaDisponible(): bool
    {
        return $this->estado === self::DISPONIBLE;
    }
}
