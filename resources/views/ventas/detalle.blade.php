<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ERP Ferretería - Detalle de Venta</title>
<link rel="icon" href="https://img.icons8.com/ios-filled/50/2563EB/hammer.png" type="image/png">
<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Tailwind -->
<script src="https://cdn.tailwindcss.com"></script>
<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
<style>
/* Sidebar */
.sidebar { background-color: #1D4ED8; min-height: 100vh; display: flex; flex-direction: column; justify-content: space-between; }
.sidebar a { color: #fff; font-weight: 500; display: flex; align-items: center; padding: 12px 20px; border-radius: 0.5rem; transition: all 0.3s ease; font-style: italic; }
.sidebar a:hover { background-color: #2563EB; text-decoration: none; transform: translateX(5px); }
.sidebar .active { background-color: #2563EB; box-shadow: 0 0 10px rgba(255,255,255,0.3); }
.sidebar i { margin-right: 12px; }
.sidebar .sidebar-header { text-align: center; margin-bottom: 1rem; padding: 1rem; border-radius: 1rem; background: linear-gradient(to right, #1E40AF, #2563EB); box-shadow: 0 4px 10px rgba(0,0,0,0.2); }
.sidebar .sidebar-header img { width: 50px; height: 50px; background: #fff; padding: 6px; border-radius: 50%; transition: transform 0.3s; }
.sidebar .sidebar-header img:hover { transform: rotate(15deg); }
.sidebar .sidebar-footer { text-align: center; font-size: 0.85rem; color: rgba(255,255,255,0.6); padding: 10px 0; font-style: italic; }

/* Header superior */
.header-top { background-color: #fff; padding: 12px 20px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 4px 12px rgba(0,0,0,0.1); flex-wrap: wrap; border-bottom: 2px solid #3b82f6; font-style: italic; }
.header-top .logo-title { display: flex; align-items: center; gap: 8px; }
.header-top .logo-title img { width: 45px; height: 45px; transition: transform 0.3s ease; }
.header-top .logo-title img:hover { transform: rotate(20deg); }

/* Card y formulario */
.card { border-radius: 1rem; }
.info-box { background: linear-gradient(135deg, #e0f2fe 0%, #bae6fd 100%); padding: 20px; border-radius: 1rem; margin-bottom: 20px; }
.info-box .info-item { margin-bottom: 10px; }
.info-box .info-label { font-weight: 600; color: #1e40af; }
.table-hover tbody tr:hover { background: linear-gradient(to right, #f0f9ff, #bae6fd); }

/* Estilos para impresión */
@media print {
  .sidebar, .header-top, .btn { display: none !important; }
  .card { box-shadow: none !important; border: 1px solid #ddd; }
}
</style>
</head>
<body class="bg-gray-100">
<div class="d-flex flex-column flex-lg-row">
  <!-- Sidebar -->
  <aside class="sidebar p-4 flex-shrink-0" style="width: 260px;">
    <div>
      <div class="sidebar-header mb-4">
        <div class="d-flex justify-content-center align-items-center mb-2">
          <img src="https://img.icons8.com/ios-filled/50/2563EB/hammer.png" alt="Logo">
          <h3 class="text-white fw-bold mb-0 ms-2">ERP Ferretería</h3>
        </div>
        <small class="text-white-50 fw-light">Sistema de Gestión</small>
      </div>
      <hr>
      <ul class="nav flex-column gap-2">
        <li><a href="{{ route('dashboard') }}" class="nav-link"><i class="fas fa-home"></i> Dashboard</a></li>
        <li><a href="{{ route('productos.index') }}" class="nav-link"><i class="fas fa-box-open"></i> Productos</a></li>
        <li><a href="{{ route('inventario.index') }}" class="nav-link"><i class="fas fa-warehouse"></i> Inventario</a></li>
        <li><a href="{{ route('ventas.index') }}" class="nav-link active"><i class="fas fa-shopping-cart"></i> Ventas</a></li>
        <li><a href="{{ route('compras.index') }}" class="nav-link"><i class="fas fa-cart-plus"></i> Compras</a></li>
        <li><a href="{{ route('clientes.index') }}" class="nav-link"><i class="fas fa-users"></i> Clientes</a></li>
        <li><a href="{{ route('proveedores.index') }}" class="nav-link"><i class="fas fa-truck"></i> Proveedores</a></li>
        <li><a href="#" class="nav-link"><i class="fas fa-chart-line"></i> Reportes</a></li>
      </ul>
    </div>
    <div class="sidebar-footer">© 2025 ERP FERRETERÍA</div>
  </aside>

  <!-- Main content -->
  <div class="flex-fill">
    <!-- Header superior -->
    <header class="header-top">
      <div class="logo-title">
        <img src="https://img.icons8.com/ios-filled/50/2563EB/receipt.png" alt="Logo Venta">
        <h5 class="mb-0 fw-bold">DETALLE DE VENTA</h5>
      </div>
      <div class="d-flex align-items-center gap-3">
        <span class="text-gray-600 fw-semibold">
          <i class="fas fa-calendar-day"></i>
          {{ \Carbon\Carbon::now()->locale('es')->isoFormat('dddd, DD [de] MMMM [de] YYYY') }}
        </span>
        <div class="dropdown">
          <a href="#" class="text-dark text-decoration-none dropdown-toggle d-flex align-items-center" id="userMenu" data-bs-toggle="dropdown">
            <i class="fas fa-user-circle fa-2x me-1"></i> {{ session('usuario')->usu_nombre ?? 'Invitado' }}
          </a>
          <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userMenu">
            <li><a class="dropdown-item" href="#"><i class="fas fa-user me-2"></i> Perfil</a></li>
            <li><a class="dropdown-item" href="{{ route('logout') }}"><i class="fas fa-sign-out-alt me-2"></i> Cerrar sesión</a></li>
          </ul>
        </div>
      </div>
    </header>

    <!-- Contenido -->
    <main class="p-4" style="min-height: calc(100vh - 70px);">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold text-gray-700"><i class="fas fa-file-invoice me-2"></i> Factura V-{{ str_pad($venta->ven_cod, 3, '0', STR_PAD_LEFT) }}</h4>
        <a href="{{ route('ventas.index') }}" class="btn btn-secondary">
          <i class="fas fa-arrow-left me-1"></i> Volver
        </a>
      </div>

      <!-- Información de la Venta -->
      <div class="card shadow-sm mb-4">
        <div class="card-body">
          <div class="info-box">
            <div class="row">
              <div class="col-md-6">
                <div class="info-item">
                  <span class="info-label"><i class="fas fa-hashtag me-1"></i> Nº Factura:</span>
                  <span class="ms-2 fw-bold">V-{{ str_pad($venta->ven_cod, 3, '0', STR_PAD_LEFT) }}</span>
                </div>
                <div class="info-item">
                  <span class="info-label"><i class="fas fa-calendar me-1"></i> Fecha:</span>
                  <span class="ms-2">{{ \Carbon\Carbon::parse($venta->ven_fecha)->format('d/m/Y') }}</span>
                </div>
                <div class="info-item">
                  <span class="info-label"><i class="fas fa-user me-1"></i> Cliente:</span>
                  <span class="ms-2">{{ $venta->cliente->cli_nombre }} {{ $venta->cliente->cli_apellido }}</span>
                </div>
              </div>
              <div class="col-md-6">
                <div class="info-item">
                  <span class="info-label"><i class="fas fa-id-card me-1"></i> CI:</span>
                  <span class="ms-2">{{ $venta->cliente->cli_ci ?? 'N/A' }}</span>
                </div>
                <div class="info-item">
                  <span class="info-label"><i class="fas fa-phone me-1"></i> Teléfono:</span>
                  <span class="ms-2">{{ $venta->cliente->cli_tel }}</span>
                </div>
                <div class="info-item">
                  <span class="info-label"><i class="fas fa-envelope me-1"></i> Email:</span>
                  <span class="ms-2">{{ $venta->cliente->cli_email }}</span>
                </div>
                <div class="info-item">
                  <span class="info-label"><i class="fas fa-toggle-on me-1"></i> Estado:</span>
                  <span class="badge {{ $venta->ven_estado === 'COMPLETADA' ? 'bg-success' : 'bg-warning' }} ms-2">
                    {{ $venta->ven_estado }}
                  </span>
                </div>
              </div>
            </div>
          </div>

          <!-- Detalle de Productos -->
          <h5 class="fw-bold mb-3"><i class="fas fa-list me-2"></i> Productos Vendidos</h5>
          <div class="table-responsive">
            <table class="table table-hover align-middle">
              <thead class="table-primary">
                <tr>
                  <th>Producto</th>
                  <th>Categoría</th>
                  <th class="text-center">Cantidad</th>
                  <th class="text-end">Precio Unit. (Gs.)</th>
                  <th class="text-end">Subtotal (Gs.)</th>
                </tr>
              </thead>
              <tbody>
                @foreach($venta->detalles as $detalle)
                <tr>
                  <td><i class="fas fa-box text-primary me-2"></i>{{ $detalle->producto->pro_nombre }}</td>
                  <td><span class="badge bg-info">{{ $detalle->producto->pro_categoria }}</span></td>
                  <td class="text-center fw-bold">{{ $detalle->det_cantidad }}</td>
                  <td class="text-end">{{ number_format($detalle->det_precio, 0, ',', '.') }}</td>
                  <td class="text-end fw-bold text-success">{{ number_format($detalle->det_subtotal, 0, ',', '.') }}</td>
                </tr>
                @endforeach
              </tbody>
              <tfoot>
                <tr class="table-light">
                  <td colspan="4" class="text-end fw-bold fs-5">TOTAL:</td>
                  <td class="text-end fw-bold fs-5 text-success">Gs. {{ number_format($venta->ven_total, 0, ',', '.') }}</td>
                </tr>
              </tfoot>
            </table>
          </div>
        </div>
      </div>

      <!-- Botón Imprimir -->
      <div class="text-end">
        <button class="btn btn-primary" onclick="window.print()">
          <i class="fas fa-print me-1"></i> Imprimir Factura
        </button>
      </div>
    </main>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
