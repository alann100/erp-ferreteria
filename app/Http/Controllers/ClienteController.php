<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cliente;
use App\Models\Producto;
use Illuminate\Support\Facades\DB;

class ClienteController extends Controller
{
    /**
     * Mostrar todos los clientes
     */
    public function index()
    {
        $clientes = Cliente::all();
        $user = session('usuario');

        // Productos con stock bajo (por ejemplo stock <= 5)
        $productosStockBajo = Producto::whereColumn('pro_stock', '<=', 'pro_stock_minimo')->get();
        $notificacionesCount = $productosStockBajo->count(); // Contar cuantos productos tienen stock bajo

        return view('clientes.index', compact('clientes', 'user', 'productosStockBajo', 'notificacionesCount'));
    }

    /**
     * Formulario para crear nuevo cliente
     */
    public function create()
    {
        $user = session('usuario');
        return view('clientes.create', compact('user'));
    }

    /**
     * Guardar nuevo cliente
     */
    public function store(Request $request)
    {
        $request->validate([
            'cli_nombre' => 'required|string|max:255',
            'cli_apellido' => 'required|string|max:255',
            'cli_ci' => 'nullable|string|max:50',
            'cli_ruc' => 'nullable|string|max:50',
            'cli_tel' => 'required|string|max:50',
            'cli_email' => 'required|email|max:255',
        ]);

        // Ajustar la secuencia para cli_id al máximo actual de la tabla
        $maxId = DB::table('cliente')->max('cli_id');
        DB::statement("SELECT setval('cliente_cli_id_seq', COALESCE($maxId, 0))");

        Cliente::create([
            'cli_nombre' => $request->cli_nombre,
            'cli_apellido' => $request->cli_apellido,
            'cli_ci' => $request->cli_ci,
            'cli_ruc' => $request->cli_ruc,
            'cli_tel' => $request->cli_tel,
            'cli_email' => $request->cli_email,
            'cli_estado' => 'ACTIVO', // por defecto
        ]);

        return redirect()->route('clientes.index')
            ->with('success', 'Cliente agregado exitosamente.');
    }

    /**
     * Formulario para editar cliente
     */
    public function edit($id)
    {
        $cliente = Cliente::findOrFail($id);
        $user = session('usuario');
        return view('clientes.edit', compact('cliente', 'user'));
    }

    /**
     * Actualizar cliente
     */
    public function update(Request $request, $id)
    {
        $cliente = Cliente::findOrFail($id);

        $request->validate([
            'cli_nombre' => 'required|string|max:255',
            'cli_apellido' => 'required|string|max:255',
            'cli_ci' => 'nullable|string|max:50',
            'cli_ruc' => 'nullable|string|max:50',
            'cli_tel' => 'required|string|max:50',
            'cli_email' => 'required|email|max:255',
        ]);

        $cliente->update([
            'cli_nombre' => $request->cli_nombre,
            'cli_apellido' => $request->cli_apellido,
            'cli_ci' => $request->cli_ci,
            'cli_ruc' => $request->cli_ruc,
            'cli_tel' => $request->cli_tel,
            'cli_email' => $request->cli_email,
        ]);

        return redirect()->route('clientes.index')
            ->with('success', 'Cliente actualizado correctamente.');
    }

    /**
     * Cambiar estado del cliente: Anular o Activar
     */
    public function anular(Request $request, $id)
    {
        $cliente = Cliente::findOrFail($id);

        if ($cliente->cli_estado === 'ACTIVO') {
            $cliente->cli_estado = 'ANULADO';
            $mensaje = 'Cliente anulado correctamente.';
        } else {
            $cliente->cli_estado = 'ACTIVO';
            $mensaje = 'Cliente activado correctamente.';
        }

        $cliente->save();

        return redirect()->route('clientes.index')
            ->with('success', $mensaje);
}
}