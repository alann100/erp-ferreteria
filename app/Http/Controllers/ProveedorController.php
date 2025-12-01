<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Proveedor;
use App\Models\Producto;
use Illuminate\Support\Facades\DB;

class ProveedorController extends Controller
{
    /**
     * Mostrar todos los proveedores
     */
    public function index()
    {
        $proveedores = Proveedor::all();
        $user = session('usuario');

        // Productos con stock bajo (por ejemplo stock <= 5)
        $productosStockBajo = Producto::whereColumn('pro_stock', '<=', 'pro_stock_minimo')->get();
        $notificacionesCount = $productosStockBajo->count();

        return view('proveedores.index', compact('proveedores', 'user', 'productosStockBajo', 'notificacionesCount'));
    }

    /**
     * Formulario para crear nuevo proveedor
     */
    public function create()
    {
        $user = session('usuario');
        return view('proveedores.create', compact('user'));
    }

    /**
     * Guardar nuevo proveedor
     */
    public function store(Request $request)
    {
        $request->validate([
            'prov_razon_social' => 'required|string|max:255',
            'prov_direccion' => 'required|string|max:255',
            'prov_tel' => 'required|string|max:50',
            'prov_email' => 'required|email|max:255',
            'prov_ruc' => 'required|string|max:50',
        ]);

        // Ajustar la secuencia para prov_id al máximo actual de la tabla
        $maxId = DB::table('proveedor')->max('prov_id');
        if ($maxId) {
            DB::statement("SELECT setval('proveedor_prov_id_seq', ?)", [$maxId]);
        }

        Proveedor::create([
            'prov_razon_social' => $request->prov_razon_social,
            'prov_direccion' => $request->prov_direccion,
            'prov_tel' => $request->prov_tel,
            'prov_email' => $request->prov_email,
            'prov_ruc' => $request->prov_ruc,
            'prov_estado' => 'ACTIVO', // por defecto
        ]);

        return redirect()->route('proveedores.index')
            ->with('success', 'Proveedor agregado exitosamente.');
    }

    /**
     * Formulario para editar proveedor
     */
    public function edit($id)
    {
        $proveedor = Proveedor::findOrFail($id);
        $user = session('usuario');
        return view('proveedores.edit', compact('proveedor', 'user'));
    }

    /**
     * Actualizar proveedor
     */
    public function update(Request $request, $id)
    {
        $proveedor = Proveedor::findOrFail($id);

        $request->validate([
            'prov_razon_social' => 'required|string|max:255',
            'prov_direccion' => 'required|string|max:255',
            'prov_tel' => 'required|string|max:50',
            'prov_email' => 'required|email|max:255',
            'prov_ruc' => 'required|string|max:50',
        ]);

        $proveedor->update([
            'prov_razon_social' => $request->prov_razon_social,
            'prov_direccion' => $request->prov_direccion,
            'prov_tel' => $request->prov_tel,
            'prov_email' => $request->prov_email,
            'prov_ruc' => $request->prov_ruc,
        ]);

        return redirect()->route('proveedores.index')
            ->with('success', 'Proveedor actualizado correctamente.');
    }

    /**
     * Cambiar estado del proveedor: Anular o Activar
     */
    public function anular(Request $request, $id)
    {
        $proveedor = Proveedor::findOrFail($id);

        if ($proveedor->prov_estado === 'ACTIVO') {
            $proveedor->prov_estado = 'ANULADO';
            $mensaje = 'Proveedor anulado correctamente.';
        } else {
            $proveedor->prov_estado = 'ACTIVO';
            $mensaje = 'Proveedor activado correctamente.';
        }

        $proveedor->save();

        return redirect()->route('proveedores.index')
            ->with('success', $mensaje);
    }
}