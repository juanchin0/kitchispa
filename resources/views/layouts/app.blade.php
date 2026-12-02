<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo') | {{ config('app.name') }}</title>
    <meta name="description" content="@yield('descripcion', 'Kits y componentes de electrónica con guías paso a paso para armar tus primeros proyectos.')">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="stylesheet" href="{{ asset('css/kitchispa.css') }}">
</head>
<body>
    <a class="saltar" href="#contenido">Saltar al contenido</a>

    {{-- Encabezado, navegación y pie: componentes Blade reutilizables --}}
    <x-site-header />
    <x-site-nav />

    <main id="contenido" class="contenedor">
        @yield('contenido')
    </main>

    <x-site-footer />
</body>
</html>
