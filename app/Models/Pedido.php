<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pedido extends Model
{
    protected $fillable = ['cliente_id', 'folio', 'estado', 'total', 'fecha_pedido', 'notas'];

    protected function casts(): array
    {
        return [
            'total' => 'decimal:2',
            'fecha_pedido' => 'datetime',
        ];
    }

    /** Un pedido pertenece a un cliente. */
    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }

    /** Un pedido tiene muchas líneas de detalle. */
    public function detalles(): HasMany
    {
        return $this->hasMany(PedidoDetalle::class);
    }

    /** Productos del pedido (muchos a muchos, con cantidad y precio en la tabla pedido_detalle). */
    public function productos(): BelongsToMany
    {
        return $this->belongsToMany(Producto::class, 'pedido_detalle')
            ->withPivot('cantidad', 'precio_unitario');
    }
}
