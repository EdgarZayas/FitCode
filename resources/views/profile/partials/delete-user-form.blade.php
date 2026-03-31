<section class="space-y-6">
    <header>
        <h2 class="text-lg font-bold text-white">
            {{ __('Eliminar Cuenta') }}
        </h2>

        <p class="mt-1 text-sm text-red-400/80">
            {{ __('Una vez que se elimine tu cuenta, todos sus recursos y datos se borrarán permanentemente. Por favor, descarga cualquier dato que desees conservar antes de proceder.') }}
        </p>
    </header>

    <button 
        class="bg-red-600/10 hover:bg-red-600 text-red-500 hover:text-white border border-red-600/50 font-bold py-2 px-4 rounded-lg transition"
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
    >
        {{ __('Eliminar Cuenta') }}
    </button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-8 bg-[#1a1c20] border border-gray-800 rounded-2xl">
            @csrf
            @method('delete')

            <h2 class="text-xl font-bold text-white">
                {{ __('¿Estás seguro de que deseas eliminar tu cuenta?') }}
            </h2>

            <p class="mt-3 text-sm text-[#85888f] leading-relaxed">
                {{ __('Esta acción no se puede deshacer. Por favor, introduce tu contraseña para confirmar que deseas eliminar permanentemente tu cuenta y todos los datos asociados.') }}
            </p>

            <div class="mt-6">
                <label for="password" class="sr-only">{{ __('Contraseña') }}</label>

                <input
                    id="password"
                    name="password"
                    type="password"
                    maxlength="50"
                    class="w-full md:w-3/4 bg-[#2c2f36] border border-gray-700 rounded-lg px-4 py-3 text-white focus:ring-2 focus:ring-red-500 focus:border-red-500 outline-none transition"
                    placeholder="{{ __('Introduce tu contraseña para confirmar') }}"
                />

                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2 text-red-500 text-xs" />
            </div>

            <div class="mt-8 flex flex-col sm:flex-row justify-end gap-3">
                <button 
                    type="button"
                    class="bg-[#2c2f36] hover:bg-gray-700 text-white font-bold py-2.5 px-6 rounded-lg border border-gray-600 transition"
                    x-on:click="$dispatch('close')"
                >
                    {{ __('Cancelar') }}
                </button>

                <button 
                    type="submit"
                    class="bg-red-600 hover:bg-red-700 text-white font-bold py-2.5 px-6 rounded-lg transition shadow-lg shadow-red-900/40"
                >
                    {{ __('Eliminar Permanentemente') }}
                </button>
            </div>
        </form>
    </x-modal>
</section>