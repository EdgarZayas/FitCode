@extends('layouts.app')
@section('content')
<div class="container py-4">
    <h2 class="text-white">Checkout</h2>
    <div class="card my-4 bg-dark border-secondary shadow-lg">
        <div class="card-body">
            @if($type === 'product')
                <h4 class="text-white">Producto: {{ $item->name }}</h4>
                <p class="text-white">Cantidad: {{ $quantity }}</p>
                <p class="text-white">Precio unitario: ${{ number_format($item->price, 2) }}</p>
                <p class="text-white">Total: ${{ number_format($item->price * $quantity, 2) }}</p>
            @elseif($type === 'membresia')
                <h4 class="text-white">Membresía: {{ $item->nombre }}</h4>
                <p class="text-white">Duración: {{ $item->duracion_dias }} días</p>
                <p class="text-white">Precio: ${{ number_format($item->precio, 2) }}</p>
            @elseif($type === 'cart' && isset($cart) && isset($total))
                <h4 class="text-white">Resumen del Carrito</h4>
                <div class="table-responsive">
                    <table class="table table-dark table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Producto</th>
                                <th>Precio</th>
                                <th>Cantidad</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($cart as $item)
                                <tr>
                                    <td>{{ $item['name'] }}</td>
                                    <td>${{ number_format($item['price'], 2) }}</td>
                                    <td>{{ $item['quantity'] }}</td>
                                    <td>${{ number_format($item['price'] * $item['quantity'], 2) }}</td>
                                </tr>
                            @endforeach
                            <tr>
                                <td colspan="3" class="text-end fw-bold">Total</td>
                                <td class="h5 fw-bold">${{ number_format($total, 2) }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            @endif
            <form method="POST" action="{{ route('checkout.process') }}" class="max-w-md mx-auto bg-dark p-4 rounded shadow-lg border border-secondary mt-4">
                @csrf
                <input type="hidden" name="type" value="{{ $type }}">
                <input type="hidden" name="id" value="{{ $type === 'cart' ? 'cart' : (isset($item) ? $item->id : '') }}">
                <input type="hidden" name="quantity" value="{{ $type === 'product' ? $quantity : 1 }}">
                <div class="mb-3">
                    <label for="card_name" class="form-label text-white">Nombre en la tarjeta</label>
                    <input type="text" class="form-control bg-dark text-white border-secondary" id="card_name" name="card_name" required maxlength="50" pattern="^[A-Za-zÁÉÍÓÚáéíóúÑñ ]{3,50}$" placeholder="Nombre completo">
                </div>
                <div class="mb-3">
                    <label for="card_number" class="form-label text-white">Número de tarjeta</label>
                    <input type="text" class="form-control bg-dark text-white border-secondary" id="card_number" name="card_number" required pattern="^\d{16}$" maxlength="16" minlength="16" placeholder="1234567812345678">
                </div>
                <div class="row mb-3">
                    <div class="col">
                        <label for="exp_date" class="form-label text-white">Expiración</label>
                        <input type="text" class="form-control bg-dark text-white border-secondary" id="exp_date" name="exp_date" required pattern="^(0[1-9]|1[0-2])\/(\d{2})$" maxlength="5" placeholder="MM/AA">
                    </div>
                    <div class="col">
                        <label for="cvc" class="form-label text-white">CVC</label>
                        <input type="text" class="form-control bg-dark text-white border-secondary" id="cvc" name="cvc" required pattern="^\d{3,4}$" maxlength="4" minlength="3" placeholder="123">
                    </div>
                </div>
                <button type="submit" class="btn btn-danger w-100 fw-bold py-2">Pagar</button>
            </form>
        </div>
    </div>
</div>
@endsection
