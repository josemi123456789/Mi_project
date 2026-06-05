<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DemandHistory;
use App\Models\Prediction;
use Illuminate\Http\Request;

class DemandApiController extends Controller
{
    // Endpoint para enviar los datos a la IA (GET)
    public function getDemandData()
    {
        $historial = DemandHistory::with('product')
            ->orderBy('sale_date', 'asc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $historial
        ]);
    }

    // Endpoint para recibir las predicciones de la IA (POST)
    public function savePrediction(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'predicted_quantity' => 'required|integer',
            'for_date' => 'required|date',
        ]);

        $prediction = Prediction::create([
            'product_id' => $request->product_id,
            'predicted_quantity' => $request->predicted_quantity,
            'for_date' => $request->for_date,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Predicción guardada correctamente',
            'data' => $prediction
        ]);
    }
}