<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Producto extends Model
{
    protected $fillable = [
        'categoria_id', 'sku', 'nombre', 'slug', 'descripcion',
        'precio', 'existencias', 'es_kit', 'activo',
    ];

    protected function casts(): array
    {
        return [
            'precio' => 'decimal:2',
            'es_kit' => 'boolean',
            'activo' => 'boolean',
        ];
    }

    /** Un producto pertenece a una categoría. */
    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }

    /** Si el producto es un kit: los componentes que trae (muchos a muchos). */
    public function componentes(): BelongsToMany
    {
        return $this->belongsToMany(Producto::class, 'kit_componentes', 'kit_id', 'componente_id')
            ->withPivot('cantidad');
    }

    /** Si el producto es un componente: los kits en los que viene. */
    public function kits(): BelongsToMany
    {
        return $this->belongsToMany(Producto::class, 'kit_componentes', 'componente_id', 'kit_id')
            ->withPivot('cantidad');
    }

    /** Pedidos en los que se vendió el producto (muchos a muchos con pedido_detalle). */
    public function pedidos(): BelongsToMany
    {
        return $this->belongsToMany(Pedido::class, 'pedido_detalle')
            ->withPivot('cantidad', 'precio_unitario');
    }

    /** Líneas de pedido donde aparece el producto. */
    public function detalles(): HasMany
    {
        return $this->hasMany(PedidoDetalle::class);
    }
}
