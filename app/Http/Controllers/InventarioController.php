<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;
use Illuminate\Support\Facades\DB;

class InventarioController extends Controller
{
    /**
     * Mostrar el inventario completo
     */
    public function index()
    {
        $productos = Producto::where('pro_estado', 'ACTIVO')->get();
        $user = session('usuario');

        // Productos con stock bajo
        $productosStockBajo = Producto::whereColumn('pro_stock', '<=', 'pro_stock_minimo')
            ->where('pro_estado', 'ACTIVO')
            ->get();
        
        $notificacionesCount = $productosStockBajo->count();

        // Estadísticas
        $totalProductos = Producto::where('pro_estado', 'ACTIVO')->count();
        $stockBajoCount = $productosStockBajo->count();
        $valorTotal = Producto::where('pro_estado', 'ACTIVO')
            ->sum(DB::raw('pro_precio * pro_stock'));

        return view('inventario.index', compact(
            'productos', 
            'user', 
            'productosStockBajo', 
            'notificacionesCount',
            'totalProductos',
            'stockBajoCount',
            'valorTotal'
        ));
    }

    /**
     * Reabastecer producto
     */
    public function reabastecer(Request $request, $id)
    {
        $producto = Producto::findOrFail($id);
        
        $request->validate([
            'cantidad' => 'required|integer|min:1'
        ]);

        $producto->pro_stock += $request->cantidad;
        $producto->save();

        return redirect()->route('inventario.index')
            ->with('success', 'Stock reabastecido correctamente.');
    }
}
