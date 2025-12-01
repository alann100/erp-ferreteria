<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ERP Ferretería - Inventario</title>
<link rel="icon" href="https://img.icons8.com/ios-filled/50/2563EB/hammer.png" type="image/png">
<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Tailwind -->
<script src="https://cdn.tailwindcss.com"></script>
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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

/* Cards de estadísticas */
.stat-card {
  border-radius: 1rem;
  transition: transform 0.3s ease;
}
.stat-card:hover {
  transform: translateY(-5px);
}

/* Tabla de productos con stock bajo */
.stock-bajo-item {
  background: #fff;
  border-left: 4px solid #ef4444;
  transition: all 0.3s ease;
}
.stock-bajo-item:hover {
  transform: translateX(5px);
  box-shadow: 0 4px 12px rgba(0,0,0,0.1);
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
        <li><a href="{{ route('inventario.index') }}" class="nav-link active"><i class="fas fa-warehouse"></i> Inventario</a></li>
         <li><a href="{{ route('ventas.index') }}" class="nav-link active"><i class="fas fa-shopping-cart"></i> Ventas</a></li>
        <li><a href="{{ route('compras.index') }}" class="nav-link active"><i class="fas fa-cart-plus"></i> Compras</a></li>
        <li><a href="{{ route('clientes.index') }}" class="nav-link"><i class="fas fa-users"></i> Clientes</a></li>
        <li><a href="{{ route('proveedores.index') }}" class="nav-link"><i class="fas fa-truck"></i> Proveedores</a></li>
        <li><a href="{{ route('reportes.index') }}" class="nav-link"><i class="fas fa-chart-line"></i> Reportes</a></li>
      </ul>
    </div>
    <div class="sidebar-footer">© 2025 ERP FERRETERÍA</div>
  </aside>

  <!-- Main content -->
  <div class="flex-fill">
    <!-- Header superior -->
    <header class="header-top">
      <div class="logo-title">
        <img src="https://img.icons8.com/ios-filled/50/2563EB/screw.png" alt="Logo Ferreteria">
        <h5 class="mb-0 fw-bold">RAPIDEZ EN EL SERVICIO</h5>
      </div>
      <div class="d-flex align-items-center gap-3">
        <span class="text-gray-600 fw-semibold">
          <i class="fas fa-calendar-day"></i>
          {{ \Carbon\Carbon::now()->locale('es')->isoFormat('dddd, DD [de] MMMM [de] YYYY') }}
        </span>

        <!-- Notificaciones stock bajo -->
        <div class="dropdown">
          <button class="btn btn-light position-relative" type="button" id="dropdownNotificaciones" data-bs-toggle="dropdown">
            <i class="fas fa-bell"></i>
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                {{ $notificacionesCount ?? 0 }}
            </span>
          </button>
          <ul class="dropdown-menu dropdown-menu-end p-2" aria-labelledby="dropdownNotificaciones" style="min-width: 300px;">
            <li class="fw-bold mb-2">Notificaciones de Stock Bajo</li>
            @forelse(($productosStockBajo ?? []) as $producto)
              <li class="dropdown-item small text-danger">
                <i class="fas fa-exclamation-triangle me-1"></i>
                El producto <strong>{{ $producto->pro_nombre }}</strong> tiene stock bajo ({{ $producto->pro_stock }} unidades)
                <br><small>Se recomienda realizar una compra</small>
              </li>
            @empty
              <li class="dropdown-item small text-success">No hay productos con stock bajo</li>
            @endforelse
          </ul>
        </div>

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

    <main class="p-4" style="min-height: calc(100vh - 70px);">
      <div class="mb-4">
        <h4 class="fw-bold text-gray-700 mb-0">Inventario</h4>
        <p class="text-muted mb-0">Control de stock y alertas</p>
      </div>

      <!-- Cards de estadísticas -->
      <div class="row g-3 mb-4">
        <div class="col-12 col-md-4">
          <div class="card stat-card shadow-sm border-0 p-3">
            <div class="d-flex align-items-center justify-content-between">
              <div>
                <p class="text-muted mb-1 small">Total Productos</p>
                <h3 class="fw-bold mb-0 text-primary">{{ $totalProductos }}</h3>
              </div>
              <div class="bg-primary bg-opacity-10 p-3 rounded-circle">
                <i class="fas fa-boxes fa-2x text-primary"></i>
              </div>
            </div>
          </div>
        </div>

        <div class="col-12 col-md-4">
          <div class="card stat-card shadow-sm border-0 p-3">
            <div class="d-flex align-items-center justify-content-between">
              <div>
                <p class="text-muted mb-1 small">Stock Bajo</p>
                <h3 class="fw-bold mb-0 text-danger">{{ $stockBajoCount }}</h3>
              </div>
              <div class="bg-danger bg-opacity-10 p-3 rounded-circle">
                <i class="fas fa-exclamation-triangle fa-2x text-danger"></i>
              </div>
            </div>
          </div>
        </div>

        <div class="col-12 col-md-4">
          <div class="card stat-card shadow-sm border-0 p-3">
            <div class="d-flex align-items-center justify-content-between">
              <div>
                <p class="text-muted mb-1 small">Valor Total</p>
                <h3 class="fw-bold mb-0 text-success">Gs. {{ number_format($valorTotal, 0, ',', '.') }}</h3>
              </div>
              <div class="bg-success bg-opacity-10 p-3 rounded-circle">
                <i class="fas fa-dollar-sign fa-2x text-success"></i>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Productos con Stock Bajo -->
      <div class="bg-white p-4 rounded-3 shadow-sm mb-4">
        <h5 class="fw-bold mb-3"><i class="fas fa-exclamation-circle text-danger me-2"></i> Productos con Stock Bajo</h5>
        @forelse($productosStockBajo as $producto)
        <div class="stock-bajo-item p-3 mb-3 rounded">
          <div class="d-flex justify-content-between align-items-center">
            <div class="flex-grow-1">
              <h6 class="fw-bold mb-1">{{ $producto->pro_nombre }}</h6>
              <p class="text-muted mb-0 small">
                Stock actual: <span class="fw-bold text-danger">{{ $producto->pro_stock }}</span> | 
                Mínimo: <span class="fw-bold">{{ $producto->pro_stock_minimo }}</span>
              </p>
            </div>
            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalReabastecer"
                onclick="setProducto({{ $producto->pro_id }}, '{{ $producto->pro_nombre }}')">
              <i class="fas fa-plus me-1"></i> Reabastecer
            </button>
          </div>
        </div>
        @empty
        <div class="alert alert-success mb-0">
          <i class="fas fa-check-circle me-2"></i> No hay productos con stock bajo
        </div>
        @endforelse
      </div>

      <!-- Listado completo de inventario -->
      <div class="bg-white p-4 rounded-3 shadow-sm">
        <h5 class="fw-bold mb-3"><i class="fas fa-list me-2"></i> Inventario Completo</h5>
        <div class="table-responsive">
          <table class="table table-hover align-middle">
            <thead class="table-light">
              <tr>
                <th>ID</th>
                <th>Producto</th>
                <th>Categoría</th>
                <th>Precio</th>
                <th>Stock</th>
                <th>Stock Mínimo</th>
                <th>Estado</th>
                <th>Acciones</th>
              </tr>
            </thead>
            <tbody>
              @foreach($productos as $p)
              <tr>
                <td>{{ $p->pro_id }}</td>
                <td class="fw-semibold">{{ $p->pro_nombre }}</td>
                <td>{{ $p->pro_categoria }}</td>
                <td>Gs. {{ number_format($p->pro_precio, 0, ',', '.') }}</td>
                <td>
                  <span class="badge {{ $p->pro_stock <= $p->pro_stock_minimo ? 'bg-danger' : 'bg-success' }}">
                    {{ $p->pro_stock }}
                  </span>
                </td>
                <td>{{ $p->pro_stock_minimo }}</td>
                <td>
                  <span class="badge {{ $p->pro_estado === 'ACTIVO' ? 'bg-success' : 'bg-secondary' }}">
                    {{ $p->pro_estado }}
                  </span>
                </td>
                <td>
                  <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modalReabastecer"
                      onclick="setProducto({{ $p->pro_id }}, '{{ $p->pro_nombre }}')">
                    <i class="fas fa-plus"></i>
                  </button>
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </main>
  </div>
</div>

<!-- Modal Reabastecer -->
<div class="modal fade" id="modalReabastecer" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title"><i class="fas fa-plus-circle me-1"></i> Reabastecer Stock</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form id="formReabastecer" method="POST">
            @csrf
            <div class="mb-3">
              <label class="form-label fw-semibold">Producto</label>
              <input type="text" id="producto_nombre" class="form-control" readonly>
            </div>
            <div class="mb-3">
              <label class="form-label fw-semibold">Cantidad a agregar</label>
              <input type="number" name="cantidad" class="form-control" min="1" required>
            </div>
        </form>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        <button type="submit" form="formReabastecer" class="btn btn-success">Confirmar</button>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- SweetAlert2 para mensajes de éxito -->
@if(session('success'))
<script>
Swal.fire({
    icon: 'success',
    title: '¡Éxito!',
    text: '{{ session('success') }}',
    timer: 2000,
    timerProgressBar: true,
    showConfirmButton: false,
    position: 'top'
});
</script>
@endif

<script>
function setProducto(id, nombre) {
    document.getElementById('producto_nombre').value = nombre;
    document.getElementById('formReabastecer').action = '/inventario/' + id + '/reabastecer';
}
</script>
</body>
</html>
