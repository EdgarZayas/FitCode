<x-app-layout>
    <div x-data="{ openCreate: false }" class="flex min-h-screen bg-[#1a1c20]">

        <main class="flex-1 p-10 overflow-y-auto">
            <div class="max-w-6xl mx-auto">
                <div class="flex justify-between items-start mb-8">
                    <div>
                        <h1 class="text-4xl font-bold text-white tracking-tight">Membresías</h1>
                        <p class="text-[#85888f] mt-1 text-lg">Gestiona los planes de membresía</p>
                    </div>
                    <button @click="openCreate = true" class="bg-[#ff0000] hover:bg-red-700 text-white px-5 py-2.5 rounded-xl font-bold flex items-center gap-2 transition shadow-lg shadow-red-900/20 active:scale-95">
                        <span class="text-xl">+</span> Nueva Membresía
                    </button>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($membresias as $m)
                    <div x-data="{ openEdit: false }" class="bg-[#2c2f36] p-7 rounded-2xl border border-gray-800/50 shadow-xl flex flex-col">
                        <h3 class="text-xl font-bold text-white">{{ $m->nombre }}</h3>
                        <p class="text-[#85888f] text-sm mt-1 mb-6">Membresía por {{ $m->duracion_dias }} días</p>

                        <div class="space-y-4 mb-8">
                            <div class="flex justify-between items-center text-sm">
                                <span class="text-[#85888f] italic">Duración</span>
                                <span class="text-white font-bold">{{ $m->duracion_dias }} días</span>
                            </div>
                            <div class="flex justify-between items-center text-sm">
                                <span class="text-[#85888f] italic">$ Precio</span>
                                <span class="text-white font-bold text-lg">${{ number_format($m->precio, 0) }}</span>
                            </div>
                        </div>

                        <div class="mt-auto space-y-3">
                            <form method="POST" action="{{ route('admin.membresias.destroy', $m) }}">
                                @csrf @method('DELETE')
                                <button type="submit" class="w-full bg-[#cc2d4a] hover:bg-red-800 text-white py-2.5 rounded-lg font-semibold transition">
                                    Eliminar
                                </button>
                            </form>
                            <button @click="openEdit = true" class="w-full bg-[#3a3e47] hover:bg-gray-600 text-white py-2.5 rounded-lg font-semibold border border-gray-700/50 transition">
                                Editar
                            </button>
                        </div>

                        <div x-show="openEdit" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80 backdrop-blur-sm" x-cloak style="display: none;">
                            <div @click.away="openEdit = false" class="bg-[#2c2f36] w-full max-w-md rounded-2xl shadow-2xl border border-gray-700 p-8 relative text-left">
                                <button @click="openEdit = false" class="absolute top-4 right-4 text-[#85888f] hover:text-white text-2xl">&times;</button>
                                
                                <div class="mb-6">
                                    <h2 class="text-2xl font-bold text-white">Editar Membresía</h2>
                                    <p class="text-[#85888f] text-sm">Modifica los detalles del plan</p>
                                </div>

                                <form method="POST" action="{{ route('admin.membresias.update', $m) }}" class="space-y-5">
                                    @csrf @method('PUT')
                                    <div>
                                        <label class="block text-sm font-medium text-white mb-2 font-bold">Nombre *</label>
                                        <input type="text" name="nombre" value="{{ $m->nombre }}" maxlength="50" required class="w-full bg-[#1f2228] border-none rounded-xl py-3 px-4 text-white focus:ring-2 focus:ring-[#ff0000]">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-white mb-2 font-bold">Duración (días) *</label>
                                        <input type="number" name="duracion_dias" value="{{ $m->duracion_dias }}" required min="1" max="9999999999" maxlength="10" class="w-full bg-[#1f2228] border-none rounded-xl py-3 px-4 text-white focus:ring-2 focus:ring-[#ff0000]">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-white mb-2 font-bold">Precio *</label>
                                        <input type="number" name="precio" value="{{ $m->precio }}" required step="0.01" min="0" max="9999999999" maxlength="10" class="w-full bg-[#1f2228] border-none rounded-xl py-3 px-4 text-white focus:ring-2 focus:ring-[#ff0000]">
                                    </div>
                                    <div class="flex gap-4 pt-4">
                                        <button type="button" @click="openEdit = false" class="flex-1 bg-[#3a3e47] text-white font-bold py-3 rounded-xl hover:bg-gray-600 transition">Cancelar</button>
                                        <button type="submit" class="flex-1 bg-[#ff0000] text-white font-bold py-3 rounded-xl shadow-lg hover:bg-red-700 transition">Actualizar</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </main>

        <div x-show="openCreate" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80 backdrop-blur-sm" x-cloak style="display: none;">
            <div @click.away="openCreate = false" class="bg-[#2c2f36] w-full max-w-md rounded-2xl shadow-2xl border border-gray-700 p-8 relative">
                <button @click="openCreate = false" class="absolute top-4 right-4 text-[#85888f] hover:text-white text-2xl">&times;</button>
                <div class="mb-6">
                    <h2 class="text-2xl font-bold text-white">Agregar Nueva Membresía</h2>
                    <p class="text-[#85888f] text-sm">Crea un nuevo plan de membresía</p>
                </div>
                <form method="POST" action="{{ route('admin.membresias.store') }}" class="space-y-5">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-white mb-2 font-bold">Nombre *</label>
                        <input type="text" name="nombre" placeholder="Ej: Mensual" maxlength="50" required class="w-full bg-[#1f2228] border-none rounded-xl py-3 px-4 text-white focus:ring-2 focus:ring-[#ff0000]">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-white mb-2 font-bold">Duración (días) *</label>
                        <input type="number" name="duracion_dias" placeholder="Ej: 30" required min="1" max="9999999999" maxlength="10" class="w-full bg-[#1f2228] border-none rounded-xl py-3 px-4 text-white focus:ring-2 focus:ring-[#ff0000]">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-white mb-2 font-bold">Precio *</label>
                        <input type="number" name="precio" placeholder="Ej: 500" required step="0.01" min="0" max="9999999999" maxlength="10" class="w-full bg-[#1f2228] border-none rounded-xl py-3 px-4 text-white focus:ring-2 focus:ring-[#ff0000]">
                    </div>
                    <div class="flex gap-4 pt-4">
                        <button type="button" @click="openCreate = false" class="flex-1 bg-[#3a3e47] text-white font-bold py-3 rounded-xl hover:bg-gray-600 transition">Cancelar</button>
                        <button type="submit" class="flex-1 bg-[#ff0000] text-white font-bold py-3 rounded-xl shadow-lg hover:bg-red-700 transition">Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>