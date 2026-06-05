<?php

namespace App\Http\Controllers;

use App\Models\RecurringOrder;
use App\Models\Product;
use App\Models\DemandHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RecurringOrderController extends Controller
{
    public function index()
    {
        // Mostrar solo los pedidos del usuario actual
        $orders = RecurringOrder::where('user_id', Auth::id())->with('product')->get();
        return view('recurring_orders.index', compact('orders'));
    }

    public function create()
    {
        $products = Product::all();
        return view('recurring_orders.create', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'frequency' => 'required|string',
            'next_delivery_date' => 'required|date|after_or_equal:today',
        ]);

        // 1. Crear el pedido recurrente
        $order = RecurringOrder::create([
            'user_id' => Auth::id(),
            'product_id' => $request->product_id,
            'quantity' => $request->quantity,
            'frequency' => $request->frequency,
            'next_delivery_date' => $request->next_delivery_date,
            'status' => 'activo',
        ]);

        // 2. Registrar automáticamente en el historial de demanda para la IA
        DemandHistory::create([
            'product_id' => $order->product_id,
            'quantity' => $order->quantity,
            'sale_date' => $order->next_delivery_date,
        ]);

        return redirect()->route('recurring_orders.index')->with('success', 'Pedido programado y demanda registrada en el historial correctamente.');
    }

    public function show(RecurringOrder $recurringOrder)
    {
        //
    }

    public function edit(RecurringOrder $recurringOrder)
    {
        //
    }

    public function update(Request $request, RecurringOrder $recurringOrder)
    {
        //
    }

    public function destroy(RecurringOrder $recurringOrder)
    {
        $recurringOrder->delete();
        return redirect()->route('recurring_orders.index')->with('success', 'Pedido recurrente cancelado.');
    }
}