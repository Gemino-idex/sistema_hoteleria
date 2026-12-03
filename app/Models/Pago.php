<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Table(name: 'pagos', timestamps: false)]
#[Fillable(['fecha', 'monto', 'metodo_pago', 'estadia_id'])]
class Pago extends Model
{
    public const METODOS = ['Efectivo', 'Yape / Plin', 'Tarjeta', 'Transferencia'];

    protected function casts(): array
    {
        return [
            'fecha' => 'date',
            'monto' => 'decimal:2',
        ];
    }

    public function estadia(): BelongsTo
    {
        return $this->belongsTo(Estadia::class);
    }

    /** Requiere cargar estadia.huesped. */
    public function esFactura(): bool
    {
        return $this->estadia->huesped->esEmpresa();
    }

    public function tipoComprobante(): string
    {
        return $this->estadia->huesped->tipoComprobante();
    }

    /**
     * Código de comprobante derivado del id del pago (no hay columnas de serie/número en la BD).
     * Es una referencia interna, no un comprobante electrónico de SUNAT.
     */
    public function codigoComprobante(): string
    {
        return ($this->esFactura() ? 'F001' : 'B001').'-'.str_pad((string) $this->id, 5, '0', STR_PAD_LEFT);
    }
}
