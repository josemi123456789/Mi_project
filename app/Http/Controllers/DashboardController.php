<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\RecurringOrder;
use App\Models\DemandHistory;
use App\Models\Prediction;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            $latestPrediction = Prediction::with('product')->orderBy('created_at', 'desc')->first();

            // LÓGICA DE ACCIÓN: Calcular si falta stock según la IA
            $needsRestock = false;
            $missingQuantity = 0;

            if ($latestPrediction && $latestPrediction->product) {
                if ($latestPrediction->product->stock < $latestPrediction->predicted_quantity) {
                    $needsRestock = true;
                    $missingQuantity = $latestPrediction->predicted_quantity - $latestPrediction->product->stock;
                }
            }

            $data = [
                'totalProducts' => Product::count(),
                'activeOrders' => RecurringOrder::where('status', 'activo')->count(),
                'totalDemandRecords' => DemandHistory::count(),
                'latestPrediction' => $latestPrediction,
                'needsRestock' => $needsRestock,
                'missingQuantity' => $missingQuantity,
            ];
            return view('dashboard', compact('data'));
        } else {
            $orders = RecurringOrder::where('user_id', $user->id)->get();
            return view('dashboard', compact('orders'));
        }
    }
}