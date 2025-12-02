<x-app-layout>
    <div class="min-h-screen bg-gray-50 flex flex-col justify-center py-12 sm:px-6 lg:px-8">
        <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
            <div class="bg-white py-8 px-4 shadow sm:rounded-lg sm:px-10 text-center">
                <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-green-100 mb-4">
                    <svg class="h-6 w-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                </div>
                
                <h2 class="text-2xl font-bold text-gray-900 mb-2">¡Pago Exitoso!</h2>
                <p class="text-gray-600 mb-6">Tu pedido #{{ $pedido->id }} ha sido procesado correctamente.</p>
                
                <div class="border-t border-gray-100 pt-4 mb-6">
                    <p class="text-sm text-gray-500">Monto Total</p>
                    <p class="text-3xl font-bold text-gray-900">S/{{ number_format($pedido->total, 2) }}</p>
                </div>

                <div class="space-y-3">
                    <a href="{{ route('mis-pedidos.index') }}" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700 focus:outline-none">
                        Ver Mis Pedidos
                    </a>
                    <a href="{{ route('coleccion') }}" class="w-full flex justify-center py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none">
                        Seguir Comprando
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
