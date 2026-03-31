
@extends('layouts.app')

@section('title', 'Pedidos')

@section('content')
<div class="card bg-dark border-secondary shadow-sm">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="mb-0">Pedidos</h3>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-outline-light">Volver al dashboard</a>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="table-responsive">
            <table class="table table-dark table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Cliente</th>
                        <th>Estado</th>
                        <th>Total</th>
                        <th>Creado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                        <tr>
                            <td>#{{ $order->id }}</td>
                            <td>{{ $order->user->name ?? '—' }}<br><small class="text-muted">{{ $order->user->email ?? '' }}</small></td>
                            <td><x-status-badge :status="$order->status" /></td>
                            <td>${{ number_format($order->total, 2) }}</td>
                            <td>{{ $order->created_at->format('Y-m-d H:i') }}</td>
                            <td>
                                <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-outline-light me-1">Ver</a>
                                @if($order->status === 'pending')
                                    <form method="POST" action="{{ route('admin.orders.finalize', $order) }}" style="display:inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Finalizar este pedido?')">Finalizar</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.orders.cancel', $order) }}" style="display:inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-danger ms-1" onclick="return confirm('Cancelar este pedido?')">Cancelar</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $orders->links() }}
        </div>
    </div>
</div>

@endsection
