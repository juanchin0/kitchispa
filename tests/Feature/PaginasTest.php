<?php

test('las páginas públicas responden con éxito', function (string $ruta) {
    $this->get(route($ruta))->assertOk();
})->with(['home', 'catalogo', 'acerca']);

test('el catálogo muestra al menos seis tarjetas de producto', function () {
    $html = $this->get(route('catalogo'))->assertOk()->getContent();

    expect(substr_count($html, 'class="tarjeta"'))->toBeGreaterThanOrEqual(6);
});

test('el menú usa rutas nombradas', function () {
    $this->get(route('home'))
        ->assertSee(route('catalogo'), false)
        ->assertSee(route('acerca'), false);
});
