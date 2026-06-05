<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Mis Pedidos Recurrentes') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    @if(session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                            {{ session('success') }}
                        </div>
                    @endif

                    <a href="{{ route('recurring_orders.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded mb-4 inline-block">
                        + Programar Nuevo Pedido
                    </a>

                    <table class="min-w-full bg-white border border-gray-300 mt-4">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="py-2 px-4 border-b">Producto</th>
                                <th class="py-2 px-4 border-b">Cantidad</th>
                                <th class="py-2 px-4 border-b">Frecuencia</th>
                                <th class="py-2 px-4 border-b">Próxima Entrega</th>
                                <th class="py-2 px-4 border-b">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($orders as $order)
                                <tr>
                                    <td class="py-2 px-4 border-b text-center">{{ $order->product->name }}</td>
                                    <td class="py-2 px-4 border-b text-center">{{ $order->quantity }}</td>
                                    <td class="py-2 px-4 border-b text-center capitalize">{{ $order->frequency }}</td>
                                    <td class="py-2 px-4 border-b text-center">{{ $order->next_delivery_date }}</td>
                                    <td class="py-2 px-4 border-b text-center">
                                        <form action="{{ route('recurring_orders.destroy', $order->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900 font-bold" onclick="return confirm('¿Estás seguro de cancelar este pedido recurrente?')">Cancelar Pedido</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                            @if($orders->isEmpty())
                                <tr>
                                    <td colspan="5" class="py-4 text-center text-gray-500">No tienes pedidos recurrentes programados.</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>