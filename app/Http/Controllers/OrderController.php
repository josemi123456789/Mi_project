<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\RecurringOrder;
use App\Models\DemandHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    // NUEVO: Mostrar "Mis Pedidos" del cliente
    public function index()
    {
        // Obtenemos los pedidos solo del usuario actual, con su producto, ordenados por los más recientes
        $orders = RecurringOrder::with('product')
                    ->where('user_id', Auth::id())
                    ->orderBy('created_at', 'desc')
                    ->get();

        return view('orders.index', compact('orders'));
    }

    // Mostrar el formulario
    public function create(Product $product)
    {
        return view('orders.create', compact('product'));
    }

    // Recibir datos y guardar la compra
    public function store(Request $request, Product $product)
    {
        // 1. Validar que los datos estén correctos
        $request->validate([
            'quantity' => 'required|integer|min:1|max:' . $product->stock,
            'next_delivery_date' => 'required|date',
        ]);

        // 2. Crear el pedido para el cliente
        RecurringOrder::create([
            'user_id' => Auth::id(),
            'product_id' => $product->id,
            'quantity' => $request->quantity,
            'next_delivery_date' => $request->next_delivery_date,
            'status' => 'activo', // Podrías usar 'procesando' o 'pagado'
            'frequency' => 'unico',
        ]);

        // 3. Descontar el stock del inventario
        $product->stock -= $request->quantity;
        $product->save();

        // 4. Guardar en el historial de demanda (¡Para que tu IA aprenda!)
        DemandHistory::create([
            'product_id' => $product->id,
            'quantity' => $request->quantity,
            'sale_date' => now()->toDateString(),
        ]);

        // 5. Redirigir a "Mis Pedidos" con un mensaje flash de éxito
        return redirect()->route('orders.index')
                         ->with('success', '¡Transacción aprobada! Tu pedido ha sido programado exitosamente.');
    }
}