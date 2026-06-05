<?php

namespace App\Http\Controllers;

use App\Models\DemandHistory;
use App\Models\Product;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DemandHistoryController extends Controller
{
    /**
     * Muestra la vista principal del historial de demanda con opciones de filtro.
     */
    public function index()
    {
        // Traemos el historial con la relación del producto para la tabla
        $historial = DemandHistory::with('product')->orderBy('created_at', 'desc')->get();
        
        // Traemos los productos para llenar el select del filtro
        $products = Product::orderBy('name')->get(); 

        return view('admin.demand.index', compact('historial', 'products'));
    }

    /**
     * Exporta los datos a un archivo CSV aplicando los filtros seleccionados.
     */
    public function exportCsv(Request $request): StreamedResponse
    {
        $fileName = 'demand_histories_' . date('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($request) {
            // Abrimos el flujo de salida
            $file = fopen('php://output', 'w');

            // 1. Escribimos los encabezados de las columnas
            fputcsv($file, ['ID', 'ID_Producto', 'Producto', 'Cantidad_Demandada', 'Fecha_Venta', 'Fecha_Registro']);

            // 2. Construimos la consulta base cargando la relación para evitar el problema N+1
            $query = DemandHistory::with('product');

            // 3. Aplicamos los filtros dinámicos si vienen en la petición
            if ($request->filled('product_id')) {
                $query->where('product_id', $request->product_id);
            }
            if ($request->filled('start_date')) {
                $query->whereDate('sale_date', '>=', $request->start_date);
            }
            if ($request->filled('end_date')) {
                $query->whereDate('sale_date', '<=', $request->end_date);
            }

            // 4. Traemos los datos en fragmentos de 500 para no saturar la RAM
            $query->chunk(500, function ($histories) use ($file) {
                foreach ($histories as $history) {
                    fputcsv($file, [
                        $history->id,
                        $history->product_id,
                        $history->product->name ?? 'N/A', // Protegemos en caso de que el producto se haya borrado
                        $history->quantity,
                        $history->sale_date,
                        $history->created_at->format('Y-m-d H:i:s')
                    ]);
                }
            });

            // Cerramos el archivo
            fclose($file);
        }, $fileName, [
            'Content-Type' => 'text/csv',
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => '0',
        ]);
    }
}