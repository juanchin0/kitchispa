<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        $categorias = [
            ['Kits de proyecto', 'Kits completos con guía paso a paso para armar un proyecto.'],
            ['Placas de desarrollo', 'Placas compatibles con Arduino para programar tus proyectos.'],
            ['Sensores', 'Módulos para medir distancia, temperatura, movimiento y más.'],
            ['Actuadores', 'Motores, servos y zumbadores para que tus proyectos se muevan y suenen.'],
            ['Pantallas', 'Pantallas para mostrar mensajes y datos.'],
            ['Componentes básicos', 'LEDs, resistencias y botones.'],
            ['Cables y protoboards', 'Protoboards y cables para armar circuitos sin soldar.'],
        ];

        foreach ($categorias as [$nombre, $descripcion]) {
            Categoria::updateOrCreate(
                ['slug' => Str::slug($nombre)],
                ['nombre' => $nombre, 'descripcion' => $descripcion],
            );
        }
    }
}
