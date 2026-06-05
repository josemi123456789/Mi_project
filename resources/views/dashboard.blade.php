<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Bienvenido, ') }} {{ Auth::user()->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(Auth::user()->role === 'admin')
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                    <div class="bg-white p-6 shadow sm:rounded-lg border-l-4 border-gray-500">
                        <h3 class="text-gray-500 text-sm font-bold uppercase">Productos en Inventario</h3>
                        <p class="text-3xl font-bold">{{ $data['totalProducts'] }}</p>
                    </div>
                    <div class="bg-white p-6 shadow sm:rounded-lg border-l-4 border-green-500">
                        <h3 class="text-gray-500 text-sm font-bold uppercase">Pedidos Activos</h3>
                        <p class="text-3xl font-bold text-green-600">{{ $data['activeOrders'] }}</p>
                    </div>
                    <div class="bg-white p-6 shadow sm:rounded-lg border-l-4 border-blue-500">
                        <h3 class="text-gray-500 text-sm font-bold uppercase">Registros para IA</h3>
                        <p class="text-3xl font-bold text-blue-600">{{ $data['totalDemandRecords'] }}</p>
                    </div>
                    
                    <div class="bg-gradient-to-r from-purple-600 to-indigo-600 p-6 shadow sm:rounded-lg text-white">
                        <h3 class="text-purple-100 text-sm font-bold uppercase flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                            Predicción IA (Próx. Semana)
                        </h3>
                        @if($data['latestPrediction'])
                            <p class="text-4xl font-bold mt-2">{{ $data['latestPrediction']->predicted_quantity }} <span class="text-lg font-normal">uds</span></p>
                            <p class="text-sm text-purple-200 mt-1">Prod: {{ $data['latestPrediction']->product->name }}</p>
                        @else
                            <p class="text-sm mt-2">Aún no hay predicciones.</p>
                        @endif
                    </div>
                </div>

                @if($data['needsRestock'])
                    <div class="mt-6 bg-red-50 border-l-4 border-red-500 p-4 shadow sm:rounded-lg">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <svg class="h-6 w-6 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                </svg>
                            </div>
                            <div class="ml-3">
                                <h3 class="text-sm font-bold text-red-800">¡Acción Requerida: Posible quiebre de stock!</h3>
                                <div class="mt-2 text-sm text-red-700">
                                    <p>La IA predice una demanda de <strong>{{ $data['latestPrediction']->predicted_quantity }} uds</strong> del producto "{{ $data['latestPrediction']->product->name }}" para la próxima semana, pero tu inventario actual es de solo <strong>{{ $data['latestPrediction']->product->stock }} uds</strong>.</p>
                                    <p class="mt-1 font-bold">Te faltan {{ $data['missingQuantity'] }} uds para cubrir la demanda pronosticada.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

            @else
                <div class="bg-white p-6 shadow sm:rounded-lg">
                    <h3 class="text-lg font-bold mb-4">Tus pedidos recientes</h3>
                    @forelse($orders as $order)
                        <div class="border-b py-2 flex justify-between">
                            <span>{{ $order->product->name }} ({{ $order->quantity }})</span>
                            <span class="text-sm text-gray-500">Próxima entrega: {{ $order->next_delivery_date }}</span>
                        </div>
                    @empty
                        <p>No tienes pedidos programados.</p>
                    @endforelse
                </div>
            @endif

        </div>
    </div>
</x-app-layout>