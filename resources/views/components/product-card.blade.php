@props([
    'nombre',
    'descripcion',
    'precio',
    'piezas',
    'nivel' => 'Principiante',
    'icono' => '⚡',
])

<article class="tarjeta">
    <div class="tarjeta__imagen" aria-hidden="true">{{ $icono }}</div>
    <div class="tarjeta__cuerpo">
        <span class="etiqueta">{{ $nivel }}</span>
        <h3>{{ $nombre }}</h3>
        <p>{{ $descripcion }}</p>
        <p class="tarjeta__datos">{{ $piezas }} piezas · Guía paso a paso incluida</p>
        <p class="precio">${{ number_format($precio, 2) }} MXN</p>
    </div>
</article>
