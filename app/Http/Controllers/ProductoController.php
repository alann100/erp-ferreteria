<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;
use Illuminate\Support\Facades\DB;

class ProductoController extends Controller
{
    /**
     * Mostrar todos los productos
     */
    public function index()
    {
        $productos = Producto::all();
        $user = session('usuario');

        // Productos con stock bajo (<= stock mínimo)
        $productosStockBajo = Producto::whereColumn('pro_stock', '<=', 'pro_stock_minimo')->get();
        $notificacionesCount = $productosStockBajo->count();

        return view('productos.index', compact('productos', 'user', 'productosStockBajo', 'notificacionesCount'));
    }

    /**
     * Formulario para crear nuevo producto
     */
    public function create()
    {
        $user = session('usuario');
        return view('productos.create', compact('user'));
    }

    /**
     * Guardar nuevo producto
     */
    public function store(Request $request)
    {
        $request->validate([
            'pro_nombre' => 'required|string|max:255',
            'pro_categoria' => 'nullable|string|max:50',
            'pro_precio' => 'required|numeric',
            'pro_stock'  => 'required|integer',
            'pro_stock_minimo' => 'nullable|integer',
        ]);

        // Ajustar la secuencia para pro_id al máximo actual de la tabla
        $maxId = DB::table('producto')->max('pro_id');
        DB::statement("SELECT setval('producto_pro_id_seq', COALESCE($maxId, 0))");

        Producto::create([
            'pro_nombre' => $request->pro_nombre,
            'pro_categoria' => $request->pro_categoria ?? 'GENERAL',
            'pro_precio' => $request->pro_precio,
            'pro_stock'  => $request->pro_stock,
            'pro_stock_minimo' => $request->pro_stock_minimo ?? 5,
            'pro_estado' => 'ACTIVO', // por defecto
        ]);

        return redirect()->route('productos.index')
            ->with('success', 'Producto añadido con éxito.');
    }

    /**
     * Formulario para editar producto existente
     */
    public function edit($id)
    {
        $producto = Producto::findOrFail($id);
        $user = session('usuario');
        return view('productos.edit', compact('producto', 'user'));
    }

    /**
     * Actualizar producto existente
     */
    public function update(Request $request, $id)
    {
        $producto = Producto::findOrFail($id);

        $request->validate([
            'pro_nombre' => 'required|string|max:100',
            'pro_categoria' => 'nullable|string|max:50',
            'pro_precio' => 'required|numeric',
            'pro_stock'  => 'required|integer',
            'pro_stock_minimo' => 'nullable|integer'
        ]);

        $producto->update([
            'pro_nombre' => $request->pro_nombre,
            'pro_categoria' => $request->pro_categoria ?? 'GENERAL',
            'pro_precio' => $request->pro_precio,
            'pro_stock'  => $request->pro_stock,
            'pro_stock_minimo' => $request->pro_stock_minimo ?? 5,
        ]);

        return redirect()->route('productos.index')
            ->with('success', 'Producto actualizado correctamente.');
    }

    /**
     * Cambiar estado de producto: Anular o Activar
     */
    public function anular(Request $request, $id)
    {
        $producto = Producto::findOrFail($id);
        $accion = $request->input('accion');

        if ($accion === 'anular' && $producto->pro_estado === 'ACTIVO') {
            $producto->pro_estado = 'ANULADO';
            $mensaje = 'Producto anulado correctamente.';
        } elseif ($accion === 'activar' && $producto->pro_estado === 'ANULADO') {
            $producto->pro_estado = 'ACTIVO';
            $mensaje = 'Producto activado correctamente.';
        } else {
            return redirect()->route('productos.index')
                ->with('success', 'No se pudo realizar la acción. El producto ya está en el estado actual.');
        }

        $producto->save();

        return redirect()->route('productos.index')
            ->with('success', $mensaje);
    }

    /**
     * control de notificaciones
     */
    public function stockBajoAjax()
    {
        $productos = Producto::whereColumn('pro_stock', '<=', 'pro_stock_minimo')->get();
        return response()->json([
            'count' => $productos->count(),
            'items' => $productos->map(fn($p) => ['nombre' => $p->pro_nombre, 'stock' => $p->pro_stock])
        ]);
    }
}
