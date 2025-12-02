<x-app-layout>
    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-8">Finalizar Compra</h1>

            {{-- Alertas de Error --}}
            @if ($errors->any())
                <div class="mb-6 bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded shadow-sm">
                    <p class="font-bold">Por favor corrige los siguientes errores:</p>
                    <ul class="list-disc list-inside text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                {{-- COLUMNA IZQUIERDA: Formulario --}}
                <div class="space-y-8">
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                        <h2 class="text-xl font-semibold mb-4 text-gray-800 flex items-center">
                            <span class="bg-green-100 text-green-700 w-8 h-8 rounded-full flex items-center justify-center text-sm mr-3 font-bold">1</span>
                            Datos de Envío
                        </h2>
                        
                        {{-- EL FORMULARIO INICIA AQUÍ --}}
                        <form id="payment-form" action="{{ route('pedido.store') }}" method="POST" class="space-y-4">
                            @csrf
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Nombre</label>
                                    <input type="text" value="{{ Auth::user()->nombre_completo }}" class="w-full rounded-lg border-gray-300 bg-gray-100 cursor-not-allowed" readonly>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Teléfono <span class="text-red-500">*</span></label>
                                    <input type="tel" name="telefono" value="{{ old('telefono') }}" class="w-full rounded-lg border-gray-300 focus:ring-green-500 focus:border-green-500" placeholder="999 999 999" required>
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Dirección <span class="text-red-500">*</span></label>
                                <input type="text" name="direccion" value="{{ old('direccion') }}" class="w-full rounded-lg border-gray-300 focus:ring-green-500 focus:border-green-500" placeholder="Av. Principal 123" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Referencia</label>
                                <input type="text" name="referencia" value="{{ old('referencia') }}" class="w-full rounded-lg border-gray-300 focus:ring-green-500 focus:border-green-500" placeholder="Frente al parque...">
                            </div>
                        </form>
                    </div>

                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                        <h2 class="text-xl font-semibold mb-4 text-gray-800 flex items-center">
                            <span class="bg-green-100 text-green-700 w-8 h-8 rounded-full flex items-center justify-center text-sm mr-3 font-bold">2</span>
                            Pago Seguro
                        </h2>
                        <div class="p-4 border border-green-200 bg-green-50 rounded-lg flex items-center text-green-800">
                            <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <span class="text-sm font-medium">Tarjeta de Crédito / Débito (Simulado)</span>
                        </div>
                    </div>
                </div>

                {{-- COLUMNA DERECHA: Resumen y Botón --}}
                <div class="lg:pl-8">
                    <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-100 sticky top-24">
                        <h2 class="text-lg font-bold text-gray-900 mb-6">Resumen</h2>
                        
                        {{-- Items (Resumidos) --}}
                        <div class="space-y-3 mb-6 max-h-60 overflow-y-auto">
                            @foreach ($carrito as $item)
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-600 truncate w-2/3">{{ $item->nombre }} (x{{ $item->pivot->cantidad }})</span>
                                    <span class="font-medium text-gray-900">S/{{ number_format(($item->precio_oferta ?? $item->precio) * $item->pivot->cantidad, 2) }}</span>
                                </div>
                            @endforeach
                        </div>

                        <div class="border-t border-gray-100 pt-4 space-y-2">
                            <div class="flex justify-between text-gray-600"><span>Subtotal</span><span>S/{{ number_format($subtotal, 2) }}</span></div>
                            <div class="flex justify-between text-gray-600"><span>Envío</span><span>S/{{ number_format($envio, 2) }}</span></div>
                            <div class="flex justify-between text-xl font-bold text-gray-900 pt-2 border-t border-gray-100 mt-2">
                                <span>Total a Pagar</span>
                                <span>S/{{ number_format($total, 2) }}</span>
                            </div>
                        </div>

                        {{-- BOTÓN DE ACCIÓN (Fuera del form, pero vinculado por ID) --}}
                        <button type="submit" form="payment-form" 
                                onclick="this.innerText='Procesando...'; this.disabled=true; document.getElementById('payment-form').submit();"
                                class="w-full mt-6 bg-green-600 text-white py-4 rounded-xl font-bold text-lg hover:bg-green-700 shadow-lg transition-all transform active:scale-95">
                            Pagar S/{{ number_format($total, 2) }}
                        </button>
                        
                        <p class="text-xs text-center text-gray-400 mt-4">🔒 Transacción encriptada</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
