<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SGV - Gestão de Viagens</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --secondary: #64748b;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --light: #f8fafc;
            --dark: #1e293b;
            --gray: #e2e8f0;
            --text: #334155;
            --sidebar-width: 250px;
            --header-height: 64px;
        }
        * { box-sizing: border-box; }
        body { background: #f1f5f9; color: var(--text); display: flex; min-height: 100vh; }
        .sidebar { width: var(--sidebar-width); background: var(--dark); color: #fff; height: 100vh; position: fixed; z-index: 1000; }
        .sidebar-header { padding: 18px 20px; border-bottom: 1px solid rgba(255,255,255,.08); display: flex; gap: 10px; align-items: center; }
        .sidebar-header h2 { font-size: 1.2rem; margin: 0; }
        .sidebar-header i { color: var(--primary); font-size: 22px; }
        .sidebar-menu { padding: 10px 0; }
        .sidebar-menu a { color: rgba(255,255,255,.85); text-decoration: none; display: flex; align-items: center; gap: 12px; padding: 10px 18px; }
        .sidebar-menu a:hover, .sidebar-menu a.active { background: rgba(255,255,255,.08); color: #fff; border-left: 4px solid var(--primary); }
        .main-content { flex: 1; margin-left: var(--sidebar-width); }
        .header { height: var(--header-height); background: #fff; box-shadow: 0 2px 10px rgba(0,0,0,.06); padding: 0 20px; display: flex; align-items: center; justify-content: space-between; position: sticky; top: 0; z-index: 500; }
        .search-bar { display: flex; align-items: center; background: var(--light); border-radius: 8px; padding: 6px 12px; width: 300px; }
        .search-bar input { background: transparent; border: 0; outline: 0; padding: 4px; width: 100%; }
        .user-menu { display: flex; align-items: center; gap: 16px; }
        .user-avatar { width: 36px; height: 36px; border-radius: 50%; background: var(--primary); color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 600; }
        .dashboard { padding: 24px; }
        .page-title { display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px; }
        .btn-primary { background: var(--primary); border-color: var(--primary); }
        .btn-primary:hover { background: var(--primary-dark); border-color: var(--primary-dark); }
        @media (max-width: 768px) {
            .sidebar { width: 70px; overflow: hidden; }
            .sidebar-menu a { justify-content: center; }
            .main-content { margin-left: 70px; }
            .search-bar { width: 200px; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <aside class="sidebar">
        <div class="sidebar-header">
            <i class="fas fa-plane-departure"></i>
            <h2>TravelEase</h2>
        </div>
        <nav class="sidebar-menu">
            <ul class="list-unstyled m-0">
                <li><a class="{{ Route::is('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"><i class="fas fa-home"></i><span>Dashboard</span></a></li>
                <li><a class="{{ Route::is('viagens.*') ? 'active' : '' }}" href="{{ route('viagens.index') }}"><i class="fas fa-route"></i><span>Viagens</span></a></li>
                <li><a class="{{ Route::is('clientes.*') ? 'active' : '' }}" href="{{ route('clientes.index') }}"><i class="fas fa-users"></i><span>Clientes</span></a></li>
                <li><a href="{{ route('relatorios.viagens', ['cliente_id' => request('cliente_id')]) }}" target="_blank"><i class="fas fa-file-pdf"></i><span>Relatórios</span></a></li>
            </ul>
        </nav>
    </aside>

    <div class="main-content">
        <header class="header">
            <div class="search-bar">
                <i class="fas fa-search me-2"></i>
                <input type="text" placeholder="Pesquisar...">
            </div>
            <div class="user-menu">
                <div class="user-avatar">SG</div>
                <div class="user-name d-none d-md-block">Usuário</div>
            </div>
        </header>

        <div class="dashboard">
            @if (session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif
            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('modals')
    @stack('scripts')
</body>
</html>


