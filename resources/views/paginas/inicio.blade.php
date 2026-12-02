@extends('layouts.app')

@section('titulo', 'Inicio')

@section('contenido')
    <section class="hero">
        <div class="hero__texto">
            <h1>Tus primeros proyectos de electrónica, paso a paso</h1>
            <p>
                Vendemos kits y componentes de electrónica con guías paso a paso para que
                estudiantes armen sus primeros proyectos con placas compatibles con Arduino.
            </p>
            <div class="botones">
                <a class="boton" href="{{ route('catalogo') }}">Ver el catálogo</a>
                <a class="boton boton--claro" href="{{ route('acerca') }}">Conocer KitChispa</a>
            </div>
        </div>
        <div class="hero__arte" aria-hidden="true">⚡</div>
    </section>

    <section class="bloque">
        <h2>¿Por qué KitChispa?</h2>
        @php
            $razones = [
                ['titulo' => 'Todo en una caja', 'texto' => 'Cada kit trae las piezas necesarias para armar un proyecto completo, sin tener que buscar componentes por separado.'],
                ['titulo' => 'Guías paso a paso', 'texto' => 'Instrucciones claras con el orden de conexión y el código listo, pensadas para quien arma su primer circuito.'],
                ['titulo' => 'Compatible con Arduino', 'texto' => 'Los kits funcionan con placas compatibles con Arduino, así que puedes seguir aprendiendo y ampliar tus proyectos.'],
            ];
        @endphp
        <div class="rejilla rejilla--3">
            @foreach ($razones as $razon)
                <x-feature-card :titulo="$razon['titulo']" :texto="$razon['texto']" />
            @endforeach
        </div>
    </section>

    <section class="bloque">
        <h2>¿Cómo funciona?</h2>
        @php
            $pasos = [
                ['titulo' => 'Elige tu kit', 'texto' => 'Revisa el catálogo y escoge el proyecto que quieres armar.'],
                ['titulo' => 'Sigue la guía', 'texto' => 'Conecta las piezas en el orden que indica cada paso.'],
                ['titulo' => 'Haz que funcione', 'texto' => 'Carga el código, prueba tu circuito y aprende en el camino.'],
            ];
        @endphp
        <div class="rejilla rejilla--3">
            @foreach ($pasos as $indice => $paso)
                <x-feature-card :marca="$indice + 1" :titulo="$paso['titulo']" :texto="$paso['texto']" />
            @endforeach
        </div>
    </section>

    <section class="llamado">
        <h2>¿Listo para encender tu primer proyecto?</h2>
        <a class="boton" href="{{ route('catalogo') }}">Explorar kits</a>
    </section>
@endsection
