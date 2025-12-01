<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Venta;
use App\Models\Compra;
use App\Models\Producto;
use App\Models\Cliente;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReporteController extends Controller
{
    public function index()
    {
        $user = session('usuario');
        
        // Productos con stock bajo
        $productosStockBajo = Producto::whereColumn('pro_stock', '<=', 'pro_stock_minimo')->get();
        $notificacionesCount = $productosStockBajo->count();

        // Ingresos mensuales del año actual (ventas)
        $ingresosMensuales = [];
        for ($mes = 1; $mes <= 12; $mes++) {
            $total = Venta::whereYear('ven_fecha', date('Y'))
                ->whereMonth('ven_fecha', $mes)
                ->where('ven_estado', 'COMPLETADA')
                ->sum('ven_total');
            $ingresosMensuales[] = $total;
        }

        // Ventas por categoría
        $ventasPorCategoria = DB::table('detalle_venta')
            ->join('producto', 'detalle_venta.pro_id', '=', 'producto.pro_id')
            ->join('ventas', 'detalle_venta.ven_cod', '=', 'ventas.ven_cod')
            ->where('ventas.ven_estado', 'COMPLETADA')
            ->select('producto.pro_categoria', DB::raw('SUM(detalle_venta.det_subtotal) as total'))
            ->groupBy('producto.pro_categoria')
            ->get();

        // Productos más vendidos (top 5)
        $productosMasVendidos = DB::table('detalle_venta')
            ->join('producto', 'detalle_venta.pro_id', '=', 'producto.pro_id')
            ->join('ventas', 'detalle_venta.ven_cod', '=', 'ventas.ven_cod')
            ->where('ventas.ven_estado', 'COMPLETADA')
            ->select(
                'producto.pro_nombre',
                DB::raw('SUM(detalle_venta.det_cantidad) as cantidad_vendida'),
                DB::raw('SUM(detalle_venta.det_subtotal) as total_vendido')
            )
            ->groupBy('producto.pro_id', 'producto.pro_nombre')
            ->orderBy('cantidad_vendida', 'desc')
            ->limit(5)
            ->get();

        // Total de ventas del mes actual
        $ventasMesActual = Venta::whereYear('ven_fecha', date('Y'))
            ->whereMonth('ven_fecha', date('m'))
            ->where('ven_estado', 'COMPLETADA')
            ->sum('ven_total');

        // Total de compras del mes actual
        $comprasMesActual = Compra::whereYear('com_fecha', date('Y'))
            ->whereMonth('com_fecha', date('m'))
            ->where('com_estado', 'ACTIVO')
            ->sum('com_total');

        // Total de clientes
        $totalClientes = Cliente::where('cli_estado', 'ACTIVO')->count();

        // Total de productos
        $totalProductos = Producto::where('pro_estado', 'ACTIVO')->count();

        return view('reportes.index', compact(
            'user',
            'productosStockBajo',
            'notificacionesCount',
            'ingresosMensuales',
            'ventasPorCategoria',
            'productosMasVendidos',
            'ventasMesActual',
            'comprasMesActual',
            'totalClientes',
            'totalProductos'
        ));
    }
}

