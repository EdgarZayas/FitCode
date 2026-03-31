@extends('layouts.app')

@section('title','Productos')
@section('subtitle','Gestiona el inventario de productos')

@section('content')
<div class="card bg-dark border-secondary shadow-sm">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="mb-0">Productos</h3>
            <a href="{{ route('admin.products.create') }}" class="btn btn-sm btn-danger"><i class="bi bi-plus-lg"></i> Nuevo</a>
        </div>

        <div class="mb-3 text-muted">Inventario • Total: {{ $products->total() }} productos</div>

        <div class="table-responsive">
            <table class="table table-dark table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Categoría</th>
                        <th>Precio</th>
                        <th>Stock</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $p)
                    <tr>
                        <td>#{{ $p->id }}</td>
                        <td>
                            <div class="fw-semibold">{{ $p->name }}</div>
                        </td>
                        <td>{{ $p->category ?? '—' }}</td>
                        <td>${{ number_format($p->price,0,',','.') }}</td>
                        <td>{{ $p->quantity }}</td>
                        <td>
                            <a href="{{ route('admin.products.show', $p) }}" class="btn btn-sm btn-outline-light me-1">Ver</a>
                            <a href="{{ route('admin.products.edit', $p) }}" class="btn btn-sm btn-outline-light me-1">Editar</a>
                            <form action="{{ route('admin.products.destroy', $p) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger" onclick="return confirm('Eliminar este producto?')">Eliminar</button>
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