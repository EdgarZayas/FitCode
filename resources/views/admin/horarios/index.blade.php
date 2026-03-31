<x-app-layout>
    <div class="flex min-h-screen bg-[#1a1c20]">

        <main class="flex-1 p-10 overflow-y-auto">
            <div class="max-w-5xl mx-auto">
                <div class="mb-8">
                    <h1 class="text-4xl font-bold text-white tracking-tight">Horarios del gimnasio</h1>
                    <p class="text-[#85888f] mt-1 text-lg">Gestiona la disponibilidad semanal y días especiales</p>
                </div>

                <div class="bg-[#2c2f36] rounded-2xl border border-gray-800/50 shadow-xl p-6">
                    <div class="space-y-4">
                        @foreach($horarios as $h)
                        <div x-data="{ openEdit: false }" 
                             class="bg-[#1f2228] rounded-xl border p-5 flex items-center justify-between transition 
                             {{ $h->resaltado ? 'border-yellow-500 shadow-[0_0_15px_rgba(234,179,8,0.1)]' : 'border-gray-800' }}">
                            
                            <div class="w-1/4">
                                <h3 class="text-white font-bold text-lg">{{ $h->dia }}</h3>
                                <p class="text-[11px] text-[#85888f] font-medium uppercase">
                                    {{ $h->cerrado ? 'Día Cerrado' : 'Horario de Atención' }}
                                </p>
                            </div>

                            <div class="w-1/6 text-center text-white font-medium">
                                <span class="text-xs text-[#85888f] block uppercase mb-1">Apertura</span>
                                {{ $h->cerrado ? '--' : date('H:i', strtotime($h->hora_apertura)) }}
                            </div>

                            <div class="w-1/6 text-center text-white font-medium">
                                <span class="text-xs text-[#85888f] block uppercase mb-1">Cierre</span>
                                {{ $h->cerrado ? '--' : date('H:i', strtotime($h->hora_cierre)) }}
                            </div>

                            <div class="w-1/6 flex justify-center">
                                @if($h->cerrado)
                                    <span class="bg-red-900/30 text-red-500 border border-red-800/50 text-[10px] font-bold px-3 py-1 rounded-full flex items-center gap-1 uppercase">
                                        Cerrado
                                    </span>
                                @elseif($h->resaltado)
                                    <span class="bg-yellow-900/30 text-yellow-500 border border-yellow-700/50 text-[10px] font-bold px-3 py-1 rounded-full flex items-center gap-1 uppercase">
                                        Especial
                                    </span>
                                @else
                                    <span class="bg-green-900/30 text-green-500 border border-green-800/50 text-[10px] font-bold px-3 py-1 rounded-full flex items-center gap-1 uppercase">
                                        Normal
                                    </span>
                                @endif
                            </div>

                            <div class="flex gap-2">
                                <button @click="openEdit = true" class="bg-[#3a3e47] hover:bg-gray-600 text-white text-xs font-bold px-4 py-2 rounded-lg transition border border-gray-700 flex items-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-3.5 h-3.5"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L6.832 19.82a4.5 4.5 0 0 1-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 0 1 1.13-1.897L16.863 4.487Zm0 0L19.5 7.125" /></svg>
                                    Editar
                                </button>
                                <form action="{{ route('admin.horarios.cerrar', $h->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="text-white text-xs font-bold px-4 py-2 rounded-lg transition shadow-lg {{ $h->cerrado ? 'bg-blue-600' : 'bg-[#ff0000]' }}">
                                        {{ $h->cerrado ? 'Abrir' : 'Cerrar' }}
                                    </button>
                                </form>
                            </div>

                            <div x-show="openEdit" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80 backdrop-blur-sm" x-cloak style="display: none;">
                                <div @click.away="openEdit = false" class="bg-[#2c2f36] w-full max-w-md rounded-2xl shadow-2xl border border-gray-700 p-8 relative text-left">
                                    <button @click="openEdit = false" class="absolute top-4 right-4 text-[#85888f] hover:text-white text-2xl">&times;</button>
                                    
                                    <div class="mb-6">
                                        <h2 class="text-2xl font-bold text-white">Editar Horario</h2>
                                        <p class="text-[#85888f] text-sm">Día: {{ $h->dia }}</p>
                                    </div>

                                    <form method="POST" action="{{ route('admin.horarios.update', $h->id) }}" class="space-y-5">
                                        @csrf @method('PUT')
                                        
                                        <div class="grid grid-cols-2 gap-4">
                                            <div>
                                                <label class="block text-sm font-bold text-white mb-2">Apertura</label>
                                                <input type="time" name="hora_apertura" value="{{ $h->hora_apertura }}" class="w-full bg-[#1f2228] border-none rounded-xl py-3 px-4 text-white focus:ring-2 focus:ring-[#ff0000]">
                                            </div>
                                            <div>
                                                <label class="block text-sm font-bold text-white mb-2">Cierre</label>
                                                <input type="time" name="hora_cierre" value="{{ $h->hora_cierre }}" class="w-full bg-[#1f2228] border-none rounded-xl py-3 px-4 text-white focus:ring-2 focus:ring-[#ff0000]">
                                            </div>
                                        </div>

                                        <div class="bg-[#1f2228] p-4 rounded-xl border border-gray-700">
                                            <label class="flex items-center gap-3 cursor-pointer group">
                                                <input type="hidden" name="resaltado" value="0">
                                                <input type="checkbox" name="resaltado" value="1" {{ $h->resaltado ? 'checked' : '' }}
                                                       class="w-5 h-5 rounded border-gray-700 bg-[#2c2f36] text-[#ff0000] focus:ring-[#ff0000]">
                                                <span class="text-white font-medium group-hover:text-yellow-500 transition">Marcar como día especial</span>
                                            </label>
                                        </div>

                                        <div class="flex gap-4 pt-4">
                                            <button type="button" @click="openEdit = false" class="flex-1 bg-[#3a3e47] text-white font-bold py-3 rounded-xl hover:bg-gray-600 transition">Cancelar</button>
                                            <button type="submit" class="flex-1 bg-[#ff0000] text-white font-bold py-3 rounded-xl shadow-lg hover:bg-red-700 transition">Guardar</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </main>
    </div>
</x-app-layout>