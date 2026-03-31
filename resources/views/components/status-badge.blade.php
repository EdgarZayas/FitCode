@props(['status'])
@php
  $colors = [
    'pending' => 'bg-secondary text-white',
    'finalized' => 'bg-success text-white',
    'cancelled' => 'bg-warning text-dark',
  ];
  $labels = [
    'pending' => 'Pendiente',
    'finalized' => 'Finalizado',
    'cancelled' => 'Cancelado',
  ];
  $class = $colors[$status] ?? 'badge-secondary';
  $label = $labels[$status] ?? $status;
@endphp
<span class="badge {{ $class }} rounded-pill px-3 py-1">{{ $label }}</span>