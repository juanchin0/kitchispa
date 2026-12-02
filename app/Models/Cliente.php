<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cliente extends Model
{
    protected $fillable = [
        'nombre', 'apellidos', 'email', 'telefono',
        'direccion', 'ciudad', 'entidad', 'codigo_postal',
    ];

    /** Un cliente tiene muchos pedidos. */
    public function pedidos(): HasMany
    {
        return $this->hasMany(Pedido::class);
    }
}
