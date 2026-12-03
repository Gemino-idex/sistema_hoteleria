<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;

#[Table(name: 'servicios', timestamps: false)]
#[Fillable(['nombre_servicio', 'precio'])]
class Servicio extends Model
{
    protected function casts(): array
    {
        return [
            'precio' => 'decimal:2',
        ];
    }

    public function estadias(): BelongsToMany
    {
        return $this->belongsToMany(Estadia::class, 'estadia_servicio')->withPivot(['cantidad', 'fecha_consumo']);
    }

    /** Ícono Font Awesome y color según el nombre del servicio (no hay columna para esto en la BD). */
    public function icono(): array
    {
        $nombre = Str::lower(Str::ascii($this->nombre_servicio));

        return match (true) {
            Str::contains($nombre, ['desayuno', 'comida', 'almuerzo', 'cena']) => ['fa-mug-saucer', 'text-amber-600'],
            Str::contains($nombre, ['lavander']) => ['fa-shirt', 'text-sky-600'],
            Str::contains($nombre, ['traslado', 'aeropuerto', 'taxi']) => ['fa-car', 'text-indigo-600'],
            Str::contains($nombre, ['estacion', 'parking', 'cochera']) => ['fa-square-parking', 'text-emerald-600'],
            default => ['fa-bell-concierge', 'text-slate-600'],
        };
    }
}
