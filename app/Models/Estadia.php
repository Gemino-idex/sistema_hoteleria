<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Table(name: 'estadias', timestamps: false)]
#[Fillable(['fecha_ingreso', 'fecha_salida', 'total_pago', 'total_consumo', 'habitacion_id', 'huesped_id'])]
class Estadia extends Model
{
    protected function casts(): array
    {
        return [
            'fecha_ingreso' => 'date',
            'fecha_salida' => 'date',
            'total_pago' => 'decimal:2',
            'total_consumo' => 'decimal:2',
        ];
    }

    public function habitacion(): BelongsTo
    {
        return $this->belongsTo(Habitacion::class);
    }

    public function huesped(): BelongsTo
    {
        return $this->belongsTo(Huesped::class);
    }

    public function pagos(): HasMany
    {
        return $this->hasMany(Pago::class);
    }

    public function servicios(): BelongsToMany
    {
        return $this->belongsToMany(Servicio::class, 'estadia_servicio')
            ->withPivot(['cantidad', 'fecha_consumo']);
    }

    public function scopeAbiertas(Builder $query): Builder
    {
        return $query->whereNull('fecha_salida');
    }

    public function estaAbierta(): bool
    {
        return $this->fecha_salida === null;
    }

    /** Noches cobradas: mínimo 1, hasta la salida (o hasta hoy si sigue abierta). */
    public function noches(): int
    {
        $fin = $this->fecha_salida ?? today();

        return max(1, (int) $this->fecha_ingreso->diffInDays($fin));
    }

    /** Requiere cargar habitacion. */
    public function consumoHabitacion(): float
    {
        return round($this->noches() * (float) $this->habitacion->precio_noche, 2);
    }

    /** Requiere cargar servicios. */
    public function consumoServicios(): float
    {
        return round($this->servicios->sum(
            fn (Servicio $servicio) => (float) $servicio->precio * $servicio->pivot->cantidad
        ), 2);
    }

    public function consumoTotal(): float
    {
        return round($this->consumoHabitacion() + $this->consumoServicios(), 2);
    }

    /** Requiere cargar pagos. */
    public function pagado(): float
    {
        return round((float) $this->pagos->sum('monto'), 2);
    }

    public function saldo(): float
    {
        return round($this->consumoTotal() - $this->pagado(), 2);
    }

    /** Recalcula y guarda total_consumo y total_pago a partir de los movimientos actuales. */
    public function sincronizarTotales(): void
    {
        $this->load(['habitacion', 'servicios', 'pagos']);

        $this->total_consumo = $this->consumoTotal();
        $this->total_pago = $this->pagado();

        if ($this->isDirty()) {
            $this->save();
        }
    }
}
