<?php

namespace Database\Seeders;

use App\Models\Cliente;
use Illuminate\Database\Seeder;

class ClienteSeeder extends Seeder
{
    public function run(): void
    {
        // Clientes de prueba (correos de ejemplo, no son personas reales)
        $clientes = [
            ['Mariana', 'Hernández Ruiz', 'mariana.hernandez@example.com', '55 5550 0101', 'Calle Hidalgo 12, Col. Centro', 'Ciudad de México', 'Ciudad de México', '06000'],
            ['Luis Fernando', 'Ortega Díaz', 'luis.ortega@example.com', '33 5550 0102', 'Av. Juárez 245, Col. Americana', 'Guadalajara', 'Jalisco', '44160'],
            ['Ana Sofía', 'Ramírez Cruz', 'ana.ramirez@example.com', '81 5550 0103', 'Calle Morelos 78, Col. Obispado', 'Monterrey', 'Nuevo León', '64060'],
            ['Carlos', 'Mendoza Silva', 'carlos.mendoza@example.com', '222 555 0104', 'Av. Reforma 910, Col. La Paz', 'Puebla', 'Puebla', '72160'],
            ['Daniela', 'Torres Vega', 'daniela.torres@example.com', '442 555 0105', 'Calle Allende 33, Col. Centro', 'Querétaro', 'Querétaro', '76000'],
        ];

        foreach ($clientes as [$nombre, $apellidos, $email, $telefono, $direccion, $ciudad, $entidad, $cp]) {
            Cliente::updateOrCreate(['email' => $email], [
                'nombre' => $nombre,
                'apellidos' => $apellidos,
                'telefono' => $telefono,
                'direccion' => $direccion,
                'ciudad' => $ciudad,
                'entidad' => $entidad,
                'codigo_postal' => $cp,
            ]);
        }
    }
}
