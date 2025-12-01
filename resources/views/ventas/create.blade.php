<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ERP Ferretería - Nueva Venta</title>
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
.sidebar a { color: #fff; font-weight: 500; display: flex; align-items: center; padding: 12px 20px; border-radius: 0.5rem; transition: all 0.3s ease; font-style: italic;}
.sidebar a:hover { background-color: #2563EB; text-decoration: none; transform: translateX(5px); }
.sidebar .active { background-color: #2563EB; box-shadow: 0 0 10px rgba(255,255,255,0.3); }
.sidebar i { margin-right: 12px; }
.sidebar .sidebar-header { text-align: center; margin-bottom: 1rem; padding: 1rem; border-radius: 1rem; background: linear-gradient(to right, #1E40AF, #2563EB); box-shadow: 0 4px 10px rgba(0,0,0,0.2); }
.sidebar .sidebar-header img { width: 50px; height: 50px; background: #fff; padding: 6px; border-radius: 50%; transition: transform 0.3s; }
.sidebar .sidebar-header img:hover { transform: rotate(15deg); }
.sidebar .sidebar-footer { text-align: center; font-size: 0.85rem; color: rgba(255,255,255,0.6); padding: 10px 0; font-style: italic; }

/* Header */
.header-top { background-color: #fff; padding: 12px 20px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 4px 12px rgba(0,0,0,0.1); flex-wrap: wrap; border-bottom: 2px solid #3b82f6; font-style: italic;}
.header-top .logo-title img { width: 45px; height: 45px; transition: transform 0.3s ease;}
.header-top .logo-title img:hover { transform: rotate(20deg); }

/* Formulario */
.card { border-radius: 1rem; }
.card-body { padding: 2rem; }
.input-group-text { background-color: #2563EB; color: #fff; }
.form-control { border-radius: 0.5rem; }
.producto-row { background: #f8f9fa; padding: 10px; border-radius: 0.5rem; margin-bottom: 10px; }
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
    <header class="header-top">
      <div class="logo-title d-flex align-items-center gap-2">
        <img src="https://img.icons8.com/ios-filled/50/2563EB/cash-register.png">
        <h5 class="mb-0 fw-bold">Registro de Ventas</h5>
      </div>
      <div class="d-flex align-items-center gap-3">
        <span class="text-gray-600 fw-semibold">
          <i class="fas fa-calendar-day"></i>
          {{ \Carbon\Carbon::now()->locale('es')->isoFormat('dddd, DD [de] MMMM [de] YYYY') }}
        </span>
        <div class="dropdown">
          <a href="#" class="text-dark text-decoration-none dropdown-toggle d-flex align-items-center"
             id="userMenu" data-bs-toggle="dropdown">
            <i class="fas fa-user-circle fa-2x me-1"></i> {{ session('usuario')->usu_nombre ?? 'Invitado' }}
          </a>
          <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item" href="#"><i class="fas fa-user me-2"></i> Perfil</a></li>
            <li><a class="dropdown-item" href="{{ route('logout') }}"><i class="fas fa-sign-out-alt me-2"></i> Cerrar sesión</a></li>
          </ul>
        </div>
      </div>
    </header>

    <!-- Contenido -->
    <main class="p-4" style="min-height: calc(100vh - 70px);">
      <h4 class="fw-bold text-gray-700 mb-4"><i class="fas fa-shopping-cart me-2"></i> Nueva Venta</h4>

      @if ($errors->any())
        <div class="alert alert-danger">
          <ul class="mb-0">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <div class="card shadow-sm">
        <div class="card-body">
          <form action="{{ route('ventas.store') }}" method="POST" id="formVenta">
            @csrf
            <div class="row g-3 mb-4">
              <div class="col-md-6">
                <label class="form-label fw-semibold">Cliente</label>
                <div class="input-group">
                  <span class="input-group-text"><i class="fas fa-user"></i></span>
                  <select name="cli_id" class="form-select" required>
                    <option value="">Seleccione un cliente</option>
                    @foreach($clientes as $c)
                      <option value="{{ $c->cli_id }}">{{ $c->cli_nombre }} {{ $c->cli_apellido }}</option>
                    @endforeach
                  </select>
                </div>
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold">Fecha de Venta</label>
                <div class="input-group">
                  <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                  <input type="date" name="ven_fecha" class="form-control" value="{{ date('Y-m-d') }}" required>
                </div>
              </div>
            </div>

            <hr>
            <h5 class="fw-bold mb-3"><i class="fas fa-list me-2"></i> Detalle de Productos</h5>
            
            <div id="productos-container">
              <div class="producto-row" data-index="0">
                <div class="row g-2 align-items-end">
                  <div class="col-md-4">
                    <label class="form-label fw-semibold">Producto</label>
                    <select name="productos[0][pro_id]" class="form-select producto-select" required>
                      <option value="">Seleccione producto</option>
                      @foreach($productos as $prod)
                        <option value="{{ $prod->pro_id }}" 
                                data-precio="{{ $prod->pro_precio }}"
                                data-stock="{{ $prod->pro_stock }}">
                          {{ $prod->pro_nombre }} (Stock: {{ $prod->pro_stock }})
                        </option>
                      @endforeach
                    </select>
                  </div>
                  <div class="col-md-2">
                    <label class="form-label fw-semibold">Cantidad</label>
                    <input type="number" name="productos[0][cantidad]" class="form-control cantidad-input" min="1" value="1" required>
                  </div>
                  <div class="col-md-2">
                    <label class="form-label fw-semibold">Precio (Gs.)</label>
                    <input type="number" name="productos[0][precio]" class="form-control precio-input" min="0" step="1" required>
                  </div>
                  <div class="col-md-3">
                    <label class="form-label fw-semibold">Subtotal (Gs.)</label>
                    <input type="text" class="form-control subtotal-display" readonly value="0">
                  </div>
                  <div class="col-md-1">
                    <button type="button" class="btn btn-danger btn-sm btn-remove-producto" disabled>
                      <i class="fas fa-trash"></i>
                    </button>
                  </div>
                </div>
              </div>
            </div>

            <button type="button" class="btn btn-secondary mt-3" id="btnAgregarProducto">
              <i class="fas fa-plus me-1"></i> Agregar Producto
            </button>

            <hr>
            <div class="row">
              <div class="col-md-8"></div>
              <div class="col-md-4">
                <div class="card bg-light">
                  <div class="card-body">
                    <h5 class="fw-bold">Total de la Venta</h5>
                    <h3 class="text-success fw-bold" id="totalVenta">Gs. 0</h3>
                  </div>
                </div>
              </div>
            </div>

            <div class="d-flex justify-content-end mt-4 gap-2">
              <a href="{{ route('ventas.index') }}" class="btn btn-secondary fw-bold">
                <i class="fas fa-arrow-left me-1"></i> Cancelar
              </a>
              <button type="submit" class="btn btn-success fw-bold">
                <i class="fas fa-save me-1"></i> Guardar Venta
              </button>
            </div>
          </form>
        </div>
      </div>
    </main>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
let productoIndex = 1;

// Agregar nuevo producto
document.getElementById('btnAgregarProducto').addEventListener('click', function() {
  const container = document.getElementById('productos-container');
  const newRow = document.querySelector('.producto-row').cloneNode(true);
  
  newRow.setAttribute('data-index', productoIndex);
  newRow.querySelectorAll('input, select').forEach(input => {
    const name = input.getAttribute('name');
    if(name) {
      input.setAttribute('name', name.replace(/\[0\]/, `[${productoIndex}]`));
    }
    if(input.classList.contains('subtotal-display')) {
      input.value = '0';
    } else if(input.type === 'number') {
      input.value = input.classList.contains('cantidad-input') ? '1' : '';
    } else if(input.tagName === 'SELECT') {
      input.selectedIndex = 0;
    }
  });
  
  newRow.querySelector('.btn-remove-producto').disabled = false;
  container.appendChild(newRow);
  productoIndex++;
  
  // Reattach eventos
  attachProductoEvents();
});

// Remover producto
function attachProductoEvents() {
  document.querySelectorAll('.btn-remove-producto').forEach(btn => {
    btn.replaceWith(btn.cloneNode(true));
  });
  
  document.querySelectorAll('.btn-remove-producto').forEach(btn => {
    btn.addEventListener('click', function() {
      if(document.querySelectorAll('.producto-row').length > 1) {
        this.closest('.producto-row').remove();
        calcularTotal();
      }
    });
  });

  // Autocompletar precio y calcular subtotal
  document.querySelectorAll('.producto-select').forEach(select => {
    select.replaceWith(select.cloneNode(true));
  });
  
  document.querySelectorAll('.producto-select').forEach(select => {
    select.addEventListener('change', function() {
      const row = this.closest('.producto-row');
      const selectedOption = this.options[this.selectedIndex];
      const precio = selectedOption.getAttribute('data-precio');
      const stock = selectedOption.getAttribute('data-stock');
      
      row.querySelector('.precio-input').value = precio ? Math.round(precio) : '';
      row.querySelector('.cantidad-input').max = stock || 9999;
      calcularSubtotal(row);
    });
  });

  document.querySelectorAll('.cantidad-input, .precio-input').forEach(input => {
    input.replaceWith(input.cloneNode(true));
  });
  
  document.querySelectorAll('.cantidad-input, .precio-input').forEach(input => {
    input.addEventListener('input', function() {
      calcularSubtotal(this.closest('.producto-row'));
    });
  });
}

// Calcular subtotal de una fila
function calcularSubtotal(row) {
  const cantidad = parseFloat(row.querySelector('.cantidad-input').value) || 0;
  const precio = parseFloat(row.querySelector('.precio-input').value) || 0;
  const subtotal = cantidad * precio;
  row.querySelector('.subtotal-display').value = subtotal.toLocaleString('es-PY');
  calcularTotal();
}

// Calcular total general
function calcularTotal() {
  let total = 0;
  document.querySelectorAll('.producto-row').forEach(row => {
    const cantidad = parseFloat(row.querySelector('.cantidad-input').value) || 0;
    const precio = parseFloat(row.querySelector('.precio-input').value) || 0;
    total += cantidad * precio;
  });
  document.getElementById('totalVenta').textContent = 'Gs. ' + total.toLocaleString('es-PY');
}

// Inicializar eventos
attachProductoEvents();
</script>
</body>
</html>
