@extends('layouts.app')

@section('title','Productos')
@section('subtitle','Encuentra los mejores productos para tu entrenamiento')

@section('content')
<div class="card bg-dark border-secondary shadow-sm">
  <div class="card-body">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h3 class="mb-0">Productos</h3>
      <div class="text-muted">Encuentra los mejores productos para tu entrenamiento</div>
    </div>

    <div class="table-responsive">
      <table class="table table-dark table-hover align-middle mb-0">
        <thead>
          <tr>
            <th>Producto</th>
            <th>Categoría</th>
            <th>Precio</th>
            <th>Stock</th>
            <th>Acciones</th>
          </tr>
        </thead>
                <tbody>
          @foreach($products as $product)
          <tr>
            <td>
              <div class="d-flex align-items-center gap-3">
                @if($product->image)
                  @php
                    $raw = $product->image;
                    $imgSrc = str_starts_with($raw,'http') ? $raw : asset('storage/'.$raw);
                  @endphp
                  <img src="{{ $imgSrc }}" alt="{{ $product->name }}" style="width:72px;height:72px;object-fit:cover;border-radius:.6rem">
                @endif
                <div>
                  <div class="fw-semibold">{{ $product->name }}</div>
                </div>
              </div>
            </td>
            <td>{{ $product->category ?? '—' }}</td>
            <td>${{ number_format($product->price,0,',','.') }}</td>
            <td>{{ $product->quantity }}</td>
            <td>
              <a href="{{ route('products.show', $product) }}" class="btn btn-sm btn-outline-light me-1">Ver</a>
              <form method="POST" action="{{ route('cart.add', $product) }}" class="d-inline">
                @csrf
                <button class="btn btn-sm btn-danger">Agregar</button>
              </form>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    <div class="mt-3">
      {{ $products->links() }}
    </div>
  </div>
</div>
@endsection