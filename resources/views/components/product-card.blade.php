@props(['product'])

<div class="product-card card-shadow">
  <div class="product-card-body">
    <div class="mb-3 text-center">
        @php
        use Illuminate\Support\Facades\Storage;
        $imgSrc = null;
        if ($product->image) {
          $raw = $product->image;
          $clean = preg_replace('#^public/#', '', str_replace('\\', '/', $raw));

          if (preg_match('/^https?:\/\//', $raw)) {
            $imgSrc = $raw;
          } elseif (Storage::disk('public')->exists($clean)) {
            // Use relative storage path so it works regardless of host/port
            $imgSrc = '/storage/' . ltrim($clean, '/');
          } elseif (file_exists(public_path('storage/' . $clean))) {
            $imgSrc = asset('storage/' . $clean);
          } elseif (file_exists(public_path($raw))) {
            $imgSrc = asset($raw);
          }
        }
        @endphp

      @if($imgSrc)
        <img src="{{ $imgSrc }}" alt="{{ $product->name }}" class="img-fluid" style="max-height:220px; object-fit:contain; width:100%;">
      @else
        <div class="bg-light d-flex align-items-center justify-content-center" style="height:220px">Sin imagen</div>
      @endif
    </div>
    <div class="row align-items-center mt-2">
      <div class="col-12">
        <h5 class="mb-1 product-name">{{ $product->name }}</h5>
      </div>

      <div class="col-md-7">
        <div class="small text-muted">Categoría</div>
        <div class="fw-semibold">{{ $product->category ?? '—' }}</div>
      </div>

      <div class="col-md-5 text-end">
        <div class="small text-muted">Stock: <span class="fw-semibold">{{ $product->quantity }}</span></div>
        <div class="small text-muted">Precio</div>
        <div class="price h4">${{ number_format($product->price, 0, ',', '.') }}</div>
      </div>
    </div>

    <form method="GET" action="{{ route('checkout') }}" class="mt-3">
      <div class="d-flex gap-2 align-items-center">
        <input type="number" name="quantity" min="1" max="9999999999" maxlength="10" value="1" class="form-control quantity-input">
        <a href="{{ route('products.show', $product) }}" class="btn btn-outline-secondary w-100"><i class="bi bi-cart3"></i> Carrito</a>
        <button class="btn btn-danger w-100" type="submit" name="type" value="product" formaction="{{ route('checkout', ['type'=>'product','id'=>$product->id]) }}" onclick="this.form.action='{{ route('checkout') }}?type=product&id={{ $product->id }}&quantity='+this.form.quantity.value;">Comprar</button>
      </div>
      <input type="hidden" name="id" value="{{ $product->id }}">
      <input type="hidden" name="type" value="product">
    </form>
  </div>
</div>