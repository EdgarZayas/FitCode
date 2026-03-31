@extends('layouts.app')

@section('title','Carrito')
@section('subtitle','Revisa los productos antes de comprar')

@section('content')
@if(empty($cart))
  <div class="card bg-dark border-secondary shadow-sm p-4 text-center">
    <div class="mb-3">
      <i class="bi bi-cart-x fs-1 text-muted"></i>
    </div>
    <h5 class="mb-1">Tu carrito está vacío</h5>
    <p class="text-muted mb-3">Añade productos desde la tienda para poder realizar tu compra.</p>
    <a href="{{ route('products.index') }}" class="btn btn-danger">Ver productos</a>
  </div>
@else
  <div class="card bg-dark border-secondary shadow-sm">
    <div class="card-body p-4">
        @php $total = 0; @endphp
        <div class="table-responsive">
          <table class="table table-dark table-hover align-middle mb-0">
            <thead>
              <tr class="text-muted">
                <th>Producto</th>
                <th>Precio</th>
                <th>Cantidad</th>
                <th>Subtotal</th>
                <th>Acciones</th>
              </tr>
            </thead>
            <tbody>
              @foreach($cart as $item)
                @php $subtotal = $item['price'] * $item['quantity']; $total += $subtotal; @endphp
                <tr class="cart-row" data-product-id="{{ $item['id'] }}" data-price="{{ $item['price'] }}">
                  <td>
                    <div class="d-flex align-items-center gap-3">
                      @php
                        $img = $item['image'] ?? null;
                        $imgSrc = null;
                        if (!empty($img)) {
                          if (preg_match('/^https?:\/\//', $img)) {
                            $imgSrc = $img;
                          } elseif (str_starts_with($img, '/storage') || str_contains($img, 'storage/')) {
                            $imgSrc = $img;
                          } else {
                            $try = '/storage/' . ltrim($img, '/');
                            if (file_exists(public_path($try))) {
                              $imgSrc = asset($try);
                            } else {
                              $imgSrc = $img;
                            }
                          }
                        }
                      @endphp
                      @if($imgSrc)
                        <img src="{{ $imgSrc }}" alt="{{ $item['name'] ?? 'Producto' }}" style="width:64px; height:64px; object-fit:cover; border-radius:.5rem;">
                      @else
                        <div style="width:64px; height:64px; background:rgba(255,255,255,0.02); border-radius:.5rem; display:flex;align-items:center;justify-content:center">
                          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,0.35)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                            <circle cx="8.5" cy="8.5" r="1.5"></circle>
                            <path d="M21 15l-5-5L5 21"></path>
                          </svg>
                        </div>
                      @endif
                      <div>
                        <div class="fw-semibold">{{ $item['name'] ?? 'Producto' }}</div>
                        <div class="text-muted small">{{ $item['description'] ?? '' }}</div>
                      </div>
                    </div>
                  </td>
                  <td>${{ number_format($item['price'],0,',','.') }}</td>
                  <td>
                    <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" max="9999999999" maxlength="10" class="form-control quantity-input" style="width:100px">
                  </td>
                  <td class="fw-bold subtotal-item">${{ number_format($subtotal,0,',','.') }}</td>
                  <td>
                    <form method="POST" action="{{ route('cart.remove', $item['id']) }}">
                      @csrf
                      <button class="btn btn-sm btn-outline-light">Eliminar</button>
                    </form>
                  </td>
                </tr>
              @endforeach
              <tr>
                <td colspan="3" class="text-end fw-bold">Total</td>
                <td class="h5 fw-bold total-price">${{ number_format($total,0,',','.') }}</td>
                <td></td>
              </tr>
            </tbody>
          </table>
        </div>

        <div class="mt-4 text-end">
          <form method="GET" action="{{ route('checkout') }}">
            <input type="hidden" name="type" value="product">
            <input type="hidden" name="id" value="cart">
            <input type="hidden" name="quantity" value="1">
            <button class="btn btn-danger btn-lg">
              <i class="bi bi-cart-check"></i> Comprar Ahora
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>
@endif
@endsection

@push('scripts')
<script>
  document.querySelectorAll('.quantity-input').forEach(input => {
    input.addEventListener('change', function() {
      const row = this.closest('.cart-row');
      const productId = row.dataset.productId;
      const price = parseFloat(row.dataset.price);
      const quantity = parseInt(this.value) || 0;
      
      if (quantity < 1) {
        this.value = 1;
        return;
      }

      // Actualizar subtotal de este producto
      const subtotal = price * quantity;
      row.querySelector('.subtotal-item').textContent = '$' + new Intl.NumberFormat('es-CO', { minimumFractionDigits: 0 }).format(subtotal);

      // Recalcular total
      updateTotal();

      // Enviar actualización al servidor
      const form = document.createElement('form');
      form.method = 'POST';
      form.action = `{{ url('/cart/update') }}/${productId}`;
      form.innerHTML = `
        @csrf
        <input type="hidden" name="quantity" value="${quantity}">
      `;
      document.body.appendChild(form);
      form.submit();
    });
  });

  function updateTotal() {
    let total = 0;
    document.querySelectorAll('.cart-row').forEach(row => {
      const price = parseFloat(row.dataset.price);
      const quantity = parseInt(row.querySelector('.quantity-input').value) || 0;
      total += price * quantity;
    });

    const totalElement = document.querySelector('.total-price');
    totalElement.textContent = '$' + new Intl.NumberFormat('es-CO', { minimumFractionDigits: 0 }).format(total);
  }
</script>
@endpush