<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ERP Ferretería - Dashboard</title>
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
.sidebar {
  background-color: #1D4ED8;
  min-height: 100vh;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
}
.sidebar a {
  color: #fff;
  font-weight: 500;
  display: flex;
  align-items: center;
  padding: 12px 20px;
  border-radius: 0.5rem;
  transition: all 0.3s ease;
  font-style: italic;
}
.sidebar a:hover {
  background-color: #2563EB;
  text-decoration: none;
  transform: translateX(5px);
}
.sidebar .active {
  background-color: #2563EB;
  box-shadow: 0 0 10px rgba(255,255,255,0.3);
}
.sidebar i { margin-right: 12px; }
.sidebar .sidebar-header {
  text-align: center;
  margin-bottom: 1rem;
  padding: 1rem;
  border-radius: 1rem;
  background: linear-gradient(to right, #1E40AF, #2563EB);
  box-shadow: 0 4px 10px rgba(0,0,0,0.2);
}
.sidebar .sidebar-header img {
  width: 50px;
  height: 50px;
  background: #fff;
  padding: 6px;
  border-radius: 50%;
  transition: transform 0.3s;
}
.sidebar .sidebar-header img:hover { transform: rotate(15deg); }
.sidebar .sidebar-footer {
  text-align: center;
  font-size: 0.85rem;
  color: rgba(255,255,255,0.6);
  padding: 10px 0;
  font-style: italic;
}

/* Header superior */
.header-top {
  background-color: #fff;
  padding: 12px 20px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  box-shadow: 0 4px 12px rgba(0,0,0,0.1);
  flex-wrap: wrap;
  border-bottom: 2px solid #3b82f6;
  font-style: italic;
}
.header-top .logo-title {
  display: flex;
  align-items: center;
  gap: 8px;
}
.header-top .logo-title img {
  width: 45px;
  height: 45px;
  transition: transform 0.3s ease;
}
.header-top .logo-title img:hover { transform: rotate(20deg); }

/* Cards resumen */
.metric-card {
  border-radius: 1rem;
  transition: transform 0.4s, box-shadow 0.4s;
  max-height: 160px;
  overflow: hidden;
  font-style: italic;
  background: linear-gradient(135deg, #f3f4f6, #e0f2fe);
}
.metric-card:hover {
  transform: translateY(-6px);
  box-shadow: 0 12px 25px rgba(0,0,0,0.18);
}
.metric-card canvas {
  height: 50px !important;
  background: rgba(255,255,255,0.1);
  border-radius: 0.5rem;
}

/* Dashboard section */
.dashboard-section { display: flex; flex-wrap: wrap; gap: 20px; }

/* Ventas recientes */
.table-responsive { max-height: 300px; overflow-y: auto; }
.table-hover tbody tr:hover {
  background: linear-gradient(to right, #f0f9ff, #bae6fd);
  transform: scale(1.02);
  transition: all 0.3s ease;
}

/* Badge animado para notificaciones */
.btn-light .badge { animation: pulse 1.5s infinite; }
@keyframes pulse {
  0%, 100% { transform: scale(1); }
  50% { transform: scale(1.3); }
}

/* Colores vibrantes para métricas */
.text-green-600 { color: #10b981 !important; }
.text-blue-600 { color: #3b82f6 !important; }
.text-indigo-600 { color: #6366f1 !important; }
.text-red-600 { color: #ef4444 !important; }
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
        <li><a href="{{ route('dashboard') }}" class="nav-link active"><i class="fas fa-home"></i> Dashboard</a></li>
        <li><a href="{{ route('productos.index') }}" class="nav-link"><i class="fas fa-box-open"></i> Productos</a></li>
        <li><a href="{{ route('inventario.index') }}" class="nav-link"><i class="fas fa-warehouse"></i> Inventario</a></li>
        <li><a href="{{ route('ventas.index') }}" class="nav-link active"><i class="fas fa-shopping-cart"></i> Ventas</a></li>
        <li><a href="{{ route('compras.index') }}" class="nav-link active"><i class="fas fa-cart-plus"></i> Compras</a></li>
        <li><a href="{{ route('clientes.index') }}" class="nav-link"><i class="fas fa-box-open"></i> Clientes</a></li>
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
            @if($notificacionesCount > 0)
              <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">{{ $notificacionesCount }}</span>
            @endif
          </button>
          <ul class="dropdown-menu dropdown-menu-end p-2" aria-labelledby="dropdownNotificaciones" style="min-width: 300px;">
            <li class="fw-bold mb-2">Notificaciones de Stock Bajo</li>
            @forelse($productosStockBajo as $producto)
              <li class="dropdown-item small text-danger">
                <i class="fas fa-exclamation-triangle me-1"></i>
                El producto <strong>{{ $producto->pro_nombre }}</strong> tiene stock bajo ({{ $producto->pro_stock }} unidades)
                <br>
                <small>Se recomienda realizar una compra</small>
              </li>
            @empty
              <li class="dropdown-item small text-success">No hay productos con stock bajo</li>
            @endforelse
          </ul>
        </div>

        <!-- Usuario -->
        <div class="dropdown">
          <a href="#" class="text-dark text-decoration-none dropdown-toggle d-flex align-items-center" id="userMenu" data-bs-toggle="dropdown">
            <i class="fas fa-user-circle fa-2x me-1"></i> {{ $user->usu_nombre }}
          </a>
          <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userMenu">
            <li><a class="dropdown-item" href="#"><i class="fas fa-user me-2"></i> Perfil</a></li>
            <li><a class="dropdown-item" href="{{ route('logout') }}"><i class="fas fa-sign-out-alt me-2"></i> Cerrar sesión</a></li>
          </ul>
        </div>
      </div>
    </header>

    <!-- Main Dashboard -->
    <main class="p-4" style="min-height: calc(100vh - 70px);">
      <h4 class="mb-3 fw-bold text-gray-700">DASHBOARD</h4>
      <p class="text-gray-500 mb-4 fst-italic">Resumen general de la ferretería</p>

      <!-- Cards métricas -->
      <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-md-3">
          <div class="card metric-card shadow-sm border-start border-success p-3">
            <div class="d-flex align-items-center justify-content-between mb-2">
              <div>
                <h6 class="text-gray-500 fw-semibold mb-2"><i class="fas fa-shopping-cart me-1"></i> Ventas Hoy</h6>
                <h3 class="text-green-600 fw-bold display-5">Gs. {{ number_format($ventasHoy,0,',','.') }}</h3>
              </div>
              <i class="fas fa-cart-arrow-down fa-3x text-green-600"></i>
            </div>
            <canvas class="micro-chart" id="ventasHoyChart"></canvas>
          </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
          <div class="card metric-card shadow-sm border-start border-primary p-3">
            <div class="d-flex align-items-center justify-content-between mb-2">
              <div>
                <h6 class="text-gray-500 fw-semibold mb-2"><i class="fas fa-boxes me-1"></i> Productos</h6>
                <h3 class="text-blue-600 fw-bold display-5">{{ $productos }}</h3>
              </div>
              <i class="fas fa-box-open fa-3x text-blue-600"></i>
            </div>
            <canvas class="micro-chart" id="productosChart"></canvas>
          </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
          <div class="card metric-card shadow-sm border-start border-info p-3">
            <div class="d-flex align-items-center justify-content-between mb-2">
              <div>
                <h6 class="text-gray-500 fw-semibold mb-2"><i class="fas fa-users me-1"></i> Clientes</h6>
                <h3 class="text-indigo-600 fw-bold display-5">{{ $clientes }}</h3>
              </div>
              <i class="fas fa-user-friends fa-3x text-indigo-600"></i>
            </div>
            <canvas class="micro-chart" id="clientesChart"></canvas>
          </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
          <div class="card metric-card shadow-sm border-start border-danger p-3">
            <div class="d-flex align-items-center justify-content-between mb-2">
              <div>
                <h6 class="text-gray-500 fw-semibold mb-2"><i class="fas fa-exclamation-triangle me-1"></i> Stock Bajo</h6>
                <h3 class="text-red-600 fw-bold display-5">{{ $stockBajo }}</h3>
              </div>
              <i class="fas fa-box fa-3x text-red-600"></i>
            </div>
            <canvas class="micro-chart" id="stockChart"></canvas>
          </div>
        </div>
      </div>

      <!-- Gráfico y ventas recientes -->
      <div class="row g-3">
        <div class="col-lg-6 col-md-12">
          <div class="card p-3 shadow-sm">
            <h6 class="fw-semibold mb-3"><i class="fas fa-chart-line me-1"></i> Ventas Anuales</h6>
            <canvas id="ventasChart" style="height:250px; max-height:300px;"></canvas>
          </div>
        </div>

        <div class="col-lg-6 col-md-12">
          <div class="card p-3 shadow-sm">
            <h6 class="fw-semibold mb-3"><i class="fas fa-users me-1"></i> Últimas Ventas</h6>
            <div class="table-responsive">
              <table class="table table-hover mb-0">
                <thead class="table-light">
                  <tr>
                    <th>Cliente</th>
                    <th>Fecha</th>
                    <th>Total</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($ventasRecientes as $v)
                  <tr>
                    <td><i class="fas fa-user me-1 text-blue-600"></i>{{ $v->cliente->cli_nombre }} {{ $v->cliente->cli_apellido }}</td>
                    <td>{{ \Carbon\Carbon::parse($v->ven_fecha)->format('d/m/Y') }}</td>
                    <td class="fw-bold">Gs. {{ number_format($v->ven_total,0,',','.') }}</td>
                  </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

    </main>
  </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
/* Gráfico principal con degradado */
const ctx = document.getElementById('ventasChart');
const gradient = ctx.getContext('2d').createLinearGradient(0, 0, 0, 250);
gradient.addColorStop(0, 'rgba(59,130,246,0.5)');
gradient.addColorStop(1, 'rgba(37,99,235,0.1)');

new Chart(ctx, {
    type: 'line',
    data: {
        labels: ['Ene','Feb','Mar','Abr','May','Jun','Jul','Ago','Sep','Oct','Nov','Dic'],
        datasets: [{
            label: 'Ventas Mensuales',
            data: @json($ventasAnuales),
            borderColor: '#2563EB',
            backgroundColor: gradient,
            borderWidth: 2,
            fill: true,
            tension: 0.3,
            pointBackgroundColor: '#3b82f6',
            pointHoverRadius: 6
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { position: 'top', labels: { font: { weight: 'bold' } } } },
        animation: { duration: 1200 }
    }
});

/* Microcharts animados */
function createMicroChart(id, data, color) {
    const ctx = document.getElementById(id);
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Ene','Feb','Mar','Abr','May','Jun'],
            datasets: [{
                data: data,
                borderColor: color,
                backgroundColor: Chart.helpers.color(color).alpha(0.2).rgbString(),
                tension: 0.4,
                fill: true,
                pointRadius: 4,
                pointHoverRadius: 6,
                pointBackgroundColor: color
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { x: { display: false }, y: { display: false } }
        }
    });
}

createMicroChart('ventasHoyChart', @json($ventasHoyMes), '#10b981');
createMicroChart('productosChart', @json($productosMes), '#3b82f6');
createMicroChart('clientesChart', @json($clientesMes), '#6366f1');
createMicroChart('stockChart', @json($stockMes), '#ef4444');
</script>

</body>
</html>

