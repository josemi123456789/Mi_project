<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\RecurringOrder;
use App\Models\DemandHistory;
use Carbon\Carbon;

class ProcessRecurringOrders extends Command
{
    protected $signature = 'orders:process-recurring';
    protected $description = 'Procesa los pedidos recurrentes activos y registra los datos en el historial de demanda';

    public function handle()
    {
        // 1. Obtener la fecha de hoy para el registro del historial (YYYY-MM-DD)
        $today = Carbon::today()->toDateString();

        // 2. BUSQUEDA OPTIMIZADA: Buscamos órdenes que estén 'activo'
        // Para pruebas locales, procesará las órdenes cuya fecha de entrega sea HOY o INCLUSO ANTERIOR (así evitamos el error de la medianoche)
        $orders = RecurringOrder::where('status', 'activo')
            ->whereDate('next_delivery_date', '<=', $today)
            ->get();

        if ($orders->isEmpty()) {
            $this->info('No hay pedidos recurrentes pendientes o agendados para procesar el día de hoy.');
            return 0;
        }

        foreach ($orders as $order) {
            // 3. Validación de seguridad: Evitar duplicar el mismo producto el mismo día
            $alreadyExists = DemandHistory::where('product_id', $order->product_id)
                ->whereDate('sale_date', $today)
                ->exists();

            if ($alreadyExists) {
                $this->line("El producto ID {$order->product_id} ya fue procesado hoy. Omitiendo para evitar duplicados.");
                continue;
            }

            // 4. Alimentar automáticamente la tabla de IA (demand_histories)
            DemandHistory::create([
                'product_id' => $order->product_id,
                'quantity'   => $order->quantity,
                'sale_date'  => $today, 
            ]);

            $this->info("Historial de demanda registrado con éxito para el producto ID: {$order->product_id}");
            
            // 5. PRODUCCIÓN/AUTOMATIZACIÓN: Avanzar la fecha de entrega a la siguiente semana
            // Así, una vez procesada, no se volverá a evaluar hasta dentro de 7 días.
            $order->update([
                'next_delivery_date' => Carbon::parse($order->next_delivery_date)->addWeek()->toDateString()
            ]);
            $this->line("Fecha de próxima entrega actualizada para la orden ID {$order->id}.");
        }

        $this->info('Proceso de pedidos recurrentes finalizado.');
        return 0;
    }
}