<x-guest-layout>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email -->
        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input
                id="email"
                class="block mt-1 w-full"
                type="email"
                name="email"
                :value="old('email')"
                required
                autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" value="Password" />

            <x-text-input
                id="password"
                class="block mt-1 w-full"
                type="password"
                name="password"
                required />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember -->
        <div class="block mt-4">
            <label class="inline-flex items-center">
                <input
                    type="checkbox"
                    name="remember"
                    class="rounded border-gray-300 text-green-600 shadow-sm">

                <span class="ml-2 text-sm text-gray-600">
                    Ingat Saya
                </span>
            </label>
        </div>

        <div class="flex justify-between items-center mt-6">

            <div>
                <a href="{{ route('register') }}"
                    class="text-green-600 hover:underline text-sm">
                    Belum punya akun? Daftar
                </a>
            </div>

            <div class="flex items-center">

                @if(Route::has('password.request'))
                    <a href="{{ route('password.request') }}"
                        class="text-sm text-gray-600 hover:underline mr-4">
                        Lupa Password?
                    </a>
                @endif

                <x-primary-button class="bg-green-600 hover:bg-green-700">
                    Masuk
                </x-primary-button>

            </div>

        </div>

    </form>

</x-guest-layout>