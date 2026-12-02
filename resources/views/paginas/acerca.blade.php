@extends('layouts.app')

@section('titulo', 'Acerca de')
@section('descripcion', 'Conoce qué es KitChispa y a quién ayuda.')

@section('contenido')
    <section class="bloque bloque--texto">
        <h1>Acerca de KitChispa</h1>

        <h2>¿Qué es KitChispa?</h2>
        <p>
            KitChispa es una tienda en línea de kits y componentes de electrónica. Cada kit incluye una
            guía paso a paso para que estudiantes armen sus primeros proyectos con placas compatibles con Arduino.
        </p>

        <h2>Nuestra misión</h2>
        <p>
            Que empezar en la electrónica sea fácil: que nadie se quede sin avanzar por no saber qué piezas
            comprar o en qué orden conectarlas.
        </p>

        <h2>¿A quién ayudamos?</h2>
        <p>
            A estudiantes que quieren hacer su primer proyecto, ya sea para una materia, para un concurso
            o simplemente por curiosidad.
        </p>

        <h2>Sobre este sitio</h2>
        <p>
            Este sitio es un proyecto escolar de la materia Negocios Electrónicos, del Instituto Tecnológico
            de Tláhuac II, hecho con Laravel. Los productos y precios son de demostración.
        </p>

        <a class="boton" href="{{ route('catalogo') }}">Ver el catálogo</a>
    </section>
@endsection
