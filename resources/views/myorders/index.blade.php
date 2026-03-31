@extends('layouts.app')

@section('title','Mis Productos')
@section('subtitle','Revisa el estado de tus compras')

@section('content')
<div class="card bg-dark border-secondary shadow-sm">
  <div class="card-body">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h5 class="mb-0">Compras Realizadas</h5>
      <div class="text-muted">Total: {{ $orders->total() }} compras</div>
    </div>

    <div class="table-responsive">
      <table class="table table-dark table-hover align-middle mb-0">
        <thead>
          <tr>
            <th>Productos</th>
            <th>Total</th>
            <th>Fecha</th>
            <th>Estado</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          @foreach($orders as $order)
          <tr>
            <td>
              @foreach($order->items as $it)
                {{ $it->product->name ?? 'Producto eliminado' }} x{{ $it->quantity }}<br>
              @endforeach
            </td>
            <td>${{ number_format($order->total,0,',','.') }}</td>
            <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
            <td><x-status-badge :status="$order->status" /></td>
            <td>
              @if($order->status === 'pending')
                <form method="POST" action="{{ route('myorders.cancel', $order) }}" style="display:inline">
                  @csrf
                  <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Cancelar este pedido?')">Cancelar</button>
                </form>
              @endif
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection