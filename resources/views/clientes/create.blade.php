<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ERP Ferretería - Nuevo Cliente</title>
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
        <li><a href="{{ route('productos.index') }}" class="nav-link"><i class="fas fa-box-open"></i> Productos</a></li>
        <li><a href="#" class="nav-link"><i class="fas fa-users"></i> Clientes</a></li>
      </ul>
    </div>
    <div class="sidebar-footer">© 2025 ERP FERRETERÍA</div>
  </aside>

  <!-- Main content -->
  <div class="flex-fill">
    <header class="header-top">
      <div class="logo-title d-flex align-items-center gap-2">
        <img src="https://img.icons8.com/ios-filled/50/2563EB/user.png">
        <h5 class="mb-0 fw-bold">Registro de Clientes</h5>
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

      <h4 class="fw-bold text-gray-700 mb-4"><i class="fas fa-users me-2"></i> Nuevo Cliente</h4>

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

          <form action="{{ route('clientes.store') }}" method="POST">
            @csrf

            <div class="row g-3">

              <div class="col-md-6">
                <label class="form-label fw-semibold">Nombre</label>
                <div class="input-group">
                  <span class="input-group-text"><i class="fas fa-user"></i></span>
                  <input type="text" name="cli_nombre" class="form-control" required>
                </div>
              </div>

              <div class="col-md-6">
                <label class="form-label fw-semibold">Apellido</label>
                <div class="input-group">
                  <span class="input-group-text"><i class="fas fa-user-tag"></i></span>
                  <input type="text" name="cli_apellido" class="form-control" required>
                </div>
              </div>

              <div class="col-md-6">
                <label class="form-label fw-semibold">CI (Opcional)</label>
                <div class="input-group">
                  <span class="input-group-text"><i class="fas fa-id-card"></i></span>
                  <input type="text" name="cli_ci" class="form-control">
                </div>
              </div>

              <div class="col-md-6">
                <label class="form-label fw-semibold">RUC (Opcional)</label>
                <div class="input-group">
                  <span class="input-group-text"><i class="fas fa-file-invoice"></i></span>
                  <input type="text" name="cli_ruc" class="form-control">
                </div>
              </div>

              <div class="col-md-6">
                <label class="form-label fw-semibold">Teléfono</label>
                <div class="input-group">
                  <span class="input-group-text"><i class="fas fa-phone"></i></span>
                  <input type="text" name="cli_tel" class="form-control" required>
                </div>
              </div>

              <div class="col-md-6">
                <label class="form-label fw-semibold">Email</label>
                <div class="input-group">
                  <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                  <input type="email" name="cli_email" class="form-control">
                </div>
              </div>

            </div>

            <div class="d-flex justify-content-end mt-4 gap-2">
              <a href="{{ route('clientes.index') }}" class="btn btn-secondary fw-bold">
                <i class="fas fa-arrow-left me-1"></i> Cancelar
              </a>

              <button type="submit" class="btn btn-success fw-bold">
                <i class="fas fa-save me-1"></i> Guardar Cliente
              </button>
            </div>

          </form>

        </div>
      </div>

    </main>

  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
