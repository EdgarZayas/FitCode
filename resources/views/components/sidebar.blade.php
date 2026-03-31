<aside id="appSidebar" class="w-64 bg-[#1a1c20] text-white flex flex-col border-r border-gray-800 hidden md:flex flex-shrink-0 h-screen sticky top-0">
    
    <div class="p-6 h-20 flex items-center">
        <div>
            @if(Auth::user()->role === 'admin') 
                <h2 class="text-xl font-bold text-white leading-none">Panel Admin</h2>
                <p class="text-xs text-[#85888f] mt-1">Administración</p>
            @else
                <h2 class="text-xl font-bold text-white leading-none">Mi Cuenta</h2>
                <p class="text-xs text-[#85888f] mt-1">Bienvenido, {{ Auth::user()->name }}</p>
            @endif
        </div>
    </div>
    
    <nav class="flex-1 px-4 space-y-2 overflow-y-auto py-4">
        @php
            $menu = [];

            // LÓGICA DE ROLES
            // Asegúrate de que esta condición coincida con tu base de datos
            if (Auth::user()->role === 'admin') {
                
// --- MENÚ ADMIN ---
                $menu = [
                    ['route' => 'admin.dashboard', 'label' => 'Inicio', 'icon' => 'home'],
                    ['route' => 'admin.membresias.index', 'label' => 'Membresías', 'icon' => 'card'],
                    ['route' => 'admin.usuarios_activos', 'label' => 'Clientes', 'icon' => 'users'], 
                    ['route' => 'admin.horarios.index', 'label' => 'Horario', 'icon' => 'clock'],
                    ['route' => 'admin.products.index', 'label' => 'Productos', 'icon' => 'product'],
                    ['route' => 'admin.orders.index', 'label' => 'Pedidos', 'icon' => 'orders'],
                ];

            } else {

                // --- MENÚ USUARIO (Tus rutas) ---
                $menu = [
                    ['route' => 'dashboard', 'label' => 'Inicio', 'icon' => 'home'],
                    ['route' => 'profile.edit', 'label' => 'Mi Perfil', 'icon' => 'user'],
                    ['route' => 'usuario.membresias.index', 'label' => 'Comprar Membresía', 'icon' => 'cart'],
                    ['route' => 'usuario.membresias.historial', 'label' => 'Mis Membresías', 'icon' => 'list'],
                    ['route' => 'products.index', 'label' => 'Productos', 'icon' => 'product'],
                    ['route' => 'myorders.index', 'label' => 'Mis Pedidos', 'icon' => 'orders'],
                    ['route' => 'cart.index', 'label' => 'Carrito', 'icon' => 'cart'],
                ];
            }
        @endphp

        @foreach($menu as $item)
            @if(Route::has($item['route']))
                @php
                    $active = request()->routeIs($item['route']);
                    $baseClasses = 'flex items-center gap-3 px-4 py-3 rounded-xl transition';
                    $activeClasses = 'bg-gradient-to-r from-[var(--accent)] to-[var(--accent-dark)] text-white shadow-lg';
                    $inactiveClasses = 'text-[#85888f] hover:text-white hover:bg-white/5';
                    $iconMap = [
                        'home' => 'bi-house',
                        'card' => 'bi-credit-card',
                        'users' => 'bi-people',
                        'clock' => 'bi-clock',
                        'user' => 'bi-person',
                        'cart' => 'bi-cart3',
                        'list' => 'bi-list',
                        'product' => 'bi-box-seam',
                        'orders' => 'bi-receipt'
                    ];
                    $iconClass = $iconMap[$item['icon']] ?? 'bi-circle';
                @endphp

                <a href="{{ route($item['route']) }}" class="{{ $baseClasses }} {{ $active ? $activeClasses : $inactiveClasses }}">
                    <i class="bi {{ $iconClass }} text-lg"></i>
                    <span class="text-sm {{ $active ? 'font-bold' : 'font-medium' }}">{{ $item['label'] }}</span>
                </a>
            @endif
        @endforeach
    </nav>

    <div class="p-4 border-t border-gray-800">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="flex items-center gap-3 px-4 py-3 text-[#85888f] hover:text-red-500 w-full transition rounded-xl hover:bg-red-500/10">
                <span>🚪</span>
                <span class="text-sm font-medium">Cerrar Sesión</span>
            </button>
        </form>
    </div>
</aside>