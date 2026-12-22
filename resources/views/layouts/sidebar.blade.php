<div id="sidebar" class="d-flex flex-column flex-shrink-0 p-3 transition-all shadow-lg"
    style="width: 180px; height: 100vh; overflow-y: auto; overflow-x: hidden; flex-shrink: 0; transition: width 0.3s cubic-bezier(0.4, 0, 0.2, 1); background-color: #fae1e5; color: #5c3d42; z-index: 1000;">

    {{-- Header: Logo + Toggle Button --}}
    <div class="sidebar-header d-flex align-items-center justify-content-between mb-3" style="min-height: 50px; flex-shrink: 0;">
        <!-- Logo Wrapper -->
        <a href="{{ route('dashboard') }}" class="d-flex align-items-center text-decoration-none logo-container"
            style="color: #5c3d42;">
            <div class="d-flex justify-content-center align-items-center" style="min-width: 40px; width: 40px;">
                <img src="{{ asset('logo.jpg') }}" alt="Logo" class="rounded-circle shadow-sm flex-shrink-0"
                    style="width: 35px; height: 35px; object-fit: cover; border: 2px solid #fff;">
            </div>
            <span class="fs-9 fw-bold sidebar-text ms-1 text-uppercase tracking-wider">El Porvenir</span>
        </a>

        <!-- Toggle Button -->
        <button id="sidebarToggle" class="btn btn-sm text-pink-dark p-1 border-0" style="color: #880e4f;"
            title="Alternar Menú">
            <i class="fas fa-bars fa-lg icon-bars"></i>
            <i class="fas fa-times fa-lg icon-close"></i>
        </button>
    </div>

    <hr class="border-white opacity-50 my-2 flex-shrink-0">

    {{-- Lista de navegación — esta sección es la que hace scroll --}}
    <ul class="nav nav-pills flex-column mb-auto" id="sidebar-nav">
        @role('superadmin')
        <li>
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                title="Dashboard" style="color: #5c3d42;">
                <div class="icon-wrapper d-flex justify-content-center" style="min-width: 30px;">
                    <i class="fas fa-tachometer-alt fa-lg"></i>
                </div>
                <span class="ms-2 sidebar-text">Dashboard</span>
            </a>
        </li>
        <li>
            <a href="{{ route('ventas.index') }}" class="nav-link {{ request()->routeIs('ventas.*') ? 'active' : '' }}"
                title="Venta" style="color: #5c3d42;">
                <div class="icon-wrapper d-flex justify-content-center" style="min-width: 30px;">
                    <i class="fas fa-cash-register fa-lg"></i>
                </div>
                <span class="ms-2 sidebar-text">Venta</span>
            </a>
        </li>
        <li>
            <a href="{{ route('productos.consultar') }}"
                class="nav-link {{ request()->routeIs('productos.consultar') ? 'active' : '' }}" title="Consultar"
                style="color: #5c3d42;">
                <div class="icon-wrapper d-flex justify-content-center" style="min-width: 30px;">
                    <i class="fas fa-search fa-lg"></i>
                </div>
                <span class="ms-2 sidebar-text">Consultar</span>
            </a>
        </li>
        <li>
            <a href="{{ route('pedidos.index') }}"
                class="nav-link {{ request()->routeIs('pedidos.*') ? 'active' : '' }}" title="Pedidos Online"
                style="color: #5c3d42;">
                <div class="icon-wrapper d-flex justify-content-center" style="min-width: 30px;">
                    <i class="fas fa-shopping-basket fa-lg"></i>
                </div>
                <span class="ms-2 sidebar-text">Pedidos Online</span>
            </a>
        </li>
        <li>
            <a href="{{ route('calendario.index') }}"
                class="nav-link {{ request()->routeIs('calendario.*') ? 'active' : '' }}" title="Calendario"
                style="color: #5c3d42;">
                <div class="icon-wrapper d-flex justify-content-center" style="min-width: 30px;">
                    <i class="fas fa-calendar-alt fa-lg"></i>
                </div>
                <span class="ms-2 sidebar-text">Calendario</span>
            </a>
        </li>
        <li>
            <a href="{{ route('entradas.index') }}"
                class="nav-link {{ request()->routeIs('entradas.*') ? 'active' : '' }}" title="Entradas"
                style="color: #5c3d42;">
                <div class="icon-wrapper d-flex justify-content-center" style="min-width: 30px;">
                    <i class="fas fa-truck-loading fa-lg"></i>
                </div>
                <span class="ms-2 sidebar-text">Entradas</span>
            </a>
        </li>
        <li>
            <a href="{{ route('auditoria.index') }}"
                class="nav-link {{ request()->routeIs('auditoria.*') ? 'active' : '' }}" title="Auditoría"
                style="color: #5c3d42;">
                <div class="icon-wrapper d-flex justify-content-center" style="min-width: 30px;">
                    <i class="fas fa-clipboard-check fa-lg"></i>
                </div>
                <span class="ms-2 sidebar-text">Auditoría</span>
            </a>
        </li>
        <li>
            <a href="{{ route('productos.index') }}"
                class="nav-link {{ request()->routeIs('productos.*') ? 'active' : '' }}" title="Productos"
                style="color: #5c3d42;">
                <div class="icon-wrapper d-flex justify-content-center" style="min-width: 30px;">
                    <i class="fas fa-box fa-lg"></i>
                </div>
                <span class="ms-2 sidebar-text">Productos</span>
            </a>
        </li>
        <li>
            <a href="{{ route('marcas.index') }}" class="nav-link {{ request()->routeIs('marcas.*') ? 'active' : '' }}"
                title="Marcas" style="color: #5c3d42;">
                <div class="icon-wrapper d-flex justify-content-center" style="min-width: 30px;">
                    <i class="fas fa-tags fa-lg"></i>
                </div>
                <span class="ms-2 sidebar-text">Marcas</span>
            </a>
        </li>
        <li>
            <a href="{{ route('ubicaciones.index') }}"
                class="nav-link {{ request()->routeIs('ubicaciones.*') ? 'active' : '' }}" title="Ubicaciones"
                style="color: #5c3d42;">
                <div class="icon-wrapper d-flex justify-content-center" style="min-width: 30px;">
                    <i class="fas fa-map-marker-alt fa-lg"></i>
                </div>
                <span class="ms-2 sidebar-text">Ubicaciones</span>
            </a>
        </li>
        <li>
            <a href="{{ route('banners.index') }}"
                class="nav-link {{ request()->routeIs('banners.*') ? 'active' : '' }}" title="Portada de la tienda"
                style="color: #5c3d42;">
                <div class="icon-wrapper d-flex justify-content-center" style="min-width: 30px;">
                    <i class="fas fa-images fa-lg"></i>
                </div>
                <span class="ms-2 sidebar-text">Portada</span>
            </a>
        </li>
        <li>
            <a href="{{ route('apariencia.index') }}"
                class="nav-link {{ request()->routeIs('apariencia.*') ? 'active' : '' }}" title="Apariencia de la tienda"
                style="color: #5c3d42;">
                <div class="icon-wrapper d-flex justify-content-center" style="min-width: 30px;">
                    <i class="fas fa-palette fa-lg"></i>
                </div>
                <span class="ms-2 sidebar-text">Apariencia</span>
            </a>
        </li>
        <li>
            <a href="{{ route('empresas.index') }}"
                class="nav-link {{ request()->routeIs('empresas.*') ? 'active' : '' }}" title="Empresas"
                style="color: #5c3d42;">
                <div class="icon-wrapper d-flex justify-content-center" style="min-width: 30px;">
                    <i class="fas fa-building fa-lg"></i>
                </div>
                <span class="ms-2 sidebar-text">Empresas</span>
            </a>
        </li>
        <li>
            <a href="{{ route('facturas.index') }}"
                class="nav-link {{ request()->routeIs('facturas.*') ? 'active' : '' }}" title="Facturas"
                style="color: #5c3d42;">
                <div class="icon-wrapper d-flex justify-content-center" style="min-width: 30px;">
                    <i class="fas fa-file-invoice-dollar fa-lg"></i>
                </div>
                <span class="ms-2 sidebar-text">Facturas</span>
            </a>
        </li>
        <li>
            <a href="{{ route('pagos.index') }}" class="nav-link {{ request()->routeIs('pagos.*') ? 'active' : '' }}"
                title="pagos" style="color: #5c3d42;">
                <div class="icon-wrapper d-flex justify-content-center" style="min-width: 30px;">
                    <i class="fa-solid fa-money-check-dollar"></i>
                </div>
                <span class="ms-2 sidebar-text">Pagos</span>
            </a>
        </li>
        <li>
            <a href="{{ route('reportes.index') }}"
                class="nav-link {{ request()->routeIs('reportes.*') ? 'active' : '' }}" title="Reporte"
                style="color: #5c3d42;">
                <div class="icon-wrapper d-flex justify-content-center" style="min-width: 30px;">
                    <i class="fa-solid fa-chart-line"></i>
                </div>
                <span class="ms-2 sidebar-text">Reporte Venta</span>
            </a>
        </li>
        <li>
            <a href="{{ route('inventario.index') }}"
                class="nav-link {{ request()->routeIs('inventario.*') ? 'active' : '' }}" title="Inventario"
                style="color: #5c3d42;">
                <div class="icon-wrapper d-flex justify-content-center" style="min-width: 30px;">
                    <i class="fas fa-warehouse fa-lg"></i>
                </div>
                <span class="ms-2 sidebar-text">Inventario</span>
            </a>
        </li>

        @endrole

        @role('venta')
        <li>
            <a href="{{ route('ventas.index') }}" class="nav-link {{ request()->routeIs('ventas.*') ? 'active' : '' }}"
                title="Venta" style="color: #5c3d42;">
                <div class="icon-wrapper d-flex justify-content-center" style="min-width: 30px;">
                    <i class="fas fa-cash-register fa-lg"></i>
                </div>
                <span class="ms-2 sidebar-text">Venta</span>
            </a>
        </li>
        <li>
            <a href="{{ route('productos.consultar') }}"
                class="nav-link {{ request()->routeIs('productos.consultar') ? 'active' : '' }}" title="Consultar"
                style="color: #5c3d42;">
                <div class="icon-wrapper d-flex justify-content-center" style="min-width: 30px;">
                    <i class="fas fa-search fa-lg"></i>
                </div>
                <span class="ms-2 sidebar-text">Consultar</span>
            </a>
        </li>
        <li>
            <a href="{{ route('productos.index') }}"
                class="nav-link {{ request()->routeIs('productos.*') ? 'active' : '' }}" title="Productos"
                style="color: #5c3d42;">
                <div class="icon-wrapper d-flex justify-content-center" style="min-width: 30px;">
                    <i class="fas fa-box fa-lg"></i>
                </div>
                <span class="ms-2 sidebar-text">Productos</span>
            </a>
        </li>
        <li>
            <a href="{{ route('marcas.index') }}" class="nav-link {{ request()->routeIs('marcas.*') ? 'active' : '' }}"
                title="Marcas" style="color: #5c3d42;">
                <div class="icon-wrapper d-flex justify-content-center" style="min-width: 30px;">
                    <i class="fas fa-tags fa-lg"></i>
                </div>
                <span class="ms-2 sidebar-text">Marcas</span>
            </a>
        </li>
        <li>
            <a href="{{ route('ubicaciones.index') }}"
                class="nav-link {{ request()->routeIs('ubicaciones.*') ? 'active' : '' }}" title="Ubicaciones"
                style="color: #5c3d42;">
                <div class="icon-wrapper d-flex justify-content-center" style="min-width: 30px;">
                    <i class="fas fa-map-marker-alt fa-lg"></i>
                </div>
                <span class="ms-2 sidebar-text">Ubicaciones</span>
            </a>
        </li>
        <li>
            <a href="{{ route('entradas.index') }}"
                class="nav-link {{ request()->routeIs('entradas.*') ? 'active' : '' }}" title="Entradas"
                style="color: #5c3d42;">
                <div class="icon-wrapper d-flex justify-content-center" style="min-width: 30px;">
                    <i class="fas fa-truck-loading fa-lg"></i>
                </div>
                <span class="ms-2 sidebar-text">Entradas</span>
            </a>
        </li>
        <li>
            <a href="{{ route('auditoria.index') }}"
                class="nav-link {{ request()->routeIs('auditoria.*') ? 'active' : '' }}" title="Auditoría"
                style="color: #5c3d42;">
                <div class="icon-wrapper d-flex justify-content-center" style="min-width: 30px;">
                    <i class="fas fa-clipboard-check fa-lg"></i>
                </div>
                <span class="ms-2 sidebar-text">Auditoría</span>
            </a>
        </li>
        <li>
            <a href="{{ route('pedidos.index') }}"
                class="nav-link {{ request()->routeIs('pedidos.*') ? 'active' : '' }}" title="Pedidos Online"
                style="color: #5c3d42;">
                <div class="icon-wrapper d-flex justify-content-center" style="min-width: 30px;">
                    <i class="fas fa-shopping-cart fa-lg"></i>
                </div>
                <span class="ms-2 sidebar-text">Pedidos Online</span>
            </a>
        </li>
        @endrole
    </ul>

    <hr class="border-white opacity-50 my-2 flex-shrink-0">

    <div class="dropdown flex-shrink-0">
        <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle" id="dropdownUser1"
            data-bs-toggle="dropdown" aria-expanded="false" style="color: #5c3d42;">
            <img src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}&background=fff&color=5c3d42" alt=""
                width="32" height="32" class="rounded-circle flex-shrink-0 shadow-sm">
            <strong class="sidebar-text ms-2">{{ Auth::user()->name }}</strong>
        </a>
        <ul class="dropdown-menu text-small shadow border-0" aria-labelledby="dropdownUser1"
            style="background-color: #fce4ec;">
            <li><a class="dropdown-item" href="{{ route('profile.edit') }}" style="color: #5c3d42;">Perfil</a></li>
            <li>
                <hr class="dropdown-divider border-white opacity-50">
            </li>
            <li>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="dropdown-item" style="color: #5c3d42;">Cerrar Sesión</button>
                </form>
            </li>
        </ul>
    </div>
