<x-app-layout>
    <div class="flex min-h-screen bg-[#1a1c20]">

        <main class="flex-1 p-10 overflow-y-auto">
            <div class="max-w-6xl mx-auto">
                <div class="flex justify-between items-start mb-8">
                    <div>
                        <h1 class="text-4xl font-bold text-white tracking-tight">Clientes</h1>
                        <p class="text-[#85888f] mt-1 text-lg">Gestiona los miembros del gimnasio</p>
                    </div>
                </div>

                <div class="bg-[#2c2f36] rounded-2xl border border-gray-800/50 shadow-xl overflow-hidden">
                    <div class="p-6 border-b border-gray-800">
                        <h3 class="text-lg font-bold text-white">Lista de Clientes</h3>
                        <p class="text-sm text-[#85888f]">Total: {{ $usuarios->count() }} clientes registrados</p>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead>
                                <tr class="text-[#85888f] text-sm uppercase tracking-wider border-b border-gray-800">
                                    <th class="px-6 py-4 font-semibold">Nombre</th>
                                    <th class="px-6 py-4 font-semibold">Correo</th>
                                    <th class="px-6 py-4 font-semibold">Membresía</th>
                                    <th class="px-6 py-4 font-semibold text-center">Estado</th>
                                    <th class="px-6 py-4 font-semibold text-right">Acciones</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-800">
                                @foreach($usuarios as $usuario)
                                <tr class="hover:bg-white/5 transition-colors">
                                    <td class="px-6 py-4 text-white font-medium">{{ $usuario->name }}</td>
                                    <td class="px-6 py-4 text-[#85888f]">{{ $usuario->email }}</td>
                                    <td class="px-6 py-4 text-sm">
                                        @if($usuario->membresiaActiva)
                                            <span class="text-white">{{ $usuario->membresiaActiva->membresia->nombre }}</span>
                                        @else
                                            <form action="{{ route('admin.membresias.asignar') }}" method="POST" class="flex gap-2">
                                                @csrf
                                                <input type="hidden" name="user_id" value="{{ $usuario->id }}">
                                                <select name="membresia_id" required class="bg-[#1f2228] text-[11px] text-white border-none rounded-lg focus:ring-1 focus:ring-red-500 py-1 pl-2 pr-6">
                                                    <option value="">Elegir...</option>
                                                    @foreach($membresias as $m)
                                                        <option value="{{ $m->id }}">{{ $m->nombre }}</option>
                                                    @endforeach
                                                </select>
                                                <button class="bg-blue-600 hover:bg-blue-700 text-white text-[10px] font-bold px-2 py-1 rounded-lg transition">Asignar</button>
                                            </form>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        @if($usuario->membresiaActiva)
                                            <span class="bg-[#ff0000] text-white text-[10px] font-bold px-3 py-1 rounded-full uppercase tracking-tighter">Activo</span>
                                        @else
                                            <span class="bg-gray-700 text-[#85888f] text-[10px] font-bold px-3 py-1 rounded-full uppercase tracking-tighter">Inactivo</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex justify-end items-center gap-3">
                                            @if($usuario->membresiaActiva)
                                                <form method="POST" action="{{ route('admin.membresias.cancelar', $usuario->membresiaActiva->id) }}">
                                                    @csrf
                                                    <button class="text-[#85888f] hover:text-red-500 transition" title="Cancelar Membresía">
                                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                                                    </button>
                                                </form>
                                            @endif
                                            <form method="POST" action="{{ route('admin.usuarios.destroy', $usuario) }}" onsubmit="return confirm('¿Eliminar este usuario? Esta acción no se puede deshacer.');">
                                                @csrf
                                                @method('DELETE')
                                                <button class="text-[#85888f] hover:text-white transition" title="Eliminar usuario">
                                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" /></svg>
                                                </button>
                                            </form>
                                        </div>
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
</x-app-layout>