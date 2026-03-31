<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'FIT CODE'))</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">

    <!-- App styles -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    @stack('styles')
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Alpine -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- QR -->
    <script src="https://cdn.jsdelivr.net/npm/qrcodejs/qrcode.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>

<body class="font-sans antialiased bg-[#1a1c20] text-white app-dark">

<div class="flex h-screen overflow-hidden">

    {{-- Sidebar (puedes usar componente o include) --}}
    {{-- <x-sidebar /> --}}
    @include('components.sidebar')

    <div class="flex-1 flex flex-col h-screen overflow-hidden">

        {{-- TOPBAR --}}
        <header class="bg-[#2c2f36] border-b border-gray-800 shadow z-10">
            <div class="container-fluid px-4 py-3 d-flex justify-content-between align-items-center">

                <div class="d-flex align-items-center gap-3">
                    <button id="toggleSidebar" class="btn btn-ghost btn-sm d-lg-none">
                        <i class="bi bi-list"></i>
                    </button>

                    <div>
                        <h1 class="h5 mb-0">@yield('title', 'FIT CODE')</h1>
                        <small class="text-muted">@yield('subtitle')</small>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-3">

                    {{-- Carrito --}}
                    <a href="{{ route('cart.index') }}" class="btn btn-icon position-relative text-white">
                        <i class="bi bi-cart3 fs-5"></i>
                        <span class="badge bg-danger position-absolute top-0 start-100 translate-middle">
                            {{ count(session('cart', [])) }}
                        </span>
                    </a>

                    {{-- Usuario --}}
                    @auth
                        <div class="dropdown">
                            <a class="d-flex align-items-center text-decoration-none text-white"
                               href="#" data-bs-toggle="dropdown">
                                <img
                                    src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=222&color=fff"
                                    class="rounded-circle me-2"
                                    width="32"
                                    height="32"
                                    alt="">
                                <span class="d-none d-md-inline">{{ auth()->user()->name }}</span>
                            </a>

                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <a class="dropdown-item" href="{{ route('myorders.index') }}">
                                        Mis pedidos
                                    </a>
                                </li>

                                @if(auth()->user()->role === 'admin')
                                    <li>
                                        <a class="dropdown-item" href="{{ route('admin.products.index') }}">
                                            Panel Admin
                                        </a>
                                    </li>
                                @endif

                                <li><hr class="dropdown-divider"></li>

                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button class="dropdown-item text-danger">
                                            Cerrar sesión
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm">
                            Login
                        </a>
                    @endauth
                </div>
            </div>
        </header>
        
        {{-- CONTENIDO --}}
        <main class="flex-1 overflow-x-hidden overflow-y-auto bg-[#1a1c20]">
            {{-- Renderiza solo UNO de los dos (verifica qué existe) --}}
            @if(trim($slot ?? '') !== '')
                {{ $slot }}
            @else
                <div class="container-fluid px-4 py-4">
                    @if(session('success'))
                        <div class="alert alert-success shadow-sm">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger shadow-sm">
                            {{ session('error') }}
                        </div>
                    @endif

                    {{-- Renderiza contenido tradicional --}}
                    @yield('content')
                </div>
            @endif
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/app.js') }}"></script>
@stack('scripts')

<script>
    // Enforce 10-digit max for numeric fields.
    document.addEventListener('input', (event) => {
        const el = event.target;
        if (!el.matches('input[type="number"][name="quantity"], input[type="number"][name="price"], input[type="number"][name="duracion_dias"], input[type="number"][name="precio"]')) {
            return;
        }

        const maxLen = 10;
        if (el.value.length > maxLen) {
            el.value = el.value.slice(0, maxLen);
        }
    });
</script>

</body>
</html>