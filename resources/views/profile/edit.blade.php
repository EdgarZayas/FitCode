<x-app-layout>
    <div class="p-8">
        <div class="max-w-7xl mx-auto">
            
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-white tracking-tight">Mi Perfil</h1>
                <p class="text-[#85888f] mt-1">Gestiona tu información personal y cuenta</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                <div class="bg-[#2c2f36] p-8 rounded-2xl border border-gray-800 shadow-xl flex flex-col items-center justify-center text-center">
                    <div class="mb-4 relative group">
                        <div class="w-32 h-32 rounded-full bg-[#1a1c20] border-4 border-gray-700 flex items-center justify-center text-4xl font-bold text-white shadow-inner">
                            {{ substr(Auth::user()->name, 0, 2) }}
                        </div>
                    </div>
                    <h3 class="text-xl font-bold text-white">{{ Auth::user()->name }}</h3>
                    <p class="text-sm text-gray-500 mb-6">{{ Auth::user()->email }}</p>
                    
                    <button class="bg-[#1a1c20] hover:bg-gray-700 text-white px-4 py-2 rounded-lg border border-gray-600 text-sm transition flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 0 1 5.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 0 0-1.134-.175 2.31 2.31 0 0 1-1.64-1.055l-.822-1.316a2.192 2.192 0 0 0-1.736-1.039 48.774 48.774 0 0 0-5.232 0 2.192 2.192 0 0 0-1.736 1.039l-.821 1.316Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 1 1-9 0 4.5 4.5 0 0 1 9 0ZM18.75 10.5h.008v.008h-.008V10.5Z" /></svg>
                        Cambiar Foto
                    </button>
                </div>

                <div class="bg-[#2c2f36] p-8 rounded-2xl border border-gray-800 shadow-xl">
                    <h3 class="text-xl font-bold text-white mb-1">Información Personal</h3>
                    <p class="text-sm text-gray-500 mb-6">Actualiza tus datos de contacto</p>

                    <form method="post" action="{{ route('profile.update') }}" class="space-y-4">
                        @csrf
                        @method('patch')

                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-1">Nombre Completo</label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" maxlength="50" 
                                class="w-full bg-[#1a1c20] border border-gray-700 rounded-lg px-4 py-2.5 text-white focus:ring-2 focus:ring-red-500 focus:border-red-500 outline-none transition">
                            <x-input-error class="mt-2" :messages="$errors->get('name')" />
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-1">Correo Electrónico</label>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}" maxlength="50" 
                                class="w-full bg-[#1a1c20] border border-gray-700 rounded-lg px-4 py-2.5 text-white focus:ring-2 focus:ring-red-500 focus:border-red-500 outline-none transition">
                            <x-input-error class="mt-2" :messages="$errors->get('email')" />
                        </div>

                        <div class="pt-2">
                            <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-3 rounded-lg transition shadow-lg shadow-red-900/20">
                                Guardar Cambios
                            </button>
                        </div>
                        
                        @if (session('status') === 'profile-updated')
                            <p class="text-sm text-green-500 mt-2 text-center">Datos guardados correctamente.</p>
                        @endif
                    </form>
                </div>

                <div class="bg-[#2c2f36] p-8 rounded-2xl border border-gray-800 shadow-xl flex flex-col justify-between">
                    <div>
                        <div class="flex items-center gap-2 mb-2">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="#ffffff" class="w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Z" /></svg>
                            <h3 class="text-xl font-bold text-white">Mi Membresía</h3>
                        </div>
                        
                        @if(isset($membresiaActiva) && $membresiaActiva)
                            <div class="mt-6 space-y-4">
                                <div class="flex justify-between items-center border-b border-gray-700 pb-3">
                                    <span class="text-gray-400">Plan Actual</span>
                                    <span class="text-white font-bold text-lg">{{ $membresiaActiva->membresia->nombre ?? 'Personalizado' }}</span>
                                </div>
                                <div class="flex justify-between items-center border-b border-gray-700 pb-3">
                                    <span class="text-gray-400">Estado</span>
                                    <span class="bg-green-500/10 text-green-500 px-3 py-1 rounded-full text-xs font-bold uppercase border border-green-500/20">Activo</span>
                                </div>
                                <div class="flex justify-between items-center border-b border-gray-700 pb-3">
                                    <span class="text-gray-400">Vencimiento</span>
                                    <span class="text-white">{{ \Carbon\Carbon::parse($membresiaActiva->fecha_fin)->format('d/m/Y') }}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-400">Días Restantes</span>
