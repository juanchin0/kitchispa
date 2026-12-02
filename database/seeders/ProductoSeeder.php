<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductoSeeder extends Seeder
{
    public function run(): void
    {
        $categorias = Categoria::pluck('id', 'slug');

        // [sku, categoría (slug), nombre, precio MXN, existencias, descripción]
        $componentes = [
            ['PLC-001', 'placas-de-desarrollo', 'Placa UNO R3 compatible con Arduino (CH340) con cable USB', 179.00, 60, 'Placa con microcontrolador ATmega328P, compatible con el IDE de Arduino. Incluye cable USB.'],
            ['PLC-002', 'placas-de-desarrollo', 'Placa Nano compatible con Arduino (CH340)', 119.00, 40, 'Placa pequeña ideal para proyectos que caben en una protoboard.'],
            ['SEN-001', 'sensores', 'Sensor ultrasónico HC-SR04', 59.00, 80, 'Mide distancias de 2 a 400 cm. Funciona a 5 V.'],
            ['SEN-002', 'sensores', 'Sensor de temperatura y humedad DHT11', 69.00, 70, 'Mide temperatura y humedad relativa del ambiente.'],
            ['SEN-003', 'sensores', 'Sensor de movimiento PIR HC-SR501', 55.00, 50, 'Detecta el movimiento de personas a pocos metros.'],
            ['SEN-004', 'sensores', 'Módulo seguidor de línea infrarrojo TCRT5000', 39.00, 90, 'Detecta si debajo hay una superficie clara u oscura; sirve para robots seguidores de línea.'],
            ['ACT-001', 'actuadores', 'Zumbador activo 5 V', 12.00, 200, 'Emite un pitido al recibir corriente.'],
            ['ACT-002', 'actuadores', 'Servomotor SG90 de 9 g', 59.00, 65, 'Servo pequeño de 180 grados para brazos y mecanismos ligeros.'],
            ['ACT-003', 'actuadores', 'Driver de motores L298N', 89.00, 45, 'Controla dos motores de corriente directa desde la placa.'],
            ['ACT-004', 'actuadores', 'Motorreductor amarillo de 3 a 6 V con llanta', 45.00, 100, 'Motor con caja reductora y llanta, para carritos y robots.'],
            ['PAN-001', 'pantallas', 'Pantalla LCD 16x2 con módulo I2C', 119.00, 55, 'Muestra 2 líneas de 16 caracteres con solo cuatro cables.'],
            ['COM-001', 'componentes-basicos', 'LED de 5 mm rojo', 1.50, 1000, 'LED difuso de 5 mm color rojo.'],
            ['COM-002', 'componentes-basicos', 'LED de 5 mm verde', 1.50, 1000, 'LED difuso de 5 mm color verde.'],
            ['COM-003', 'componentes-basicos', 'LED de 5 mm amarillo', 1.50, 1000, 'LED difuso de 5 mm color amarillo.'],
            ['COM-004', 'componentes-basicos', 'Resistencia de 220 Ω a 1/4 W', 0.50, 2000, 'Resistencia para proteger un LED conectado a 5 V.'],
            ['COM-005', 'componentes-basicos', 'Botón pulsador de 6 x 6 mm', 2.50, 500, 'Botón de cuatro patas para protoboard.'],
            ['CAB-001', 'cables-y-protoboards', 'Protoboard de 400 puntos', 49.00, 120, 'Placa para armar circuitos sin soldar.'],
            ['CAB-002', 'cables-y-protoboards', 'Protoboard de 830 puntos', 79.00, 90, 'Protoboard grande para circuitos con varios módulos.'],
            ['CAB-003', 'cables-y-protoboards', 'Paquete de 40 cables jumper macho-macho de 20 cm', 45.00, 150, 'Cables de colores para conectar piezas en la protoboard.'],
        ];

        // Kits: [sku, nombre, precio, existencias, descripción, componentes [sku => cantidad]]
        $kits = [
            ['KIT-001', 'Kit Primer LED', 189.00, 30, 'Enciende y apaga LEDs con un botón. El primer circuito ideal para empezar. No incluye placa.',
                ['CAB-001' => 1, 'COM-001' => 4, 'COM-002' => 4, 'COM-003' => 4, 'COM-004' => 10, 'COM-005' => 2, 'CAB-003' => 1]],
            ['KIT-002', 'Kit Semáforo', 229.00, 25, 'Arma un semáforo con LEDs de tres colores y aprende a programar tiempos. No incluye placa.',
                ['CAB-001' => 1, 'COM-001' => 3, 'COM-002' => 3, 'COM-003' => 3, 'COM-004' => 10, 'COM-005' => 2, 'ACT-001' => 1, 'CAB-003' => 1]],
            ['KIT-003', 'Kit Alarma con Buzzer', 279.00, 20, 'Una alarma con sensor de movimiento y zumbador para proteger tu cuarto. No incluye placa.',
                ['CAB-001' => 1, 'SEN-003' => 1, 'ACT-001' => 1, 'COM-001' => 2, 'COM-002' => 2, 'COM-004' => 6, 'COM-005' => 1, 'CAB-003' => 1]],
            ['KIT-004', 'Kit Sensor de Distancia', 319.00, 20, 'Mide distancias con un sensor ultrasónico y muéstralas con LEDs, como un sensor de estacionamiento. No incluye placa.',
                ['CAB-001' => 1, 'SEN-001' => 1, 'COM-001' => 3, 'COM-002' => 3, 'COM-003' => 2, 'COM-004' => 8, 'ACT-001' => 1, 'CAB-003' => 1]],
            ['KIT-005', 'Kit Estación de Clima', 389.00, 15, 'Mide temperatura y humedad y muestra los datos en una pantalla pequeña. No incluye placa.',
                ['CAB-002' => 1, 'SEN-002' => 1, 'PAN-001' => 1, 'COM-005' => 1, 'COM-004' => 4, 'CAB-003' => 1]],
            ['KIT-006', 'Kit Robot Seguidor de Línea', 549.00, 10, 'Construye un robot con motores y sensores que sigue una línea negra por sí solo. No incluye placa.',
                ['ACT-003' => 1, 'ACT-004' => 2, 'SEN-004' => 2, 'CAB-002' => 1, 'CAB-003' => 1]],
        ];

        foreach ($componentes as [$sku, $categoria, $nombre, $precio, $existencias, $descripcion]) {
            Producto::updateOrCreate(['sku' => $sku], [
                'categoria_id' => $categorias[$categoria],
                'nombre' => $nombre,
                'slug' => Str::slug($nombre),
                'descripcion' => $descripcion,
                'precio' => $precio,
                'existencias' => $existencias,
                'es_kit' => false,
                'activo' => true,
            ]);
        }

        $ids = Producto::pluck('id', 'sku');

        foreach ($kits as [$sku, $nombre, $precio, $existencias, $descripcion, $contenido]) {
            $kit = Producto::updateOrCreate(['sku' => $sku], [
                'categoria_id' => $categorias['kits-de-proyecto'],
                'nombre' => $nombre,
                'slug' => Str::slug($nombre),
                'descripcion' => $descripcion,
                'precio' => $precio,
                'existencias' => $existencias,
                'es_kit' => true,
                'activo' => true,
            ]);

            $piezas = [];
            foreach ($contenido as $skuComponente => $cantidad) {
                $piezas[$ids[$skuComponente]] = ['cantidad' => $cantidad];
            }
            $kit->componentes()->sync($piezas);
        }
    }
}
