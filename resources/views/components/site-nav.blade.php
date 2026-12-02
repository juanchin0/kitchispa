@php
    // Un solo lugar para los enlaces del menú; todos usan rutas nombradas.
    $enlaces = [
        ['ruta' => 'home', 'texto' => 'Inicio'],
        ['ruta' => 'catalogo', 'texto' => 'Catálogo'],
        ['ruta' => 'acerca', 'texto' => 'Acerca de'],
    ];
@endphp

<nav class="menu" aria-label="Menú principal">
    <div class="contenedor">
        <button type="button" class="menu__boton" aria-expanded="false" aria-controls="menu-lista">☰ Menú</button>
        <ul id="menu-lista" class="menu__lista">
            @foreach ($enlaces as $enlace)
                @php $activa = request()->routeIs($enlace['ruta']); @endphp
                <li>
                    <a href="{{ route($enlace['ruta']) }}" @class(['activo' => $activa]) @if ($activa) aria-current="page" @endif>
                        {{ $enlace['texto'] }}
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</nav>

<script>
    // Botón del menú en pantallas pequeñas
    document.querySelector('.menu__boton').addEventListener('click', function () {
        var abierto = document.getElementById('menu-lista').classList.toggle('abierto');
        this.setAttribute('aria-expanded', abierto ? 'true' : 'false');
    });
</script>
