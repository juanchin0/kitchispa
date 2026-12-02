@extends('layouts.app')

@section('titulo', 'Catálogo')
@section('descripcion', 'Catálogo de kits de electrónica de KitChispa.')

@section('contenido')
    <section class="bloque">
        <h1>Catálogo de kits</h1>
        <p class="aviso">
            Catálogo de demostración: los productos y precios son de ejemplo y todavía no vienen de una base de datos.
        </p>

        @php
            // Datos escritos en la vista (la práctica pide un catálogo estático, sin base de datos).
            $productos = [
                ['nombre' => 'Kit Primer LED', 'descripcion' => 'Enciende y apaga LEDs con un botón. El primer circuito ideal para empezar.', 'precio' => 189, 'piezas' => 18, 'nivel' => 'Principiante', 'icono' => '💡'],
                ['nombre' => 'Kit Semáforo', 'descripcion' => 'Arma un semáforo con LEDs de tres colores y aprende a programar tiempos.', 'precio' => 229, 'piezas' => 22, 'nivel' => 'Principiante', 'icono' => '🚦'],
                ['nombre' => 'Kit Alarma con Buzzer', 'descripcion' => 'Una alarma con sensor de movimiento y zumbador para proteger tu cuarto.', 'precio' => 279, 'piezas' => 25, 'nivel' => 'Intermedio', 'icono' => '🔔'],
                ['nombre' => 'Kit Sensor de Distancia', 'descripcion' => 'Mide distancias con un sensor ultrasónico y muéstralas con LEDs, como un sensor de estacionamiento.', 'precio' => 319, 'piezas' => 28, 'nivel' => 'Intermedio', 'icono' => '📏'],
                ['nombre' => 'Kit Estación de Clima', 'descripcion' => 'Mide temperatura y humedad y muestra los datos en una pantalla pequeña.', 'precio' => 389, 'piezas' => 30, 'nivel' => 'Intermedio', 'icono' => '🌡️'],
                ['nombre' => 'Kit Robot Seguidor de Línea', 'descripcion' => 'Construye un robot con motores y sensores que sigue una línea negra por sí solo.', 'precio' => 549, 'piezas' => 42, 'nivel' => 'Avanzado', 'icono' => '🤖'],
            ];
        @endphp

        <div class="rejilla rejilla--productos">
            @foreach ($productos as $producto)
                <x-product-card
                    :nombre="$producto['nombre']"
                    :descripcion="$producto['descripcion']"
                    :precio="$producto['precio']"
                    :piezas="$producto['piezas']"
                    :nivel="$producto['nivel']"
                    :icono="$producto['icono']"
                />
            @endforeach
        </div>
    </section>
@endsection
