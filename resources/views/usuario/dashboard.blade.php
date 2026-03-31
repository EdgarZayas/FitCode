@extends('layouts.usuario')

@section('content')

<h1 class="text-2xl font-bold mb-6">Bienvenido, {{ auth()->user()->name }}</h1>

<div class="max-w-5xl mx-auto px-4">
    <div class="mb-6 text-center">
        <h2 class="text-3xl font-bold">Horarios del gimnasio</h2>
        <p class="text-gray-400 mt-1">Gestiona la disponibilidad semanal y días especiales</p>
    </div>

    <div class="bg-[#2c2f36] rounded-2xl border border-gray-800/50 shadow-xl p-6">
        <div class="space-y-4">
            @foreach($horarios as $horario)
            <div class="bg-[#1f2228] rounded-xl border p-5 flex items-center gap-4 transition {{ $horario->resaltado ? 'border-yellow-500 shadow-[0_0_15px_rgba(234,179,8,0.06)]' : 'border-gray-800' }}">

                <div class="min-w-[180px]">
                    <h3 class="text-white font-bold text-lg">{{ $horario->dia }}</h3>
                    <p class="text-[11px] text-gray-400 font-medium uppercase">{{ $horario->cerrado ? 'Día Cerrado' : 'Horario de Atención' }}</p>
                </div>

                <div class="flex-1 text-center text-white font-medium">
                    <span class="text-xs text-gray-400 block uppercase mb-1">Apertura</span>
                    {{ $horario->cerrado ? '--' : date('H:i', strtotime($horario->hora_apertura)) }}
                </div>

                <div class="flex-1 text-center text-white font-medium">
                    <span class="text-xs text-gray-400 block uppercase mb-1">Cierre</span>
                    {{ $horario->cerrado ? '--' : date('H:i', strtotime($horario->hora_cierre)) }}
                </div>

                <div class="flex-none flex justify-center">
                    @if($horario->cerrado)
                        <span class="bg-red-900/30 text-red-500 border border-red-800/50 text-[10px] font-bold px-3 py-1 rounded-full flex items-center gap-1 uppercase">Cerrado</span>
                    @elseif($horario->resaltado)
                        <span class="bg-yellow-900/30 text-yellow-500 border border-yellow-700/50 text-[10px] font-bold px-3 py-1 rounded-full flex items-center gap-1 uppercase">Especial</span>
                    @else
                        <span class="bg-green-900/30 text-green-500 border border-green-800/50 text-[10px] font-bold px-3 py-1 rounded-full flex items-center gap-1 uppercase">Normal</span>
                    @endif
                </div>

            </div>
            @endforeach
        </div>
    </div>
</div>

@endsection
