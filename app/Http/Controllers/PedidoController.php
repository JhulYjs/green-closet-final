<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\DetallePedido;
use App\Models\Producto;
use App\Models\CarritoUsuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PedidoController extends Controller
{
    public function store(Request $request)
    {
        // Validar datos
        $request->validate([
            'telefono' => 'required|string|min:7',
            'direccion' => 'required|string|min:5',
        ]);

        $user = Auth::user();
        $carritoItems = $user->productosEnCarrito;

        if ($carritoItems->isEmpty()) {
            return redirect()->route('coleccion');
        }

        DB::beginTransaction();
        try {
            // Calcular total
            $subtotal = 0;
            foreach ($carritoItems as $item) {
                $subtotal += ($item->precio_oferta ?? $item->precio) * $item->pivot->cantidad;
            }
            $total = $subtotal + 15.00; // Envío

            // Crear Pedido
            $pedido = Pedido::create([
                'usuario_id' => $user->id,
                'fecha_pedido' => now(),
                'estado' => 'pagado',
                'total' => $total,
                'direccion_envio' => $request->direccion,
                'telefono' => $request->telefono,
            ]);

            // Guardar detalles
            foreach ($carritoItems as $item) {
                DetallePedido::create([
                    'pedido_id' => $pedido->id,
                    'producto_id' => $item->id,
                    'cantidad' => $item->pivot->cantidad,
                    'precio_unitario' => $item->precio_oferta ?? $item->precio,
                ]);
                
                // Marcar como vendido
                $prod = Producto::find($item->id);
                if($prod) {
                    $prod->estado = 'Vendido';
                    $prod->save();
                }
            }

            // Vaciar carrito
            CarritoUsuario::where('usuario_id', $user->id)->delete();

            DB::commit();
            return redirect()->route('pedido.exito', $pedido->id);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Error al procesar: ' . $e->getMessage()]);
        }
    }

    public function exito($id)
    {
        $pedido = Pedido::findOrFail($id);
        if ($pedido->usuario_id !== Auth::id()) abort(403);
        return view('pedidos.exito', compact('pedido'));
    }
    
    public function index() {
        $pedidos = Pedido::where('usuario_id', Auth::id())->with('detalles.producto')->latest()->get();
        return view('pedidos.index', compact('pedidos'));
    }
}
