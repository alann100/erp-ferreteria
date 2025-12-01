<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Compra;
use App\Models\DetalleCompra;
use App\Models\Proveedor;
use App\Models\Producto;
use Illuminate\Support\Facades\DB;

class CompraController extends Controller
{
    /**
     * Mostrar todas las compras
     */
    public function index()
    {
        $compras = Compra::with('proveedor')->orderBy('com_cod', 'desc')->get();
        $user = session('usuario');
        
        // Productos con stock bajo
        $productosStockBajo = Producto::whereColumn('pro_stock', '<=', 'pro_stock_minimo')->get();
        $notificacionesCount = $productosStockBajo->count();
        
        return view('compras.index', compact('compras', 'user', 'productosStockBajo', 'notificacionesCount'));
    }

    /**
     * Formulario para crear nueva compra
     */
    public function create()
    {
        $user = session('usuario');
        $proveedores = Proveedor::where('prov_estado', 'ACTIVO')->get();
        $productos = Producto::where('pro_estado', 'ACTIVO')->get();
        
        return view('compras.create', compact('user', 'proveedores', 'productos'));
    }

    /**
     * Guardar nueva compra
     */
    public function store(Request $request)
    {
        $request->validate([
            'prov_id' => 'required|exists:proveedor,prov_id',
            'com_fecha' => 'required|date',
            'productos' => 'required|array|min:1',
            'productos.*.pro_id' => 'required|exists:producto,pro_id',
            'productos.*.cantidad' => 'required|integer|min:1',
            'productos.*.precio' => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();
        try {
            // Crear la compra
            $compra = Compra::create([
                'prov_id' => $request->prov_id,
                'com_fecha' => $request->com_fecha,
                'com_total' => 0,
                'com_estado' => 'ACTIVO',
            ]);

            $total = 0;

            // Guardar detalles y actualizar stock
            foreach ($request->productos as $prod) {
                $subtotal = $prod['cantidad'] * $prod['precio'];
                $total += $subtotal;

                DetalleCompra::create([
                    'com_cod' => $compra->com_cod,
                    'pro_id' => $prod['pro_id'],
                    'det_cantidad' => $prod['cantidad'],
                    'det_precio' => $prod['precio'],
                    'det_subtotal' => $subtotal,
                ]);

                // Actualizar stock del producto
                $producto = Producto::find($prod['pro_id']);
                $producto->pro_stock += $prod['cantidad'];
                $producto->save();
            }

            // Actualizar total de la compra
            $compra->com_total = $total;
            $compra->save();

            DB::commit();
            return redirect()->route('compras.index')
                ->with('success', 'Compra registrada exitosamente.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error al registrar la compra: ' . $e->getMessage());
        }
    }

    /**
     * Ver detalle de una compra
     */
    public function detalle($id)
    {
        $compra = Compra::with(['proveedor', 'detalles.producto'])->findOrFail($id);
        $user = session('usuario');
        
        return view('compras.detalle', compact('compra', 'user'));
    }

    /**
     * Cambiar estado de la compra: Anular o Activar
     */
    public function anular(Request $request, $id)
    {
        $compra = Compra::findOrFail($id);

        if ($compra->com_estado === 'ACTIVO') {
            $compra->com_estado = 'ANULADO';
            $mensaje = 'Compra anulada correctamente.';
            
            // Revertir stock
            foreach ($compra->detalles as $detalle) {
                $producto = Producto::find($detalle->pro_id);
                $producto->pro_stock -= $detalle->det_cantidad;
                $producto->save();
            }
        } else {
            $compra->com_estado = 'ACTIVO';
            $mensaje = 'Compra activada correctamente.';
            
            // Restaurar stock
            foreach ($compra->detalles as $detalle) {
                $producto = Producto::find($detalle->pro_id);
                $producto->pro_stock += $detalle->det_cantidad;
                $producto->save();
            }
        }

        $compra->save();

        return redirect()->route('compras.index')
            ->with('success', $mensaje);
    }
}
