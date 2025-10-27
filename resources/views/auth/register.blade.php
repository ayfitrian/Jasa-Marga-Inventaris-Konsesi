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
                Buat Akun Baru
            </h2>
            <p class="mt-2 text-center text-gray-600">Silakan isi data di bawah ini untuk memulai.</p>

            <div class="mt-8">
                <form method="POST" action="{{ route('register') }}">
                    @csrf
                    <!-- Nama -->
                    <div>
                        <x-input-label for="name" value="Nama Lengkap"/>
                        <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>
                    <!-- Email -->
                    <div class="mt-4">
                        <x-input-label for="email" value="Email"/>
                        <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>
                    <!-- Password -->
                    <div class="mt-4">
                        <x-input-label for="password" value="Password"/>
                        <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="new-password" />
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>
                    <!-- Konfirmasi Password -->
                    <div class="mt-4">
                        <x-input-label for="password_confirmation" value="Konfirmasi Password"/>
                        <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required />
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                    </div>
                    <!-- Tombol Register -->
                    <div class="mt-6">
                        <button class="w-full text-center py-3 px-4 border border-transparent rounded-md shadow-sm text-sm font-bold text-jm-blue bg-jm-yellow hover:bg-yellow-400 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500">
                            {{ __('Register') }}
                        </button>
                    </div>
                </form>
            </div>
        </main>

        {{-- BAGIAN BAWAH: FOOTER & LINK LOGIN --}}
        <footer>
            <div class="text-center">
                <p class="text-sm text-gray-600">
                    Sudah punya akun?
                    <a class="font-semibold text-jm-blue hover:text-blue-700" href="{{ route('login') }}">
                        Login di sini
                    </a>
                </p>
                <p class="mt-4 text-xs text-gray-400">
                    &copy; {{ date('Y') }} {{ config('app.name', 'Laravel') }}. All rights reserved.
                </p>
            </div>
        </footer>
    </div>
</x-guest-layout>
