<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ERP Ferretería - Proveedores</title>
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

/* Tabla proveedores */
.table-hover tbody tr:hover { background: linear-gradient(to right, #f0f9ff, #bae6fd); transform: scale(1.02); transition: all 0.2s ease; }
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
        <li><a href="{{ route('compras.index') }}" class="nav-link active"><i class="fas fa-cart-plus"></i> Compras</a></li>
        <li><a href="{{ route('clientes.index') }}" class="nav-link"><i class="fas fa-users"></i> Clientes</a></li>
        <li><a href="{{ route('proveedores.index') }}" class="nav-link active"><i class="fas fa-truck"></i> Proveedores</a></li>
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
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold text-gray-700"><i class="fas fa-truck me-2"></i> Proveedores Registrados</h4>
        <button type="button" class="btn btn-primary fw-bold" data-bs-toggle="modal" data-bs-target="#modalNuevoProveedor">
            <i class="fas fa-plus me-1"></i> Nuevo Proveedor
        </button>
      </div>

      <!-- Tabla -->
      <div class="bg-white p-4 rounded-3 shadow-sm">
        <table class="table table-hover align-middle text-center">
          <thead class="table-primary">
            <tr>
              <th>Código</th>
              <th>Razón Social</th>
              <th>RUC</th>
              <th>Teléfono</th>
              <th>Dirección</th>
              <th>Estado</th>
              <th>Acciones</th>
            </tr>
          </thead>
          <tbody>
            @foreach($proveedores as $p)
            <tr>
              <td>{{ $p->prov_id }}</td>
              <td>{{ $p->prov_razon_social }}</td>
              <td>{{ $p->prov_ruc }}</td>
              <td>{{ $p->prov_tel }}</td>
              <td>{{ $p->prov_direc }}</td>
              <td>
                <span class="badge {{ $p->prov_estado === 'ACTIVO' ? 'bg-success' : 'bg-danger' }}">
                    {{ $p->prov_estado }}
                </span>
              </td>
              <td>
                <button class="btn btn-warning btn-sm btn-editar"
                    data-id="{{ $p->prov_id }}"
                    data-razon="{{ $p->prov_razon_social }}"
                    data-ruc="{{ $p->prov_ruc }}"
                    data-tel="{{ $p->prov_tel }}"
                    data-direc="{{ $p->prov_direc }}">
                    <i class="fas fa-edit"></i>
                </button>
                <form action="{{ route('proveedores.anular', $p->prov_id) }}" method="POST" class="d-inline accion-form">
                    @csrf
                    <input type="hidden" name="accion" value="{{ $p->prov_estado === 'ACTIVO' ? 'anular' : 'activar' }}">
                    <button type="button" class="btn btn-sm {{ $p->prov_estado === 'ACTIVO' ? 'btn-danger' : 'btn-success' }} btn-accion">
                        <i class="fas {{ $p->prov_estado === 'ACTIVO' ? 'fa-ban' : 'fa-check' }}"></i>
                    </button>
                </form>
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </main>
  </div>
</div>

<!-- Modal Nuevo Proveedor -->
<div class="modal fade" id="modalNuevoProveedor" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title"><i class="fas fa-truck me-1"></i> Nuevo Proveedor</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form id="formNuevoProveedor" method="POST" action="{{ route('proveedores.store') }}">
            @csrf
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label fw-semibold">Razón Social</label>
                <input type="text" name="prov_razon_social" class="form-control" required>
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold">RUC</label>
                <input type="text" name="prov_ruc" class="form-control" required>
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold">Teléfono</label>
                <input type="text" name="prov_tel" class="form-control" required>
              </div>
              <div class="col-md-12">
                <label class="form-label fw-semibold">Dirección</label>
                <input type="text" name="prov_direc" class="form-control" required>
              </div>
            </div>
        </form>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        <button type="submit" form="formNuevoProveedor" class="btn btn-success">Guardar</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal Editar Proveedor -->
<div class="modal fade" id="modalEditarProveedor" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-warning text-dark">
        <h5 class="modal-title"><i class="fas fa-edit me-1"></i> Editar Proveedor</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form id="formEditarProveedor" method="POST">
            @csrf
            @method('PUT')
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label fw-semibold">Razón Social</label>
                <input type="text" id="edit_prov_razon_social" name="prov_razon_social" class="form-control" required>
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold">RUC</label>
                <input type="text" id="edit_prov_ruc" name="prov_ruc" class="form-control" required>
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold">Teléfono</label>
                <input type="text" id="edit_prov_tel" name="prov_tel" class="form-control" required>
              </div>
              <div class="col-md-12">
                <label class="form-label fw-semibold">Dirección</label>
                <input type="text" id="edit_prov_direc" name="prov_direc" class="form-control" required>
              </div>
            </div>
        </form>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        <button type="submit" form="formEditarProveedor" class="btn btn-success">Actualizar</button>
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

<!-- Confirmación Anular / Activar -->
<script>
document.querySelectorAll('.btn-accion').forEach(btn => {
    btn.addEventListener('click', function() {
        const form = this.closest('form');
        const accion = form.querySelector('input[name="accion"]').value;
        Swal.fire({
            title: accion === 'anular' ? '¿Está seguro de anular este proveedor?' : '¿Está seguro de activar este proveedor?',
            text: "Esta acción cambiará el estado del proveedor.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: accion === 'anular' ? '#d33' : '#28a745',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Sí, continuar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) form.submit();
        });
    });
});
</script>

<!-- Cargar datos en modal Editar -->
<script>
document.querySelectorAll('.btn-editar').forEach(btn => {
    btn.addEventListener('click', function() {
        document.getElementById('edit_prov_razon_social').value = this.dataset.razon;
        document.getElementById('edit_prov_ruc').value = this.dataset.ruc;
        document.getElementById('edit_prov_tel').value = this.dataset.tel;
        document.getElementById('edit_prov_direc').value = this.dataset.direc;

        const formEditar = document.getElementById('formEditarProveedor');
        formEditar.action = '/proveedores/' + this.dataset.id;

        var modalEditar = new bootstrap.Modal(document.getElementById('modalEditarProveedor'));
        modalEditar.show();
    });
});
</script>
</body>
</html>
