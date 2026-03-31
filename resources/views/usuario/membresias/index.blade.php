@extends('layouts.usuario')

@section('content')
<div class="p-8">
    <div class="mb-10">
        <h1 class="text-3xl font-bold text-white tracking-tight">Membresías Disponibles</h1>
        <p class="text-[#85888f] mt-2">Elige el plan que mejor se adapte a tu entrenamiento y alcanza tus objetivos.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @foreach($membresias as $membresia)
            <div class="bg-[#2c2f36] border border-gray-800 rounded-3xl p-8 flex flex-col transition-all duration-300 hover:border-red-600/50 hover:shadow-[0_0_30px_rgba(255,0,0,0.1)] group">
                
                <div class="mb-6">
                    <h3 class="text-xl font-bold text-white group-hover:text-red-500 transition-colors uppercase tracking-widest">
                        {{ $membresia->nombre }}
                    </h3>
                    <div class="mt-4 flex items-baseline">
                        <span class="text-4xl font-extrabold text-white">${{ number_format($membresia->precio, 0) }}</span>
                        <span class="text-[#85888f] ml-2">/ {{ $membresia->duracion_dias }} días</span>
                    </div>
                </div>

                <ul class="space-y-4 mb-8 flex-1">
                    <li class="flex items-center text-gray-300 text-sm">
                        <svg class="w-5 h-5 text-red-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        Acceso completo a máquinas
                    </li>
                    <li class="flex items-center text-gray-300 text-sm">
                        <svg class="w-5 h-5 text-red-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        Área de peso libre
                    </li>
                    <li class="flex items-center text-gray-300 text-sm">
                        <svg class="w-5 h-5 text-red-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        Código QR de acceso inmediato
                    </li>
                </ul>

                @if(!$membresiaActiva)
                    <form method="POST" action="{{ route('usuario.membresias.adquirir', $membresia) }}">
                        @csrf
                        <button class="w-full bg-[#1a1c20] group-hover:bg-red-600 text-white font-bold py-4 rounded-2xl transition-all duration-300 border border-gray-700 group-hover:border-red-600 shadow-lg">
                            Adquirir Plan
                        </button>
                    </form>
                @else
                    <button disabled class="w-full bg-gray-700 text-gray-400 font-bold py-4 rounded-2xl border border-gray-600" title="Ya tienes una membresía activa">
                        Ya tienes una membresía activa
                    </button>
                @endif
            </div>
        @endforeach
    </div>
</div>
@endsection