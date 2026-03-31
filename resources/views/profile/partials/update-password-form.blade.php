<section>
    <header>
        <h2 class="text-lg font-bold text-white">
            {{ __('Actualizar Contraseña') }}
        </h2>

        <p class="mt-1 text-sm text-[#85888f]">
            {{ __('Asegúrate de que tu cuenta utilice una contraseña larga y aleatoria para mantener la seguridad.') }}
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-4">
        @csrf
        @method('put')

        <div>
            <label for="update_password_current_password" class="block text-sm font-medium text-gray-400 mb-1">
                {{ __('Contraseña Actual') }}
            </label>
            <input id="update_password_current_password" name="current_password" type="password" maxlength="50"
                class="w-full bg-[#1a1c20] border border-gray-700 rounded-lg px-4 py-2.5 text-white focus:ring-2 focus:ring-red-500 focus:border-red-500 outline-none transition" 
                autocomplete="current-password" />
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2 text-red-500 text-xs" />
        </div>

        <div>
            <label for="update_password_password" class="block text-sm font-medium text-gray-400 mb-1">
                {{ __('Nueva Contraseña') }}
            </label>
            <input id="update_password_password" name="password" type="password" maxlength="50"
                class="w-full bg-[#1a1c20] border border-gray-700 rounded-lg px-4 py-2.5 text-white focus:ring-2 focus:ring-red-500 focus:border-red-500 outline-none transition" 
                autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2 text-red-500 text-xs" />
        </div>

        <div>
            <label for="update_password_password_confirmation" class="block text-sm font-medium text-gray-400 mb-1">
                {{ __('Confirmar Contraseña') }}
            </label>
            <input id="update_password_password_confirmation" name="password_confirmation" type="password" maxlength="50"
                class="w-full bg-[#1a1c20] border border-gray-700 rounded-lg px-4 py-2.5 text-white focus:ring-2 focus:ring-red-500 focus:border-red-500 outline-none transition" 
                autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2 text-red-500 text-xs" />
        </div>

        <div class="flex items-center gap-4 pt-2">
            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2.5 px-6 rounded-lg transition shadow-lg shadow-red-900/20">
                {{ __('Actualizar Contraseña') }}
            </button>

            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-green-500 font-medium"
                >{{ __('Contraseña guardada.') }}</p>
            @endif
        </div>
    </form>
</section>