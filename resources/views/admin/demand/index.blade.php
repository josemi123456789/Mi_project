<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Datos para Predicción (Historial de Demanda)') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <div class="mb-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                        <p class="text-gray-600">
                            Estos son los datos crudos que consumirá el modelo de Inteligencia Artificial para predecir la demanda futura de tus productos agrícolas.
                        </p>
                        
                        <a href="{{ route('admin.demand.export') }}" class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:bg-green-700 active:bg-green-900 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150 shadow-sm">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                            </svg>
                            Exportar a CSV
                        </a>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white border border-gray-300">
                            <thead>
                                <tr class="bg-gray-100">
                                    <th class="py-2 px-4 border-b">ID Registro</th>
                                    <th class="py-2 px-4 border-b">Producto</th>
                                    <th class="py-2 px-4 border-b">Cantidad Solicitada</th>
                                    <th class="py-2 px-4 border-b">Fecha de Venta/Despacho</th>
                                    <th class="py-2 px-4 border-b">Fecha de Registro</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($historial as $item)
                                    <tr>
                                        <td class="py-2 px-4 border-b text-center">{{ $item->id }}</td>
                                        <td class="py-2 px-4 border-b text-center font-bold">{{ $item->product->name }}</td>
                                        <td class="py-2 px-4 border-b text-center text-blue-600 font-bold">{{ $item->quantity }}</td>
                                        <td class="py-2 px-4 border-b text-center">{{ $item->sale_date }}</td>
                                        <td class="py-2 px-4 border-b text-center text-sm text-gray-500">{{ $item->created_at->format('Y-m-d H:i') }}</td>
                                    </tr>
                                @endforeach
                                @if($historial->isEmpty())
                                    <tr>
                                        <td colspan="5" class="py-4 text-center text-gray-500">Aún no hay datos registrados para la IA.</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>