<x-app-layout>
    <div class="p-10">
        <div class="max-w-7xl mx-auto">
            
            <div class="mb-10 flex items-end justify-between">
                <div>
                    <h1 class="text-4xl font-bold text-white tracking-tight">Panel de Administración</h1>
                    <p class="text-[#85888f] mt-1 text-lg">Resumen de actividad y estado del gimnasio</p>
                </div>
                <div class="text-right">
                    <p class="text-sm text-[#85888f]">Fecha actual</p>
                    <p class="text-xl font-bold text-white capitalize">{{ \Carbon\Carbon::now()->locale('es')->isoFormat('D [de] MMMM, YYYY') }}</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">

                <div class="bg-[#2c2f36] p-6 rounded-2xl border border-gray-800 shadow-xl relative overflow-hidden group hover:border-blue-500/30 transition-all">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-blue-600/10 rounded-full blur-3xl -mr-6 -mt-6 transition group-hover:bg-blue-600/20"></div>
                    <div class="relative z-10">
                        <div class="flex justify-between items-start mb-4">
                            <h3 class="text-[#85888f] text-xs font-bold uppercase tracking-widest">Clientes</h3>
                            <span class="bg-blue-500/10 text-blue-500 p-2 rounded-lg">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" /></svg>
                            </span>
                        </div>
                        <p class="text-4xl font-bold text-white">{{ $clientesRegistrados }}</p>
                        <p class="text-sm text-[#85888f] mt-1">Total registrados</p>
                    </div>
                </div>

                <div class="bg-[#2c2f36] p-6 rounded-2xl border border-gray-800 shadow-xl relative overflow-hidden group hover:border-green-500/30 transition-all">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-green-600/10 rounded-full blur-3xl -mr-6 -mt-6 transition group-hover:bg-green-600/20"></div>
                    <div class="relative z-10">
                        <div class="flex justify-between items-start mb-4">
                            <h3 class="text-[#85888f] text-xs font-bold uppercase tracking-widest">Activos</h3>
                            <span class="bg-green-500/10 text-green-500 p-2 rounded-lg">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                            </span>
                        </div>
                        <p class="text-4xl font-bold text-white">{{ $membresiasActivas }}</p>
                        <p class="text-sm text-[#85888f] mt-1">Suscripciones vigentes</p>
                    </div>
                </div>

                <div class="bg-[#2c2f36] p-6 rounded-2xl border border-gray-800 shadow-xl relative overflow-hidden group hover:border-purple-500/30 transition-all">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-purple-600/10 rounded-full blur-3xl -mr-6 -mt-6 transition group-hover:bg-purple-600/20"></div>
                    <div class="relative z-10">
                        <div class="flex justify-between items-start mb-4">
                            <h3 class="text-[#85888f] text-xs font-bold uppercase tracking-widest">Asistencia</h3>
                            <span class="bg-purple-500/10 text-purple-500 p-2 rounded-lg">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M11.35 3.836c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25ZM6.75 12h.008v.008H6.75V12Zm0 3h.008v.008H6.75V15Zm0 3h.008v.008H6.75V18Z" /></svg>
                            </span>
                        </div>
                        <p class="text-4xl font-bold text-white">{{ $asistenciasHoy }}</p>
                        <p class="text-sm text-[#85888f] mt-1">Visitas hoy</p>
                    </div>
                </div>

                <div class="bg-[#2c2f36] p-6 rounded-2xl border border-gray-800 shadow-xl relative overflow-hidden group hover:border-yellow-500/30 transition-all">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-yellow-600/10 rounded-full blur-3xl -mr-6 -mt-6 transition group-hover:bg-yellow-600/20"></div>
                    <div class="relative z-10">
                        <div class="flex justify-between items-start mb-4">
                            <h3 class="text-[#85888f] text-xs font-bold uppercase tracking-widest">Ingresos Mes</h3>
                            <span class="bg-yellow-500/10 text-yellow-500 p-2 rounded-lg">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                            </span>
                        </div>
                        <p class="text-4xl font-bold text-white">${{ number_format($gananciasMes, 2) }}</p>
                        <p class="text-sm text-[#85888f] mt-1">Facturación mensual</p>
                    </div>
                </div>

            </div>

            <div class="bg-[#2c2f36] rounded-2xl border border-gray-800/50 shadow-xl p-8">
                <div class="flex items-center gap-3 mb-6">
                    <div class="bg-red-500/10 p-2 rounded-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="#ff0000" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-white">Horarios de Operación</h2>
                        <p class="text-sm text-[#85888f]">Vista rápida de la semana</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                    @foreach($horarios as $h)
                    <div class="p-4 rounded-xl border flex flex-col items-center text-center justify-center transition hover:scale-[1.02]
                        {{ $h->resaltado 
                            ? 'bg-[#2c2f36] border-yellow-500/50 shadow-[0_0_15px_rgba(234,179,8,0.1)]' 
                            : ($h->cerrado ? 'bg-[#1f2228] border-red-900/30 opacity-75' : 'bg-[#1f2228] border-gray-800') 
                        }}">
                        
                        <h4 class="text-lg font-bold mb-1 {{ $h->resaltado ? 'text-yellow-500' : 'text-white' }}">
                            {{ $h->dia }}
                            @if($h->resaltado) <span class="text-xs ml-1">★</span> @endif
                        </h4>

                        @if($h->cerrado)
                            <span class="text-red-500 font-bold text-xs uppercase bg-red-500/10 px-2 py-1 rounded">Cerrado</span>
                        @else
                            <p class="text-[#85888f] text-sm font-medium">
                                {{ date('g:i A', strtotime($h->hora_apertura)) }} - {{ date('g:i A', strtotime($h->hora_cierre)) }}
                            </p>
                        @endif

                        @if($h->resaltado)
                            <p class="text-[10px] text-yellow-600 font-bold uppercase mt-2 tracking-wide">Horario Especial</p>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>
</x-app-layout>