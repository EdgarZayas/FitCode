<x-guest-layout>
    <div class="w-full sm:max-w-md px-8 py-10 bg-[#2c2f36] shadow-2xl overflow-hidden sm:rounded-2xl border border-gray-800/50">
        
        <div class="flex flex-col items-center mb-8">
            <div class="w-16 h-16 bg-[#ff0000] rounded-full flex items-center justify-center mb-4 shadow-lg shadow-red-900/20">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-8 h-8 text-white">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 00.75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 00-3.413-.387m4.5 8.006c-.194.165-.42.295-.675.38A23.978 23.978 0 0112 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 01-.673-.38m0 0A2.18 2.18 0 013 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 013.413-.387m7.5 0V5.25A2.25 2.25 0 0013.5 3h-3a2.25 2.25 0 00-2.25 2.25v.894m7.5 0a48.667 48.667 0 00-7.5 0M12 12.75h.008v.008H12v-.008z" />
                </svg>
            </div>

            <h2 class="text-2xl font-bold text-white tracking-wide">FitCode</h2>
            <p class="text-[#85888f] text-sm mt-1">Gestiona tu entrenamiento y membresía</p>
        </div>

        <div class="flex bg-[#1f2228] p-1 rounded-xl mb-6 relative">
            <a href="{{ route('login') }}" class="w-1/2 text-center py-2 rounded-lg hover:bg-gray-800 transition">
                <span class="text-sm font-medium text-[#85888f]">Iniciar Sesión</span>
            </a>
            <div class="w-1/2 text-center py-2 rounded-lg bg-[#2c2f36] shadow-sm border border-gray-700/50">
                <span class="text-sm font-medium text-white">Registrarse</span>
            </div>
        </div>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="mb-4">
                <label for="name" class="block text-sm font-medium text-white mb-2">Nombre Completo</label>
                <input id="name" class="block w-full rounded-lg border-none bg-[#1f2228] py-2.5 px-4 text-[#85888f] placeholder-gray-600 focus:ring-2 focus:ring-[#ff0000] focus:bg-[#1a1d21] transition" 
                       type="text" name="name" :value="old('name')" required autofocus autocomplete="name" maxlength="50"
                       placeholder="Ej. Rafiz Zayas Perez" />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <div class="mb-4">
                <label for="email" class="block text-sm font-medium text-white mb-2">Correo Electrónico</label>
                <input id="email" class="block w-full rounded-lg border-none bg-[#1f2228] py-2.5 px-4 text-[#85888f] placeholder-gray-600 focus:ring-2 focus:ring-[#ff0000] focus:bg-[#1a1d21] transition" 
                       type="email" name="email" :value="old('email')" required autocomplete="username" maxlength="50"
                       placeholder="KevinAndCasto@ejemplo.com" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <div class="mb-4">
                <label for="password" class="block text-sm font-medium text-white mb-2">Contraseña</label>
                <input id="password" class="block w-full rounded-lg border-none bg-[#1f2228] py-2.5 px-4 text-[#85888f] placeholder-gray-600 focus:ring-2 focus:ring-[#ff0000] focus:bg-[#1a1d21] transition" 
                       type="password" name="password" required autocomplete="new-password" maxlength="50"
                       placeholder="••••••••" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div class="mb-6">
                <label for="password_confirmation" class="block text-sm font-medium text-white mb-2">Confirmar Contraseña</label>
                <input id="password_confirmation" class="block w-full rounded-lg border-none bg-[#1f2228] py-2.5 px-4 text-[#85888f] placeholder-gray-600 focus:ring-2 focus:ring-[#ff0000] focus:bg-[#1a1d21] transition" 
                       type="password" name="password_confirmation" required autocomplete="new-password" maxlength="50"
                       placeholder="••••••••" />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>

            <button type="submit" class="w-full bg-[#ff0000] hover:bg-red-700 text-white font-bold py-3 px-4 rounded-lg transition duration-200 shadow-lg shadow-red-900/30">
                Registrarse
            </button>
        </form>

        <div class="mt-8 text-center border-t border-gray-800 pt-6">
            <p class="text-[#85888f] text-xs opacity-70">
                Al registrarte, aceptas nuestros términos y condiciones.
            </p>
        </div>
    </div>
</x-guest-layout>