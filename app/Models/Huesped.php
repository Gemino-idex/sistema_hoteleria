<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Table(name: 'huespedes', timestamps: false)]
#[Fillable(['nombre_completo', 'dni', 'telefono'])]
class Huesped extends Model
{
    public function estadias(): HasMany
    {
        return $this->hasMany(Estadia::class);
    }

    public function estadiaActual(): HasOne
    {
        return $this->hasOne(Estadia::class)
            ->ofMany(['id' => 'max'], fn (Builder $query) => $query->whereNull('fecha_salida'));
    }

    /** El campo "dni" guarda DNI (8 dígitos) o RUC (11 dígitos). */
    public function esEmpresa(): bool
    {
        return strlen($this->dni) === 11;
    }

    public function tipoDocumento(): string
    {
        return $this->esEmpresa() ? 'RUC' : 'DNI';
    }

    /** Boleta para DNI, factura para RUC. */
    public function tipoComprobante(): string
    {
        return $this->esEmpresa() ? 'Factura' : 'Boleta';
    }
}
