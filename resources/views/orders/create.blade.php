<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Programar Pedido: {{ $product->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg flex flex-col md:flex-row">
                
                <div class="p-6 md:w-1/2 border-b md:border-b-0 md:border-r border-gray-200 bg-gray-50">
                    @if ($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-64 object-cover rounded-lg mb-4 shadow-sm">
                    @else
                        <div class="w-full h-64 bg-gray-200 flex items-center justify-center text-gray-500 rounded-lg mb-4 shadow-sm">Sin imagen</div>
                    @endif
                    <h3 class="text-2xl font-bold text-gray-900">{{ $product->name }}</h3>
                    <p class="text-gray-600 mt-2">{{ $product->description }}</p>
                    <div class="mt-4 flex justify-between items-center">
                        <span class="text-3xl font-extrabold text-green-600">${{ number_format($product->price, 2) }}</span>
                        <span class="bg-green-100 text-green-800 text-sm font-bold px-3 py-1 rounded-full">Stock: {{ $product->stock }}</span>
                    </div>
                </div>

                <div class="p-6 md:w-1/2">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Detalles de tu compra</h3>
                    
                    <form id="payment-form" action="{{ route('orders.store', $product->id) }}" method="POST">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        
                        <div class="mb-5">
                            <label for="quantity" class="block text-sm font-medium text-gray-700 mb-1">¿Cuántas unidades necesitas?</label>
                            <input type="number" name="quantity" id="quantity" min="1" max="{{ $product->stock }}" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500">
                        </div>

                        <div class="mb-5">
                            <label for="next_delivery_date" class="block text-sm font-medium text-gray-700 mb-1">¿Para qué fecha lo necesitas?</label>
                            <input type="date" name="next_delivery_date" id="next_delivery_date" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500">
                        </div>

                        <div class="mb-6 p-4 border border-gray-200 rounded-md bg-gray-50">
                            <h4 class="text-sm font-bold text-gray-800 mb-3">Pago con Tarjeta de Débito</h4>
                            
                            <div class="mb-3">
                                <label class="block text-xs font-medium text-gray-700 mb-1">País de Emisión</label>
                                <select id="country" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 text-sm">
                                    <option value="Ecuador">Ecuador</option>
                                    <option value="Colombia">Colombia</option>
                                    <option value="Perú">Perú</option>
                                    <option value="Internacional">Otro (Internacional)</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="block text-xs font-medium text-gray-700 mb-1">Número de Tarjeta</label>
                                <input type="text" pattern="[0-9]{16}" title="Debe contener 16 dígitos" placeholder="Ej. 42420000... (Visa o Mastercard)" maxlength="16" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 text-sm">
                            </div>
                            <div class="flex gap-4">
                                <div class="w-1/2">
                                    <label class="block text-xs font-medium text-gray-700 mb-1">Vencimiento</label>
                                    <input type="text" placeholder="MM/AA" maxlength="5" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 text-sm">
                                </div>
                                
                                <div class="w-1/2">
                                    <label class="block text-xs font-medium text-gray-700 mb-1">CVV (Reverso de la tarjeta)</label>
                                    <input type="password" pattern="[0-9]{3,4}" placeholder="Ej. 123" maxlength="4" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 text-sm">
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-4 rounded-md transition shadow-md">
                            Confirmar Pedido y Pagar
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>

    <div id="bank-modal" class="fixed inset-0 bg-gray-900 bg-opacity-60 hidden items-center justify-center z-50 backdrop-blur-sm transition-opacity duration-300">
        <div class="bg-white rounded-2xl shadow-2xl p-8 max-w-sm w-full mx-4 text-center transform transition-all duration-300 scale-100">
            <div id="modal-icon-container" class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-blue-50 mb-4 transition-colors duration-300">
                <svg id="modal-spinner" class="animate-spin h-8 w-8 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
            </div>
            
            <h3 id="modal-title" class="text-xl font-bold text-gray-900 mb-2 transition-colors duration-300">Conectando con red bancaria...</h3>
            <p id="modal-text" class="text-sm text-gray-500">Validando detalles de tu tarjeta de débito.</p>
        </div>
    </div>

    <script>
        document.getElementById('payment-form').addEventListener('submit', function(e) {
            e.preventDefault(); 
            
            const country = document.getElementById('country').value;
            const form = this;
            
            // Elementos del Modal
            const modal = document.getElementById('bank-modal');
            const iconContainer = document.getElementById('modal-icon-container');
            const title = document.getElementById('modal-title');
            const text = document.getElementById('modal-text');
            
            // 1. Mostrar estado "Cargando"
            text.innerText = 'Validando tarjeta para: ' + country + '...';
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            
            // 2. Simular respuesta del banco después de 2.5 segundos
            setTimeout(() => {
                // Cambiar estilos a estado Exitoso (Verde)
                iconContainer.classList.remove('bg-blue-50');
                iconContainer.classList.add('bg-green-100');
                
                // Cambiar Spinner por un Checkmark SVG animado
                iconContainer.innerHTML = `
                    <svg class="h-8 w-8 text-green-600 transition-transform duration-300 scale-110" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                `;
                
                title.innerText = '¡Transacción Aprobada!';
                title.classList.add('text-green-600');
                text.innerText = 'Tu pago ha sido procesado de forma segura.';
                
                // 3. Enviar el formulario finalmente tras 1.5 segundos de mostrar el éxito
                setTimeout(() => {
                    form.submit();
                }, 1500);

            }, 2500);
        });
    </script>
</x-app-layout>