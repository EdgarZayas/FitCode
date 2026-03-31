@extends('layouts.app')

@section('title', 'Pedido #' . $order->id)

@section('content')
<div class="container-fluid">
    <div class="row g-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h2 class="mb-0">Pedido #{{ $order->id }}</h2>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-light">Volver a lista</a>
                    @if($order->status === 'pending')
                        <form method="POST" action="{{ route('admin.orders.finalize', $order) }}" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-success btn-sm" onclick="return confirm('Finalizar este pedido?')">Finalizar</button>
                        </form>
                        <form method="POST" action="{{ route('admin.orders.cancel', $order) }}" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Cancelar este pedido?')">Cancelar</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card bg-dark border-secondary h-100">
                <div class="card-body">
                    <h5 class="card-title mb-3">Productos</h5>

                    <div class="table-responsive">
                        <table class="table table-dark table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th style="min-width: 320px;">Producto</th>
                                    <th class="text-end">Precio</th>
                                    <th class="text-center">Cantidad</th>
                                    <th class="text-end">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->items as $item)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @php
                                                $imgSrc = null;
                                                $prod = $item->product ?? null;
                                                if ($prod && !empty($prod->image)) {
                                                    $raw = $prod->image;
                                                    $clean = preg_replace('#^public/#', '', str_replace('\\', '/', $raw));

                                                    if (preg_match('/^https?:\/\//', $raw)) {
                                                        $imgSrc = $raw;
                                                    } elseif (\Illuminate\Support\Facades\Storage::disk('public')->exists($clean)) {
                                                        $imgSrc = '/storage/' . ltrim($clean, '/');
                                                    } elseif (file_exists(public_path('storage/' . $clean))) {
                                                        $imgSrc = asset('storage/' . $clean);
                                                    } elseif (file_exists(public_path($raw))) {
                                                        $imgSrc = asset($raw);
                                                    }
                                                }
                                                @endphp

                                                @if($imgSrc)
                                                    <img src="{{ $imgSrc }}" alt="{{ $prod->name ?? '' }}" class="me-3 rounded" style="width:64px;height:64px;object-fit:cover">
                                                @else
                                                    <div class="me-3 rounded bg-secondary d-flex align-items-center justify-content-center" style="width:64px;height:64px;">
                                                        <i class="bi bi-card-image text-white"></i>
                                                    </div>
                                                @endif
                                                <div>
                                                    <div class="fw-bold">{{ $item->product->name ?? 'Producto eliminado' }}</div>
                                                    @if(!empty($item->product->sku))
                                                        <div class="small text-muted">{{ $item->product->sku }}</div>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-end">${{ number_format($item->price, 2) }}</td>
                                        <td class="text-center">{{ $item->quantity }}</td>
                                        <td class="text-end">${{ number_format($item->subtotal, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td></td>
                                    <td></td>
                                    <td class="text-end fw-bold">Total</td>
                                    <td class="text-end fw-bold">${{ number_format($order->total, 2) }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card bg-dark border-secondary h-100">
                <div class="card-body">
                    <h5 class="card-title">Resumen</h5>
                    <p class="mb-1"><strong>Cliente:</strong></p>
                    <p class="text-muted mb-2">{{ $order->user->name ?? '—' }}<br><small>{{ $order->user->email ?? '' }}</small></p>

                    <p class="mb-1"><strong>Estado:</strong></p>
                    <p class="mb-2"><x-status-badge :status="$order->status" /></p>

                    <p class="mb-1"><strong>Creado:</strong></p>
                    <p class="text-muted mb-2">{{ $order->created_at->format('d M Y H:i') }}</p>

                    <hr class="border-secondary">

                    <div class="d-flex justify-content-between">
                        <div class="text-muted">Subtotal</div>
                        <div>${{ number_format($order->items->sum(fn($i) => $i->subtotal), 2) }}</div>
                    </div>
                    <div class="d-flex justify-content-between">
                        <div class="text-muted">Descuento</div>
                        <div>${{ number_format($order->discount ?? 0, 2) }}</div>
                    </div>
                    <div class="d-flex justify-content-between fw-bold mt-2">
                        <div>Total</div>
                        <div>${{ number_format($order->total, 2) }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection