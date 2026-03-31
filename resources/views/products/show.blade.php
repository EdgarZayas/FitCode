@extends('layouts.app')

@section('title', $product->name)
@section('subtitle', $product->category ?? '')

@section('content')
<div class="card bg-dark border-secondary shadow-sm">
  <div class="card-body">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <div>
        <a href="{{ route('products.index') }}" class="btn btn-sm btn-outline-light"><i class="bi bi-arrow-left"></i> Volver a productos</a>
      </div>
      <div class="text-end">
        <span class="badge bg-secondary me-2">{{ $product->category ?? 'Sin categoría' }}</span>
        @if(isset($product->quantity) && $product->quantity > 0)
          <span class="badge bg-success">En stock: {{ $product->quantity }}</span>
        @else
          <span class="badge bg-danger">Agotado</span>
        @endif
      </div>
    </div>

    <div class="row g-4 align-items-start">
      <div class="col-lg-5 text-center">
        @php
          $imgSrc = null;
          if (!empty($product->image)) {
            $raw = $product->image;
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
          <div style="max-width:420px;margin:0 auto">
            <img src="{{ $imgSrc }}" alt="{{ $product->name }}" class="img-fluid" style="width:100%; height:420px; object-fit:contain; border-radius:.6rem; box-shadow: 0 10px 30px rgba(0,0,0,0.6);">
          </div>
        @else
          <div class="d-flex align-items-center justify-content-center" style="height:420px; background:rgba(255,255,255,0.02); border-radius:.6rem;">
            <svg width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,0.35)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
              <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
              <circle cx="8.5" cy="8.5" r="1.5"></circle>
              <path d="M21 15l-5-5L5 21"></path>
            </svg>
          </div>
        @endif
      </div>

      <div class="col-lg-7">
        <h1 class="mb-2">{{ $product->name }}</h1>
        <p class="text-muted mb-3">{{ $product->description }}</p>

        <div class="d-flex align-items-center gap-4 mb-4">
          <div class="h1 mb-0 text-white">${{ number_format($product->price,0,',','.') }}</div>
          <div class="text-muted">SKU: {{ $product->id }}</div>
        </div>

        <form method="POST" action="{{ route('cart.add', $product) }}" class="d-flex align-items-center gap-3">
          @csrf
          <div style="width:110px">
            <label class="form-label small text-muted d-block">Cantidad</label>
            <input type="number" name="quantity" min="1" max="9999999999" maxlength="10" value="1" class="form-control">
          </div>

          <div class="d-flex gap-2 mt-3">
            <button class="btn btn-danger btn-lg" formaction="{{ route('cart.buyNow', $product) }}" type="submit"><i class="bi bi-bag-check me-2"></i>Comprar</button>
            <button class="btn btn-outline-secondary btn-lg" type="submit"><i class="bi bi-cart3 me-2"></i>Agregar al carrito</button>
          </div>
        </form>

        <div class="border-top pt-3 mt-4 text-muted small">
          <div>Categoría: <strong class="text-white">{{ $product->category ?? '—' }}</strong></div>
          <div>Stock disponible: <strong class="text-white">{{ $product->quantity }}</strong></div>
        </div>
      </div>
    </div>
  </div>
</div>

@endsection