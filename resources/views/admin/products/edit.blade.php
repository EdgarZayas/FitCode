@extends('layouts.app')

@section('title','Editar Producto')
@section('subtitle','Modifica los detalles del producto')

@section('content')
<div x-data="{ open: true }" class="relative">
    <div x-show="open" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/70 backdrop-blur-sm" x-cloak>
        <div @click.away="open = false; window.location='{{ route('admin.products.index') }}'" class="bg-[#2c2f36] w-full max-w-2xl rounded-2xl shadow-2xl border border-gray-700 p-8 relative">
            <button @click="open = false; window.location='{{ route('admin.products.index') }}'" class="absolute top-4 right-4 text-[#85888f] hover:text-white text-2xl">&times;</button>

            <div class="mb-6">
                <h2 class="text-2xl font-bold text-white">Editar Producto</h2>
                <p class="text-[#85888f] text-sm">Modifica los detalles del producto</p>
            </div>

            <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data" class="space-y-5">
                @csrf @method('PUT')
                <div>
                    <label class="block text-sm font-medium text-white mb-2">Nombre *</label>
                    <input name="name" maxlength="50" class="w-full bg-[#1f2228] border-none rounded-xl py-3 px-4 text-white focus:ring-2 focus:ring-[#ff0000]" value="{{ old('name',$product->name) }}" placeholder="Nombre del producto" required>
                </div>

                <div>
                    <label class="block text-sm font-medium text-white mb-2">Categoría</label>
                    <input name="category" maxlength="50" class="w-full bg-[#1f2228] border-none rounded-xl py-3 px-4 text-white focus:ring-2 focus:ring-[#ff0000]" value="{{ old('category',$product->category) }}" placeholder="Categoría del producto (ej. suplementos)">
                </div>

                <div>
                    <label class="block text-sm font-medium text-white mb-2">Descripción</label>
                    <textarea name="description" class="w-full bg-[#1f2228] border-none rounded-xl py-3 px-4 text-white focus:ring-2 focus:ring-[#ff0000]" rows="3" placeholder="Descripción detallada del producto">{{ old('description',$product->description) }}</textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-white mb-2">Precio *</label>
                        <input name="price" type="number" step="0.01" max="9999999999" maxlength="10" class="w-full bg-[#1f2228] border-none rounded-xl py-3 px-4 text-white focus:ring-2 focus:ring-[#ff0000]" value="{{ old('price',$product->price) }}" placeholder="Precio en moneda local" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-white mb-2">Cantidad *</label>
                        <input name="quantity" type="number" max="9999999999" maxlength="10" class="w-full bg-[#1f2228] border-none rounded-xl py-3 px-4 text-white focus:ring-2 focus:ring-[#ff0000]" value="{{ old('quantity',$product->quantity) }}" placeholder="Cantidad en stock" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-white mb-2">Imagen (opcional)</label>
                        <input name="image" type="file" class="w-full bg-[#1f2228] border-none rounded-xl py-3 px-4 text-white focus:ring-2 focus:ring-[#ff0000]" aria-label="Imagen del producto (opcional)">
                    </div>
                </div>

                <div class="flex gap-4 pt-4">
                    <button type="button" @click="open = false; window.location='{{ route('admin.products.index') }}'" class="flex-1 bg-[#3a3e47] text-white font-bold py-3 rounded-xl hover:bg-gray-600 transition">Cancelar</button>
                    <button type="submit" class="flex-1 bg-[#ff0000] text-white font-bold py-3 rounded-xl shadow-lg hover:bg-red-700 transition">Actualizar</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection