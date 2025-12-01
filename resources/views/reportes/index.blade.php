<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ERP Ferretería - Reportes</title>
<link rel="icon" href="https://img.icons8.com/ios-filled/50/2563EB/hammer.png" type="image/png">
<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Tailwind -->
<script src="https://cdn.tailwindcss.com"></script>
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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

/* Cards de estadísticas */
.stat-card { border-radius: 1rem; transition: transform 0.3s, box-shadow 0.3s; background: white; }
.stat-card:hover { transform: translateY(-5px); box-shadow: 0 8px 20px rgba(0,0,0,0.15); }

/* Gráficos */
.chart-container { background: white; border-radius: 1rem; padding: 1.5rem; box-shadow: 0 2px 10px rgba(0,0,0,0.08); }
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
        <li><a href="{{ route('ventas.index') }}" class="nav-link"><i class="fas fa-shopping-cart"></i> Ventas</a></li>
        <li><a href="{{ route('compras.index') }}" class="nav-link"><i class="fas fa-cart-plus"></i> Compras</a></li>
        <li><a href="{{ route('clientes.index') }}" class="nav-link"><i class="fas fa-users"></i> Clientes</a></li>
        <li><a href="{{ route('proveedores.index') }}" class="nav-link"><i class="fas fa-truck"></i> Proveedores</a></li>
        <li><a href="{{ route('reportes.index') }}" class="nav-link active"><i class="fas fa-chart-line"></i> Reportes</a></li>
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
      <h4 class="mb-2 fw-bold text-gray-700"><i class="fas fa-chart-line me-2"></i> Reportes</h4>
      <p class="text-gray-500 mb-4 fst-italic">Análisis y estadísticas del negocio</p>

      <!-- Cards de resumen -->
      <div class="row g-3 mb-4">
        <div class="col-md-3">
          <div class="stat-card p-3 shadow-sm">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <p class="text-muted mb-1 small">Ventas del Mes</p>
                <h4 class="fw-bold text-success mb-0">Gs. {{ number_format($ventasMesActual, 0, ',', '.') }}</h4>
              </div>
              <i class="fas fa-dollar-sign fa-2x text-success opacity-50"></i>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="stat-card p-3 shadow-sm">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <p class="text-muted mb-1 small">Compras del Mes</p>
                <h4 class="fw-bold text-primary mb-0">Gs. {{ number_format($comprasMesActual, 0, ',', '.') }}</h4>
              </div>
              <i class="fas fa-shopping-cart fa-2x text-primary opacity-50"></i>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="stat-card p-3 shadow-sm">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <p class="text-muted mb-1 small">Total Clientes</p>
                <h4 class="fw-bold text-info mb-0">{{ $totalClientes }}</h4>
              </div>
              <i class="fas fa-users fa-2x text-info opacity-50"></i>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="stat-card p-3 shadow-sm">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <p class="text-muted mb-1 small">Total Productos</p>
                <h4 class="fw-bold text-warning mb-0">{{ $totalProductos }}</h4>
              </div>
              <i class="fas fa-box fa-2x text-warning opacity-50"></i>
            </div>
          </div>
        </div>
      </div>

      <!-- Gráficos -->
      <div class="row g-3 mb-4">
        <!-- Ingresos Mensuales -->
        <div class="col-lg-6">
          <div class="chart-container">
            <h6 class="fw-bold mb-3">Ingresos Mensuales</h6>
            <canvas id="ingresosMensualesChart" style="max-height: 300px;"></canvas>
          </div>
        </div>

        <!-- Ventas por Categoría -->
        <div class="col-lg-6">
          <div class="chart-container">
            <h6 class="fw-bold mb-3">Ventas por Categoría</h6>
            <canvas id="ventasCategoriasChart" style="max-height: 300px;"></canvas>
          </div>
        </div>
      </div>

      <!-- Productos Más Vendidos -->
      <div class="row g-3">
        <div class="col-12">
          <div class="chart-container">
            <h6 class="fw-bold mb-3">Productos Más Vendidos</h6>
            <div class="table-responsive">
              <table class="table table-hover align-middle">
                <thead class="table-light">
                  <tr>
                    <th>Producto</th>
                    <th class="text-center">Unidades Vendidas</th>
                    <th class="text-end">Total Vendido (Gs.)</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse($productosMasVendidos as $producto)
                  <tr>
                    <td>
                      <i class="fas fa-box text-primary me-2"></i>
                      <strong>{{ $producto->pro_nombre }}</strong>
                    </td>
                    <td class="text-center">
                      <span class="badge bg-info">{{ $producto->cantidad_vendida }} unidades</span>
                    </td>
                    <td class="text-end fw-bold text-success">
                      Gs. {{ number_format($producto->total_vendido, 0, ',', '.') }}
                    </td>
                  </tr>
                  @empty
                  <tr>
                    <td colspan="3" class="text-center text-muted">No hay datos disponibles</td>
                  </tr>
                  @endforelse
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </main>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Ingresos Mensuales
const ctxIngresos = document.getElementById('ingresosMensualesChart').getContext('2d');
new Chart(ctxIngresos, {
    type: 'bar',
    data: {
        labels: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
        datasets: [{
            label: 'Ingresos (Gs.)',
            data: @json($ingresosMensuales),
            backgroundColor: '#3b82f6',
            borderRadius: 8,
            barThickness: 40
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: { display: false },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        return 'Gs. ' + context.parsed.y.toLocaleString('es-PY');
                    }
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return 'Gs. ' + value.toLocaleString('es-PY');
                    }
                }
            }
        }
    }
});

// Ventas por Categoría - Gráfico de dona
const ctxCategorias = document.getElementById('ventasCategoriasChart').getContext('2d');
const categorias = @json($ventasPorCategoria->pluck('pro_categoria'));
const totalesCategorias = @json($ventasPorCategoria->pluck('total'));

new Chart(ctxCategorias, {
    type: 'doughnut',
    data: {
        labels: categorias,
        datasets: [{
            data: totalesCategorias,
            backgroundColor: [
                '#3b82f6', // Azul - Herramientas
                '#10b981', // Verde - Pinturas
                '#f97316', // Naranja - Eléctricos
                '#6b7280', // Gris - Ferretería
                '#8b5cf6', // Púrpura
                '#ec4899'  // Rosa
            ],
            borderWidth: 2,
            borderColor: '#fff'
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: {
                position: 'right',
                labels: {
                    boxWidth: 15,
                    padding: 15,
                    font: { size: 12 }
                }
            },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        return context.label + ': Gs. ' + context.parsed.toLocaleString('es-PY');
                    }
                }
            }
        }
    }
});
</script>
</body>
</html>
