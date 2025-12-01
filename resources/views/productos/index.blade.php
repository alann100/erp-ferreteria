<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ERP Ferretería - Productos</title>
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

/* Tabla productos */
.table-hover tbody tr:hover { background: linear-gradient(to right, #f0f9ff, #bae6fd); transform: scale(1.02); transition: all 0.2s ease; }

/* Stock mínimo crítico */
.stock-bajo { background-color: #f87171 !important; color: #fff; font-weight: bold; }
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
        <li><a href="{{ route('productos.index') }}" class="nav-link active"><i class="fas fa-box-open"></i> Productos</a></li>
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

    <!-- Contenido Productos -->
    <main class="p-4" style="min-height: calc(100vh - 70px);">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold text-gray-700"><i class="fas fa-box-open me-2"></i> Gestión de Productos</h4>
        <button type="button" class="btn btn-primary fw-bold" data-bs-toggle="modal" data-bs-target="#nuevoProductoModal">
            <i class="fas fa-plus me-1"></i> Nuevo Producto
        </button>
      </div>

      <!-- Contenedor tabla -->
      <div class="container-fluid bg-white p-4 rounded-3 shadow-sm mt-3">
        <div class="card shadow-none border-0 rounded-0">
          <div class="card-body p-0">
            <table class="table table-hover align-middle mb-0 text-center">
              <thead class="table-primary">
                <tr>
                  <th>ID</th>
                  <th>Nombre</th>
                  <th>Categoría</th>
                  <th>Precio</th>
                  <th>Stock</th>
                  <th>Estado</th>
                  <th>Acciones</th>
                </tr>
              </thead>
              <tbody>
                @foreach($productos as $p)
                <tr>
                  <td>{{ $p->pro_id }}</td>
                  <td>{{ $p->pro_nombre }}</td>
                  <td>{{ $p->pro_categoria }}</td>
                  <td>Gs. {{ number_format($p->pro_precio,0,',','.') }}</td>
                  <td class="{{ $p->pro_stock <= $p->pro_stock_minimo ? 'stock-bajo' : '' }}">{{ $p->pro_stock }}</td>
                  <td>
                    <span class="badge {{ $p->pro_estado == 'ANULADO' ? 'bg-danger' : 'bg-success' }}">{{ $p->pro_estado }}</span>
                  </td>
                  <td>
                    @if($p->pro_estado == 'ACTIVO')
                        <button class="btn btn-sm btn-warning btn-editar" 
                            data-id="{{ $p->pro_id }}"
                            data-nombre="{{ $p->pro_nombre }}"
                            data-categoria="{{ $p->pro_categoria }}"
                            data-precio="{{ $p->pro_precio }}"
                            data-stock="{{ $p->pro_stock }}"
                            data-stockminimo="{{ $p->pro_stock_minimo }}">
                            <i class="fas fa-edit"></i>
                        </button>

                        <form action="{{ route('productos.anular', $p->pro_id) }}" method="POST" class="d-inline accion-form">
                            @csrf
                            <input type="hidden" name="accion" value="anular">
                            <button type="button" class="btn btn-sm btn-danger btn-accion"><i class="fas fa-ban"></i></button>
                        </form>
                    @else
                        <form action="{{ route('productos.anular', $p->pro_id) }}" method="POST" class="d-inline accion-form">
                            @csrf
                            <input type="hidden" name="accion" value="activar">
                            <button type="button" class="btn btn-sm btn-success btn-accion"><i class="fas fa-check"></i></button>
                        </form>
                    @endif
                  </td>
                </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </main>
  </div>
</div>

<!-- Modal Nuevo Producto -->
<div class="modal fade" id="nuevoProductoModal" tabindex="-1" aria-labelledby="nuevoProductoLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="nuevoProductoLabel"><i class="fas fa-box-open me-2"></i> Nuevo Producto</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        <form id="formNuevoProducto" action="{{ route('productos.store') }}" method="POST">
          @csrf
          <div class="row g-3">
            <div class="col-md-6">
              <label for="pro_nombre" class="form-label fw-semibold">Nombre del Producto</label>
              <input type="text" name="pro_nombre" class="form-control" placeholder="Ingrese nombre" required>
            </div>
            <div class="col-md-6">
              <label for="pro_categoria" class="form-label fw-semibold">Categoría</label>
              <input type="text" name="pro_categoria" class="form-control" placeholder="Ingrese categoría">
            </div>
            <div class="col-md-4">
              <label for="pro_precio" class="form-label fw-semibold">Precio</label>
              <input type="number" step="0.01" name="pro_precio" class="form-control" placeholder="Ingrese precio" required>
            </div>
            <div class="col-md-4">
              <label for="pro_stock" class="form-label fw-semibold">Stock</label>
              <input type="number" name="pro_stock" class="form-control" placeholder="Ingrese stock" required>
            </div>
            <div class="col-md-4">
              <label for="pro_stock_minimo" class="form-label fw-semibold">Stock Mínimo</label>
              <input type="number" name="pro_stock_minimo" class="form-control" value="5" required>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary fw-bold" data-bs-dismiss="modal"><i class="fas fa-times me-1"></i> Cancelar</button>
        <button type="submit" form="formNuevoProducto" class="btn btn-success fw-bold"><i class="fas fa-save me-1"></i> Guardar Producto</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal Editar Producto -->
<div class="modal fade" id="editarProductoModal" tabindex="-1" aria-labelledby="editarProductoLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-warning text-dark">
        <h5 class="modal-title" id="editarProductoLabel"><i class="fas fa-edit me-2"></i> Editar Producto</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        <form id="formEditarProducto" method="POST">
          @csrf
          @method('PUT')
          <div class="row g-3">
            <div class="col-md-6">
              <label for="edit_pro_nombre" class="form-label fw-semibold">Nombre del Producto</label>
              <input type="text" id="edit_pro_nombre" name="pro_nombre" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label for="edit_pro_categoria" class="form-label fw-semibold">Categoría</label>
              <input type="text" id="edit_pro_categoria" name="pro_categoria" class="form-control">
            </div>
            <div class="col-md-4">
              <label for="edit_pro_precio" class="form-label fw-semibold">Precio</label>
              <input type="number" step="0.01" id="edit_pro_precio" name="pro_precio" class="form-control" required>
            </div>
            <div class="col-md-4">
              <label for="edit_pro_stock" class="form-label fw-semibold">Stock</label>
              <input type="number" id="edit_pro_stock" name="pro_stock" class="form-control" required>
            </div>
            <div class="col-md-4">
              <label for="edit_pro_stock_minimo" class="form-label fw-semibold">Stock Mínimo</label>
              <input type="number" id="edit_pro_stock_minimo" name="pro_stock_minimo" class="form-control" required>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary fw-bold" data-bs-dismiss="modal"><i class="fas fa-times me-1"></i> Cancelar</button>
        <button type="submit" form="formEditarProducto" class="btn btn-success fw-bold"><i class="fas fa-save me-1"></i> Guardar Cambios</button>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- SweetAlert2 Success -->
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
document.querySelectorAll('.btn-accion').forEach(button => {
    button.addEventListener('click', function() {
        const form = this.closest('form');
        const accion = form.querySelector('input[name="accion"]').value;
        let title = '', text = '', icon = '';
        if(accion === 'anular'){
            title = '¿Está seguro de anular este producto?';
            text = 'Esta acción cambiará el estado a ANULADO.';
            icon = 'warning';
        } else {
            title = '¿Está seguro de activar este producto?';
            text = 'Esta acción cambiará el estado a ACTIVO.';
            icon = 'success';
        }
        Swal.fire({
            title: title,
            text: text,
            icon: icon,
            showCancelButton: true,
            confirmButtonColor: accion === 'anular' ? '#d33' : '#28a745',
            cancelButtonColor: '#3085d6',
            confirmButtonText: accion === 'anular' ? 'Sí, anular' : 'Sí, activar',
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
        const producto = {
            id: this.dataset.id,
            nombre: this.dataset.nombre,
            categoria: this.dataset.categoria,
            precio: this.dataset.precio,
            stock: this.dataset.stock,
            stockminimo: this.dataset.stockminimo
        };
        document.getElementById('edit_pro_nombre').value = producto.nombre;
        document.getElementById('edit_pro_categoria').value = producto.categoria;
        document.getElementById('edit_pro_precio').value = producto.precio;
        document.getElementById('edit_pro_stock').value = producto.stock;
        document.getElementById('edit_pro_stock_minimo').value = producto.stockminimo;

        const formEditar = document.getElementById('formEditarProducto');
        formEditar.action = `/productos/${producto.id}`;

        const modalEditar = new bootstrap.Modal(document.getElementById('editarProductoModal'));
        modalEditar.show();
    });
});
</script>

</body>
</html>

	
