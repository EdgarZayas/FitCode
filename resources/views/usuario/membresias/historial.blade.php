@extends('layouts.usuario')

@section('content')

<h1 class="text-2xl font-bold mb-6">
    Mis Membresías
</h1>

@if($historial->isEmpty())
    <p class="text-gray-600">
        Aún no tienes membresías registradas.
    </p>
@else
    @foreach($historial as $item)
        @php
            $status = $item->estado;
            $label = ucfirst($status);
            $badgeClass = 'bg-gray-200 text-gray-700';

            if ($status === 'activa') {
                $badgeClass = 'bg-green-500/10 text-green-700 border border-green-500/30';
            } elseif ($status === 'vencida') {
                $badgeClass = 'bg-red-500/10 text-red-700 border border-red-500/30';
            } elseif ($status === 'inactiva') {
                $badgeClass = 'bg-yellow-500/10 text-yellow-700 border border-yellow-500/30';
            }
        @endphp

        <div class="bg-[#2c2f36] border border-gray-800 rounded-2xl p-6 mb-4">
            <div class="flex items-center justify-between mb-3">
                <div>
                    <h3 class="text-lg font-bold text-white">{{ $item->membresia->nombre }}</h3>
                    <p class="text-sm text-gray-400">Precio: ${{ number_format($item->membresia->precio, 0) }} • {{ $item->membresia->duracion_dias }} días</p>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $badgeClass }}">{{ $label }}</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-sm text-gray-300">
                <div>
                    <span class="block text-gray-500">Inicio</span>
                    <span>{{ \Carbon\Carbon::parse($item->fecha_inicio)->format('d/m/Y') }}</span>
                </div>
                <div>
                    <span class="block text-gray-500">Fin</span>
                    <span>{{ \Carbon\Carbon::parse($item->fecha_fin)->format('d/m/Y') }}</span>
                </div>
                <div>
                    <span class="block text-gray-500">Días restantes</span>
                    <span>
                        @if($status === 'activa')
                            {{ \Carbon\Carbon::now()->diffInDays(\Carbon\Carbon::parse($item->fecha_fin), false) }} días
                        @else
                            0 días
                        @endif
                    </span>
                </div>
            </div>
        </div>
    @endforeach
@endif

@endsection
