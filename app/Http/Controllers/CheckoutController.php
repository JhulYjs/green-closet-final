<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Obtener items del carrito usando la relación correcta del modelo User
        $carrito = $user->carrito;
        
        if ($carrito->isEmpty()) {
            return redirect()->route('coleccion')->with('error', 'Tu carrito está vacío.');
        }

        // Calcular totales
        $subtotal = 0;
        foreach ($carrito as $item) {
            $precio = $item->precio_oferta ?? $item->precio;
            $cantidad = $item->pivot->cantidad ?? 1;
            $subtotal += $precio * $cantidad;
        }
        
        $envio = 15.00; // Costo fijo de envío (ejemplo)
        $total = $subtotal + $envio;

        return view('pages.checkout', compact('carrito', 'subtotal', 'envio', 'total', 'user'));
    }
}
