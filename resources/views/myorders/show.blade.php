@extends('layouts.app')

@section('title','Pedido #'.$order->id)
@section('subtitle','Detalle de pedido')

@section('content')
<div class="card-shadow p-4">
  <h5>Pedido #{{ $order->id }} • <small class="text-muted">{{ $order->created_at->format('d/m/Y') }}</small></h5>
  <div class="mt-3">
    @foreach($order->items as $it)
      <div class="d-flex justify-content-between py-2">
        <div>{{ $it->product->name ?? 'Producto eliminado' }} x{{ $it->quantity }}</div>
        <div>${{ number_format($it->subtotal,0,',','.') }}</div>
      </div>
    @endforeach
    <hr>
    <div class="d-flex justify-content-between fw-bold">
      <div>Total</div>
      <div>${{ number_format($order->total,0,',','.') }}</div>
    </div>
    @if($order->status === 'pending')
      <div class="mt-3">
        <form method="POST" action="{{ route('myorders.cancel', $order) }}">
          @csrf
          <button type="submit" class="btn btn-danger" onclick="return confirm('Cancelar este pedido?')">Cancelar pedido</button>
        </form>
      </div>
    @endif
  </div>
</div>
@endsection