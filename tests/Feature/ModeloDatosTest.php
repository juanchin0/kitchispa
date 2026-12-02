<?php

use App\Models\Categoria;
use App\Models\Cliente;
use App\Models\Pedido;
use App\Models\Producto;

beforeEach(fn () => $this->seed());

test('los seeders crean al menos 20 productos y 5 clientes', function () {
    expect(Producto::count())->toBeGreaterThanOrEqual(20)
        ->and(Cliente::count())->toBe(5);
});

test('una categoría tiene sus productos (hasMany)', function () {
    $sensores = Categoria::where('slug', 'sensores')->first();

    expect($sensores->productos->count())->toBeGreaterThan(0)
        ->and($sensores->productos->first()->categoria->is($sensores))->toBeTrue();
});

test('un pedido muestra su detalle completo (belongsToMany)', function () {
    $pedido = Pedido::with('productos', 'cliente')->where('folio', 'KC-0003')->first();

    expect($pedido->productos)->toHaveCount(3)
        ->and((float) $pedido->total)->toBe(
            (float) $pedido->productos->sum(fn ($p) => $p->pivot->cantidad * $p->pivot->precio_unitario)
        );
});

test('un cliente tiene sus pedidos (hasMany)', function () {
    $cliente = Cliente::where('email', 'mariana.hernandez@example.com')->first();

    expect($cliente->pedidos)->toHaveCount(2);
});

test('un kit conoce sus componentes (belongsToMany)', function () {
    $kit = Producto::where('sku', 'KIT-004')->first();

    expect($kit->es_kit)->toBeTrue()
        ->and($kit->componentes->pluck('sku')->all())->toContain('SEN-001');
});
