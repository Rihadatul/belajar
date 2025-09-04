<x-guest-layout>
    <section class="min-h-screen bg-gray-100 flex items-center justify-center py-6">
        <div class="bg-white rounded-2xl shadow-lg max-w-xl w-full p-8 md:p-12">
            <h2 class="text-2xl font-semibold text-gray-800 mb-6 text-center">Register</h2>

            <!-- Option: Register with Google -->
            <div class="mb-6 flex justify-center">
                <a href="{{ route('social.redirect', 'google') }}" class="w-full md:w-auto inline-flex items-center justify-center px-4 py-2 bg-red-50 text-gray-800 font-bold rounded-lg shadow-sm hover:bg-red-100 transition">
                    <svg class="w-5 h-5 mr-2" viewBox="0 0 533.5 544.3"><!-- Google icon SVG here --></svg>
                    <span>Daftar dengan Google</span>
                </a>
            </div>

            <div class="text-center text-sm text-gray-500 mb-6">atau daftar dengan e‑mail</div>

            <form method="POST" action="{{ route('register') }}" class="space-y-5">
                @csrf

                <!-- Name -->
                <div>
                    <x-input-label for="name" :value="__('Name')" class="mb-1" />
                    <x-text-input id="name" class="block w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-sky-500"
                        type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
                    <x-input-error :messages="$errors->get('name')" class="mt-1 text-sm text-red-600" />
                </div>

                <!-- Email -->
                <div>
                    <x-input-label for="email" :value="__('Email')" class="mb-1" />
                    <x-text-input id="email" class="block w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-sky-500"
                        type="email" name="email" :value="old('email')" required autocomplete="username" />
                    <x-input-error :messages="$errors->get('email')" class="mt-1 text-sm text-red-600" />
                </div>

                <!-- Password -->
                <div>
                    <x-input-label for="password" :value="__('Password')" class="mb-1" />
                    <x-text-input id="password" class="block w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-sky-500"
                        type="password" name="password" required autocomplete="new-password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-1 text-sm text-red-600" />
                </div>

                <!-- Confirm Password -->
                <div>
                    <x-input-label for="password_confirmation" :value="__('Confirm Password')" class="mb-1" />
                    <x-text-input id="password_confirmation" class="block w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-sky-500"
                        type="password" name="password_confirmation" required autocomplete="new-password" />
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1 text-sm text-red-600" />
                </div>

                <!-- Submit -->
                <div>
                    <x-primary-button class="w-full py-2 rounded-lg bg-sky-600 hover:bg-sky-700 transition">
                        {{ __('Register') }}
                    </x-primary-button>
                </div>
            </form>

            <p class="mt-6 text-sm text-center text-gray-600">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="text-sky-600 hover:underline">Login di sini</a>
            </p>
        </div>
    </section>
</x-guest-layout>