<span class="text-white font-mono bg-gray-700 px-2 py-1 rounded">
    {{ (int) \Carbon\Carbon::now()->diffInDays(\Carbon\Carbon::parse($membresiaActiva->fecha_fin), false) }} días
</span>
                                </div>
                            </div>
                        @else
                            <div class="mt-6 text-center py-8">
                                <div class="bg-red-500/10 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="#ef4444" class="w-8 h-8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" /></svg>
                                </div>
                                <p class="text-white font-bold mb-1">Sin Membresía Activa</p>
                                <p class="text-sm text-gray-500 mb-4">Adquiere un plan para acceder al gimnasio.</p>
                                <a href="{{ route('usuario.membresias.index') }}" class="inline-block bg-white text-black font-bold py-2 px-4 rounded-lg hover:bg-gray-200 transition">
                                    Ver Planes
                                </a>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="bg-[#2c2f36] p-8 rounded-2xl border border-gray-800 shadow-xl flex flex-col justify-center text-center">
                    <h3 class="text-xl font-bold text-white mb-1">Código de Acceso</h3>
                    <p class="text-sm text-gray-500 mb-6">Presenta este código en la entrada</p>

                    @if(isset($membresiaActiva) && $membresiaActiva)
                        <div class="bg-white p-4 rounded-xl w-fit mx-auto mb-4 shadow-[0_0_20px_rgba(255,255,255,0.1)]">
                            <div id="qr"></div>
                        </div>
                        <p class="text-xs text-gray-500">
                            Actualizando en <span id="contador" class="text-red-500 font-bold font-mono text-lg">30</span> seg
                        </p>
                    @else
                        <div class="border-2 border-dashed border-gray-700 rounded-xl p-10 flex flex-col items-center justify-center h-48 opacity-50">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-10 h-10 text-gray-500 mb-2"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 3.75 9.375v-4.5ZM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 0 1-1.125-1.125v-4.5ZM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 13.5 9.375v-4.5Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 6.75h.75v.75h-.75v-.75ZM6.75 16.5h.75v.75h-.75v-.75ZM16.5 6.75h.75v.75h-.75v-.75ZM13.5 13.5h.75v.75h-.75v-.75ZM13.5 19.5h.75v.75h-.75v-.75ZM19.5 13.5h.75v.75h-.75v-.75ZM19.5 19.5h.75v.75h-.75v-.75ZM16.5 16.5h.75v.75h-.75v-.75Z" /></svg>
                            <span class="text-gray-400 font-medium">QR no disponible</span>
                        </div>
                    @endif
                </div>

            </div>

            <div class="mt-6 bg-[#2c2f36] p-8 rounded-2xl border border-gray-800 shadow-xl">
                <h3 class="text-xl font-bold text-white mb-1">Seguridad</h3>
                <p class="text-sm text-gray-500 mb-6">Actualiza tu contraseña de acceso</p>

                <div class="max-w-xl">
                     @include('profile.partials.update-password-form') 
                     </div>
            </div>

            <div class="mt-6 border border-red-900/30 bg-red-900/10 p-8 rounded-2xl">
                <h3 class="text-xl font-bold text-red-500 mb-1">Zona de Peligro</h3>
                <p class="text-sm text-red-400/70 mb-4">Una vez que elimines tu cuenta, no hay vuelta atrás.</p>
                 @include('profile.partials.delete-user-form')
            </div>

        </div>
    </div>

    @if(isset($membresiaActiva) && $membresiaActiva)
        <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
        <script>
            // Limpiar QR anterior si existe
            document.getElementById("qr").innerHTML = "";
            
            const qr = new QRCode(document.getElementById("qr"), {
                text: "{{ route('acceso.validar', [
                    'user' => auth()->id(),
                    'bloque' => $bloque ?? 0,
                    'hash' => hash_hmac('sha256', auth()->id() . ($bloque ?? 0), config('app.key'))
                ]) }}",
                width: 150,
                height: 150,
                colorDark : "#000000",
                colorLight : "#ffffff",
                correctLevel : QRCode.CorrectLevel.H
            });

            let segundos = {{ $segundosRestantes ?? 30 }};
            const contador = document.getElementById('contador');

            const intervalo = setInterval(() => {
                segundos--;
                if(contador) contador.textContent = segundos;

                if (segundos <= 0) {
                    clearInterval(intervalo);
                    location.reload();
                }
            }, 1000);
        </script>
    @endif
</x-app-layout>