<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Gestión Global de Pedidos Recurrentes (Admin)') }}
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

                    <table class="min-w-full bg-white border border-gray-300">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="py-2 px-4 border-b">Comprador</th>
                                <th class="py-2 px-4 border-b">Producto</th>
                                <th class="py-2 px-4 border-b">Cantidad</th>
                                <th class="py-2 px-4 border-b">Frecuencia</th>
                                <th class="py-2 px-4 border-b">Próxima Entrega</th>
                                <th class="py-2 px-4 border-b">Estado Actual</th>
                                <th class="py-2 px-4 border-b">Cambiar Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($orders as $order)
                                <tr>
                                    <td class="py-2 px-4 border-b text-center font-semibold">{{ $order->user->name }}</td>
                                    <td class="py-2 px-4 border-b text-center">{{ $order->product->name }}</td>
                                    <td class="py-2 px-4 border-b text-center">{{ $order->quantity }}</td>
                                    <td class="py-2 px-4 border-b text-center capitalize">{{ $order->frequency }}</td>
                                    <td class="py-2 px-4 border-b text-center">{{ $order->next_delivery_date }}</td>
                                    <td class="py-2 px-4 border-b text-center">
                                        <span class="px-2 py-1 rounded text-xs font-bold capitalize
                                            {{ $order->status == 'activo' ? 'bg-green-100 text-green-800' : '' }}
                                            {{ $order->status == 'enviado' ? 'bg-blue-100 text-blue-800' : '' }}
                                            {{ $order->status == 'entregado' ? 'bg-gray-100 text-gray-800' : '' }}
                                            {{ $order->status == 'pausado' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                        ">
                                            {{ $order->status }}
                                        </span>
                                    </td>
                                    <td class="py-2 px-4 border-b text-center">
                                        <form action="{{ route('admin.orders.update', $order->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <select name="status" onchange="this.form.submit()" class="text-sm border-gray-300 rounded p-1">
                                                <option value="activo" {{ $order->status == 'activo' ? 'selected' : '' }}>Activo</option>
                                                <option value="enviado" {{ $order->status == 'enviado' ? 'selected' : '' }}>Enviado</option>
                                                <option value="entregado" {{ $order->status == 'entregado' ? 'selected' : '' }}>Entregado</option>
                                                <option value="pausado" {{ $order->status == 'pausado' ? 'selected' : '' }}>Pausado</option>
                                            </select>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                            @if($orders->isEmpty())
                                <tr>
                                    <td colspan="7" class="py-4 text-center text-gray-500">No hay pedidos registrados en el sistema.</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>