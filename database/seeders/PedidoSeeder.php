<?php

namespace Database\Seeders;

use App\Models\Cliente;
use App\Models\Pedido;
use App\Models\Producto;
use Illuminate\Database\Seeder;

class PedidoSeeder extends Seeder
{
    public function run(): void
    {
        $clientes = Cliente::pluck('id', 'email');
        $productos = Producto::pluck('precio', 'sku');
        $ids = Producto::pluck('id', 'sku');

        // [folio, correo del cliente, estado, fecha, [sku => cantidad]]
        $pedidos = [
            ['KC-0001', 'mariana.hernandez@example.com', 'entregado', '2026-11-03 10:15:00', ['KIT-001' => 1, 'PLC-001' => 1]],
            ['KC-0002', 'mariana.hernandez@example.com', 'pagado', '2026-11-20 18:40:00', ['KIT-004' => 1]],
            ['KC-0003', 'luis.ortega@example.com', 'enviado', '2026-11-18 12:05:00', ['KIT-006' => 1, 'PLC-001' => 1, 'ACT-002' => 2]],
            ['KC-0004', 'ana.ramirez@example.com', 'entregado', '2026-11-10 09:30:00', ['KIT-005' => 1, 'PLC-001' => 1]],
            ['KC-0005', 'carlos.mendoza@example.com', 'pendiente', '2026-11-28 20:10:00', ['KIT-002' => 2, 'COM-001' => 10]],
            ['KC-0006', 'daniela.torres@example.com', 'cancelado', '2026-11-14 16:20:00', ['KIT-003' => 1]],
            ['KC-0007', 'ana.ramirez@example.com', 'pagado', '2026-11-25 11:50:00', ['SEN-002' => 2, 'PAN-001' => 1]],
        ];

        foreach ($pedidos as [$folio, $correo, $estado, $fecha, $lineas]) {
            $pedido = Pedido::updateOrCreate(['folio' => $folio], [
                'cliente_id' => $clientes[$correo],
                'estado' => $estado,
                'fecha_pedido' => $fecha,
                'total' => 0,
            ]);

            $detalle = [];
            $total = 0;
            foreach ($lineas as $sku => $cantidad) {
                $precio = $productos[$sku];
                $detalle[$ids[$sku]] = ['cantidad' => $cantidad, 'precio_unitario' => $precio];
                $total += $precio * $cantidad;
            }

            $pedido->productos()->sync($detalle);
            $pedido->update(['total' => $total]);
        }
    }
}
