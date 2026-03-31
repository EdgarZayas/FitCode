@extends('layouts.usuario')

@section('content')
<div class="max-w-2xl mx-auto bg-gray-900 rounded-lg shadow-lg p-8 mt-10">
	<h2 class="text-2xl font-bold text-white mb-6">Pago de Membresía</h2>
	<div class="mb-6 bg-gray-800 rounded p-4">
		<h3 class="text-lg font-semibold text-gray-200 mb-2">Resumen de la Membresía</h3>
		{{-- Aquí puedes mostrar detalles de la membresía seleccionada --}}
		<ul class="text-gray-300">
			<li><span class="font-semibold">Nombre:</span> {{ $membresia->nombre ?? 'Membresía' }}</li>
			<li><span class="font-semibold">Precio:</span> ${{ $membresia->precio ?? '0.00' }}</li>
			<li><span class="font-semibold">Duración:</span> {{ $membresia->duracion_dias ?? '-' }} días</li>
		</ul>
	</div>
	<form action="{{ route('usuario.membresias.pagar', $membresia->id ?? 0) }}" method="POST" class="space-y-4">
		@csrf
		<div>
			<label class="block text-gray-200 mb-1" for="card_name">Nombre en la tarjeta</label>
			<input type="text" id="card_name" name="card_name" class="w-full rounded border-gray-700 bg-gray-800 text-white p-2" required>
		</div>
		<div>
			<label class="block text-gray-200 mb-1" for="card_number">Número de tarjeta</label>
			<input type="text" id="card_number" name="card_number" maxlength="19" class="w-full rounded border-gray-700 bg-gray-800 text-white p-2" required>
		</div>
		<div class="flex gap-4">
			<div class="flex-1">
				<label class="block text-gray-200 mb-1" for="exp_date">Fecha de expiración</label>
				<input type="text" id="exp_date" name="exp_date" placeholder="MM/AA" maxlength="5" class="w-full rounded border-gray-700 bg-gray-800 text-white p-2" required>
			</div>
			<div class="flex-1">
				<label class="block text-gray-200 mb-1" for="cvc">CVC</label>
				<input type="text" id="cvc" name="cvc" maxlength="4" class="w-full rounded border-gray-700 bg-gray-800 text-white p-2" required>
			</div>
		</div>
		<button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded mt-4 transition">Pagar</button>
	</form>
</div>
@endsection