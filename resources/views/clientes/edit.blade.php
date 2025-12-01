<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ERP Ferretería - Editar Cliente</title>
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
.card-body { padding: 2rem; }
.form-control { border-radius: 0.5rem; }
.btn { border-radius: 0.5rem; }

/* Iconos en inputs */
.input-group-text { background-color: #2563EB; color: #fff; border-radius: 0.5rem 0 0 0.5rem; }
.input-group .form-control { border-radius: 0 0.5rem 0.5rem 0; }

/* Alert flotante */
#alert-success {
    position: fixed;
    top: 20px;
    right: 20px;
    z-index: 9999;
    display: none;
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
        <li><a href="{{ route('clientes.index') }}" class="nav-link active"><i class="fas fa-users"></i> Clientes</a></li>
        <li><a href="{{ route('productos.index') }}" class="nav-link"><i class="fas fa-box-open"></i> Productos</a></li>
      </ul>
    </div>
    <div class="sidebar-footer">© 2025 ERP FERRETERÍA</div>
  </aside>

  <!-- Main content -->
  <div class="flex-fill">
    <!-- Header superior -->
    <header class="header-top">
      <div class="logo-title">
        <img src="https://img.icons8.com/ios-filled/50/2563EB/user.png" alt="Logo Cliente">
        <h5 class="mb-0 fw-bold">GESTIÓN DE CLIENTES</h5>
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

    <!-- Contenido Editar Cliente -->
    <main class="p-4" style="min-height: calc(100vh - 70px);">
      <h4 class="fw-bold text-gray-700 mb-4"><i class="fas fa-edit me-2"></i> Editar Cliente</h4>

      <!-- Alert flotante -->
      @if(session('success'))
        <div id="alert-success" class="alert alert-success shadow">
          <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
        </div>
      @endif

      <!-- Mostrar errores de validación -->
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
          <form action="{{ route('clientes.update', $cliente->cli_id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-3 mb-3">
              <div class="col-md-6">
                <label for="cli_nombre" class="form-label fw-semibold">Nombre</label>
                <div class="input-group">
                  <span class="input-group-text"><i class="fas fa-user"></i></span>
                  <input type="text" name="cli_nombre" id="cli_nombre" class="form-control" value="{{ old('cli_nombre', $cliente->cli_nombre) }}" required>
                </div>
              </div>

              <div class="col-md-6">
                <label for="cli_apellido" class="form-label fw-semibold">Apellido</label>
                <div class="input-group">
                  <span class="input-group-text"><i class="fas fa-user-tag"></i></span>
                  <input type="text" name="cli_apellido" id="cli_apellido" class="form-control" value="{{ old('cli_apellido', $cliente->cli_apellido) }}" required>
                </div>
              </div>
            </div>

            <div class="row g-3 mb-3">
              <div class="col-md-6">
                <label for="cli_ci" class="form-label fw-semibold">CI (Opcional)</label>
                <div class="input-group">
                  <span class="input-group-text"><i class="fas fa-id-card"></i></span>
                  <input type="text" name="cli_ci" id="cli_ci" class="form-control" value="{{ old('cli_ci', $cliente->cli_ci) }}">
                </div>
              </div>

              <div class="col-md-6">
                <label for="cli_ruc" class="form-label fw-semibold">RUC (Opcional)</label>
                <div class="input-group">
                  <span class="input-group-text"><i class="fas fa-file-invoice"></i></span>
                  <input type="text" name="cli_ruc" id="cli_ruc" class="form-control" value="{{ old('cli_ruc', $cliente->cli_ruc) }}">
                </div>
              </div>
            </div>

            <div class="row g-3 mb-3">
              <div class="col-md-6">
                <label for="cli_tel" class="form-label fw-semibold">Teléfono</label>
                <div class="input-group">
                  <span class="input-group-text"><i class="fas fa-phone"></i></span>
                  <input type="text" name="cli_tel" id="cli_tel" class="form-control" value="{{ old('cli_tel', $cliente->cli_tel) }}" required>
                </div>
              </div>

              <div class="col-md-6">
                <label for="cli_email" class="form-label fw-semibold">Email</label>
                <div class="input-group">
                  <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                  <input type="email" name="cli_email" id="cli_email" class="form-control" value="{{ old('cli_email', $cliente->cli_email) }}">
                </div>
              </div>
            </div>

            <div class="col-md-6 mb-3">
              <label for="cli_estado" class="form-label fw-semibold">Estado</label>
              <div class="input-group">
                <span class="input-group-text"><i class="fas fa-toggle-on"></i></span>
                <select name="cli_estado" id="cli_estado" class="form-select">
                  <option value="1" {{ $cliente->cli_estado == 1 ? 'selected' : '' }}>Activo</option>
                  <option value="0" {{ $cliente->cli_estado == 0 ? 'selected' : '' }}>Inactivo</option>
                </select>
              </div>
            </div>

            <div class="d-flex justify-content-end gap-2">
              <a href="{{ route('clientes.index') }}" class="btn btn-secondary fw-bold"><i class="fas fa-arrow-left me-1"></i> Cancelar</a>
              <button type="submit" class="btn btn-success fw-bold"><i class="fas fa-save me-1"></i> Guardar Cambios</button>
            </div>

          </form>
        </div>
      </div>
    </main>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const alert = document.getElementById('alert-success');
    if(alert){
        alert.style.display = 'block';
        setTimeout(() => { alert.style.display = 'none'; }, 2000);
    }
});
</script>
</body>
</html>
