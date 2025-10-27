<x-guest-layout>
    <div class="flex flex-col justify-between h-full">
        {{-- BAGIAN ATAS: LOGO --}}
        <header>
            <a href="/">
                <img src="{{ asset('images/logo-jm.png') }}" class="h-10" alt="Logo Jasa Marga">
            </a>
        </header>

        {{-- BAGIAN TENGAH: FORM --}}
        <main class="my-auto">
            <h2 class="text-3xl text-center font-bold text-gray-800">
                Selamat Datang Kembali
            </h2>
            <p class="mt-2 text-center text-gray-600">Masuk untuk melanjutkan ke dashboard Anda.</p>

            <div class="mt-8">
                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <!-- Email -->
                    <div>
                        <x-input-label for="email" value="Email" />
                        <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>
                    <!-- Password -->
                    <div class="mt-4">
                        <x-input-label for="password" value="Password" />
                        <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required />
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>
                    <!-- Tombol Login -->
                    <div class="mt-6">
                        <button class="w-full text-center py-3 px-4 border border-transparent rounded-md shadow-sm text-sm font-bold text-jm-blue bg-jm-yellow hover:bg-yellow-400 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500">
                            {{ __('Log In') }}
                        </button>
                    </div>
                </form>
            </div>
        </main>

        {{-- BAGIAN BAWAH: FOOTER & LINK REGISTER --}}
        <footer>
            <div class="text-center">
                <p class="text-sm text-gray-600">
                    Belum punya akun?
                    <a class="font-semibold text-jm-blue hover:text-blue-700" href="{{ route('register') }}">
                        Daftar di sini
                    </a>
                </p>
                <p class="mt-4 text-xs text-gray-400">
                    &copy; {{ date('Y') }} {{ config('app.name', 'Laravel') }}. All rights reserved.
                </p>
            </div>
        </footer>
    </div>
</x-guest-layout>
