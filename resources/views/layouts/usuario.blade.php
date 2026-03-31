<x-app-layout>
    <div class="flex bg-[#1a1c20]"> {{-- Aseguramos fondo oscuro en el contenedor padre --}}

        <main class="flex-1 min-h-screen bg-[#1a1c20] p-6 overflow-y-auto">
            <div class="max-w-7xl mx-auto">
                @yield('content')
            </div>
        </main>

    </div>
</x-app-layout>