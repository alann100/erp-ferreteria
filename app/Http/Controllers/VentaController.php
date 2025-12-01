<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Venta;
use App\Models\DetalleVenta;
use App\Models\Cliente;
use App\Models\Producto;
use Illuminate\Support\Facades\DB;

class VentaController extends Controller
{
    /**
     * Mostrar todas las ventas
     */
    public function index()
    {
        $ventas = Venta::with('cliente')->orderBy('ven_cod', 'desc')->get();
        $user = session('usuario');
        
        // Productos con stock bajo
        $productosStockBajo = Producto::whereColumn('pro_stock', '<=', 'pro_stock_minimo')->get();
        $notificacionesCount = $productosStockBajo->count();
        
        return view('ventas.index', compact('ventas', 'user', 'productosStockBajo', 'notificacionesCount'));
    }

    /**
     * Formulario para crear nueva venta
     */
    public function create()
    {
        $user = session('usuario');
        $clientes = Cliente::where('cli_estado', 'ACTIVO')->get();
        $productos = Producto::where('pro_estado', 'ACTIVO')->where('pro_stock', '>', 0)->get();
        
        return view('ventas.create', compact('user', 'clientes', 'productos'));
    }

    /**
     * Guardar nueva venta
     */
    public function store(Request $request)
    {
        $request->validate([
            'cli_id' => 'required|exists:cliente,cli_id',
            'ven_fecha' => 'required|date',
            'productos' => 'required|array|min:1',
            'productos.*.pro_id' => 'required|exists:producto,pro_id',
            'productos.*.cantidad' => 'required|integer|min:1',
            'productos.*.precio' => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();
        try {
            // Verificar stock disponible
            foreach ($request->productos as $prod) {
                $producto = Producto::find($prod['pro_id']);
                if ($producto->pro_stock < $prod['cantidad']) {
                    return back()->with('error', "Stock insuficiente para el producto: {$producto->pro_nombre}");
                }
            }

            // Crear la venta
            $venta = Venta::create([
                'cli_id' => $request->cli_id,
                'ven_fecha' => $request->ven_fecha,
                'ven_total' => 0,
                'ven_estado' => 'COMPLETADA',
            ]);

            $total = 0;

            // Guardar detalles y actualizar stock
            foreach ($request->productos as $prod) {
                $subtotal = $prod['cantidad'] * $prod['precio'];
                $total += $subtotal;

                DetalleVenta::create([
                    'ven_cod' => $venta->ven_cod,
                    'pro_id' => $prod['pro_id'],
                    'det_cantidad' => $prod['cantidad'],
                    'det_precio' => $prod['precio'],
                    'det_subtotal' => $subtotal,
                ]);

                // Reducir stock del producto
                $producto = Producto::find($prod['pro_id']);
                $producto->pro_stock -= $prod['cantidad'];
                $producto->save();
            }

            // Actualizar total de la venta
            $venta->ven_total = $total;
            $venta->save();

            DB::commit();
            return redirect()->route('ventas.index')
                ->with('success', 'Venta registrada exitosamente.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error al registrar la venta: ' . $e->getMessage());
        }
    }

    /**
     * Ver detalle de una venta
     */
    public function detalle($id)
    {
        $venta = Venta::with(['cliente', 'detalles.producto'])->findOrFail($id);
        $user = session('usuario');
        
        return view('ventas.detalle', compact('venta', 'user'));
    }

    /**
     * Anular una venta
     */
    public function anular(Request $request, $id)
    {
        $venta = Venta::findOrFail($id);

        if ($venta->ven_estado === 'COMPLETADA') {
            $venta->ven_estado = 'PENDIENTE';
            $mensaje = 'Venta marcada como pendiente.';
            
            // Restaurar stock
            foreach ($venta->detalles as $detalle) {
                $producto = Producto::find($detalle->pro_id);
                $producto->pro_stock += $detalle->det_cantidad;
                $producto->save();
            }
        } else {
            $venta->ven_estado = 'COMPLETADA';
            $mensaje = 'Venta completada correctamente.';
            
            // Reducir stock
            foreach ($venta->detalles as $detalle) {
                $producto = Producto::find($detalle->pro_id);
                $producto->pro_stock -= $detalle->det_cantidad;
                $producto->save();
            }
        }

        $venta->save();

        return redirect()->route('ventas.index')
            ->with('success', $mensaje);
    }
}
