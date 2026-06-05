<?php

namespace App\Http\Controllers;

use App\Models\RecurringOrder;
use Illuminate\Http\Request;

class AdminOrderController extends Controller
{
    public function index()
    {
        // Obtiene todos los pedidos con sus relaciones de producto y usuario
        $orders = RecurringOrder::with(['product', 'user'])->get();
        return view('admin.orders.index', compact('orders'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'status' => 'required|in:activo,enviado,entregado,pausado',
        ]);

        $order = RecurringOrder::findOrFail($id);
        $order->update([
            'status' => $request->status,
        ]);

        return redirect()->back()->with('success', 'Estado del pedido actualizado correctamente.');
    }
}