</div>

{{-- Fondo oscuro detrás del menú cuando se abre en celular/tablet --}}
<div id="sidebarBackdrop" class="sidebar-backdrop"></div>

<style>
    /* Active State Style */
    .nav-link.active {
        background-color: #ffffff !important;
        color: #d63384 !important;
        /* Proper Pink */
        font-weight: bold;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        border-radius: 12px;
    }

    .nav-link {
        display: flex;
        align-items: center;
        border-radius: 12px;
        padding: 10px 0;
        white-space: nowrap;
        transition: all 0.2s ease;
    }

    .nav-link:hover {
        background-color: rgba(255, 255, 255, 0.6);
        color: #d63384 !important;
    }

    /* --- PC: menú que se puede reducir a solo iconos --- */
    .icon-close { display: none; }

    @media (min-width: 992px) {
    
        .sidebar-collapsed {
            width: 60px !important;
        }

        /* Stack Header Vertically when collapsed to fit Button & Logo */
        .sidebar-collapsed .sidebar-header {
            flex-direction: column !important;
            gap: 10px;
            justify-content: center !important;
            padding-bottom: 5px;
        }

        /* Hide text when collapsed */
        .sidebar-collapsed .sidebar-text {
            display: none !important;
        }

        /* Center icons when collapsed */
        .sidebar-collapsed .nav-link {
            justify-content: center;
            padding-left: 0;
        }

        .sidebar-collapsed .dropdown-toggle::after {
            display: none !important;
        }

        /* Ensure Logo Wrapper centers perfectly */
        .sidebar-collapsed .logo-container {
            justify-content: center;
            width: 100%;
        }

    }

    /* El menú conserva su tamaño propio: no sigue la reducción de letra del resto del panel */
    #sidebar, .admin-topbar { font-size: 16px; }

    /* --- PC: menú más ancho y compacto; solo la lista hace scroll, el usuario queda siempre visible --- */
    @media (min-width: 992px) {
        #sidebar:not(.sidebar-collapsed) {
            width: 214px !important;
        }

        #sidebar {
            overflow: hidden !important;
            padding: 14px 12px !important;
        }

        #sidebar .sidebar-header {
            min-height: 44px !important;
            margin-bottom: 0.4rem !important;
            gap: 0.4rem;
        }

        #sidebar .logo-container { min-width: 0; flex: 1 1 auto; }

        #sidebar .logo-container .sidebar-text {
            font-size: 15px;
            line-height: 1.1;
            white-space: nowrap;
            letter-spacing: 0.04em;
        }

        #sidebar .sidebar-header #sidebarToggle {
            flex: 0 0 auto;
            width: 34px;
            height: 34px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.55);
        }

        #sidebar .sidebar-header #sidebarToggle:hover { background: #fff; }

        #sidebar #sidebar-nav {
            flex: 1 1 auto;
            flex-wrap: nowrap !important;
            min-height: 0;
            overflow-y: auto;
            overflow-x: hidden;
            margin-right: -6px;
            padding-right: 6px;
            scrollbar-width: thin;
            scrollbar-color: rgba(136, 14, 79, 0.25) transparent;
        }

        #sidebar #sidebar-nav::-webkit-scrollbar { width: 5px; }
        #sidebar #sidebar-nav::-webkit-scrollbar-thumb { background: rgba(136, 14, 79, 0.25); border-radius: 10px; }

        #sidebar #sidebar-nav .nav-link {
            padding: 7px 4px;
            font-size: 15px;
            margin-bottom: 2px;
        }

        #sidebar #sidebar-nav .nav-link i { font-size: 17px; }
        #sidebar #sidebar-nav .nav-link .icon-wrapper { min-width: 34px !important; }

        #sidebar:not(.sidebar-collapsed) .dropdown-menu { min-width: 200px; }
        #sidebar .dropdown strong { font-size: 14px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; max-width: 140px; display: inline-block; }

        /* Reducido a iconos */
        #sidebar.sidebar-collapsed { padding-left: 6px !important; padding-right: 6px !important; }
        #sidebar.sidebar-collapsed #sidebar-nav { margin-right: 0; padding-right: 0; }
    }

    /* --- Celular y tablet: el menú es un cajón que se abre con el botón de arriba --- */
    .sidebar-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(43, 32, 35, 0.45);
        z-index: 1040;
        opacity: 0;
        visibility: hidden;
        transition: opacity 0.25s ease, visibility 0.25s ease;
    }

    .admin-topbar { display: none; }

    @media (max-width: 991.98px) {
        #sidebar {
            position: fixed !important;
            top: 0;
            left: 0;
            bottom: 0;
            width: min(280px, 85vw) !important;
            height: 100vh !important;
            height: 100dvh !important;
            transform: translateX(-105%);
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
            z-index: 1050 !important;
            box-shadow: none !important;
        }

        #sidebar.sidebar-open {
            transform: none;
            box-shadow: 0 0 40px rgba(0, 0, 0, 0.25) !important;
        }

        body.sidebar-bloqueado .sidebar-backdrop {
            opacity: 1;
            visibility: visible;
        }

        body.sidebar-bloqueado { overflow: hidden; }

        .icon-bars { display: none; }
        .icon-close { display: inline-block; }

        #sidebar .nav-link { padding: 12px 0; }

        /* Barra superior fija con el botón del menú */
        .admin-topbar {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            position: sticky;
            top: 0;
            z-index: 900;
            height: 54px;
            padding: 0 0.9rem;
            background: #fff;
            border-bottom: 1px solid #f0e4ea;
            box-shadow: 0 1px 6px rgba(136, 14, 79, 0.06);
        }

        .admin-topbar button {
            border: 0;
            background: #fae1e5;
            color: #880e4f;
            width: 40px;
            height: 40px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .admin-topbar img { width: 32px; height: 32px; border-radius: 50%; object-fit: cover; }
        .admin-topbar strong { color: #5c3d42; font-size: 0.95rem; letter-spacing: 0.04em; text-transform: uppercase; }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const sidebar = document.getElementById('sidebar');
        const toggleBtn = document.getElementById('sidebarToggle');
        const abrirBtn = document.getElementById('sidebarOpen');
        const fondo = document.getElementById('sidebarBackdrop');
        const movil = window.matchMedia('(max-width: 991.98px)');

        // PC: recordar si el menú estaba reducido a iconos
        if (localStorage.getItem('sidebar_collapsed') === 'true') {
            sidebar.classList.add('sidebar-collapsed');
        }

        function abrir() {
            sidebar.classList.add('sidebar-open');
            document.body.classList.add('sidebar-bloqueado');
        }
        function cerrar() {
            sidebar.classList.remove('sidebar-open');
            document.body.classList.remove('sidebar-bloqueado');
        }

        toggleBtn.addEventListener('click', function () {
            if (movil.matches) { cerrar(); return; }   // en celular el botón del menú lo cierra
            sidebar.classList.toggle('sidebar-collapsed');
            localStorage.setItem('sidebar_collapsed', sidebar.classList.contains('sidebar-collapsed'));
        });

        if (abrirBtn) abrirBtn.addEventListener('click', abrir);
        fondo.addEventListener('click', cerrar);
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape') cerrar(); });
        sidebar.querySelectorAll('#sidebar-nav a').forEach(function (a) { a.addEventListener('click', cerrar); });

        // Si la pantalla crece a PC con el menú abierto, se limpia el estado
        const alCambiar = function () { if (!movil.matches) cerrar(); };
        movil.addEventListener ? movil.addEventListener('change', alCambiar) : movil.addListener(alCambiar);
    });
</script>