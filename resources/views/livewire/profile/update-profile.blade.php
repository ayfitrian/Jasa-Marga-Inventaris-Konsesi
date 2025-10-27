<div>
    <x-slot name="header">
        <div class="flex justify-between items-center min-h-12">
            <h2 class="font-semibold text-xl text-jm-blue dark:text-gray-200 leading-tight">
                {{ __('Profil Pengguna') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('status'))
                <div class="mb-4 font-medium text-sm text-green-600 bg-green-100 border border-green-400 p-4 rounded-lg">
                    {{ session('status') }}
                </div>
            @endif

            {{-- FORM INFORMASI PROFIL --}}
            <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                <div class="max-w-full">
                    <header>
                        <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                            Informasi Profil
                        </h2>
                        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                            Perbarui informasi profil dan alamat email akun Anda.
                        </p>
                    </header>

                    <form wire:submit="updateProfileInformation" class="mt-6 space-y-6">
                        
                        {{-- Foto Profil --}}
                        <div>
                            <x-input-label for="photo" :value="__('Foto Profil')" />
                            <div class="mt-2 flex items-center gap-x-3">
                                @if ($photo)
                                    <img src="{{ $photo->temporaryUrl() }}" class="h-24 w-24 rounded-full object-cover">
                                @elseif (auth()->user()->profile_photo_path)
                                    <img src="{{ asset('storage/' . auth()->user()->profile_photo_path) }}" class="h-24 w-24 rounded-full object-cover">
                                @else
                                    <div class="h-24 w-24 rounded-full bg-gray-200 flex items-center justify-center">
                                        <svg class="h-16 w-16 text-gray-400" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                            <path fill-rule="evenodd" d="M18.685 19.097A9.723 9.723 0 0021.75 12c0-5.385-4.365-9.75-9.75-9.75S2.25 6.615 2.25 12a9.723 9.723 0 003.065 7.097A9.716 9.716 0 0012 21.75a9.716 9.716 0 006.685-2.653zm-12.54-1.285A7.486 7.486 0 0112 15a7.486 7.486 0 015.855 2.812A8.224 8.224 0 0112 20.25a8.224 8.224 0 01-5.855-2.438zM15.75 9a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                @endif
                                <input type="file" wire:model.defer="photo" id="photo" class="text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-jm-blue hover:file:bg-blue-100">
                            </div>
                            <x-input-error class="mt-2" :messages="$errors->get('photo')" />
                        </div>

                        {{-- DIUBAH: Form Fields sekarang menggunakan Grid 2 Kolom --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 pt-6 border-t">
                            <div>
                                <x-input-label for="name" :value="__('Nama')" />
                                <x-text-input wire:model.defer="name" id="name" type="text" class="mt-1 block w-full" required autofocus />
                                <x-input-error class="mt-2" :messages="$errors->get('name')" />
                            </div>
                            <div>
                                <x-input-label for="npp" :value="__('NPP')" />
                                <x-text-input wire:model.defer="npp" id="npp" type="text" class="mt-1 block w-full" />
                                <x-input-error class="mt-2" :messages="$errors->get('npp')" />
                            </div>
                            <div>
                                <x-input-label for="kantor" :value="__('Kantor')" />
                                <select wire:model.defer="kantor" id="kantor" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                    <option value="">-- Pilih Kantor --</option>
                                    <option value="JMTO">JMTO</option>
                                    <option value="JMTM">JMTM</option>
                                    <option value="JMRB">JMRB</option>
                                    <option value="RO2">RO2</option>
                                </select>
                                <x-input-error class="mt-2" :messages="$errors->get('kantor')" />
                            </div>
                            <div>
                                <x-input-label for="email" :value="__('Email')" />
                                <x-text-input wire:model.defer="email" id="email" type="email" class="mt-1 block w-full" required />
                                <x-input-error class="mt-2" :messages="$errors->get('email')" />
                            </div>
                            <div>
                                <x-input-label for="phoneNumber" :value="__('Nomor Telepon')" />
                                <x-text-input wire:model.defer="phone_number" id="phoneNumber" type="text" class="mt-1 block w-full" />
                                <x-input-error class="mt-2" :messages="$errors->get('phoneNumber')" />
                            </div>
                            <div>
                                <x-input-label for="birthPlace" :value="__('Tempat Lahir')" />
                                <x-text-input wire:model.defer="birth_place" id="birthPlace" type="text" class="mt-1 block w-full" />
                                <x-input-error class="mt-2" :messages="$errors->get('birthPlace')" />
                            </div>
                            <div>
                                <x-input-label for="birthDate" :value="__('Tanggal Lahir')" />
                                <x-text-input wire:model.defer="birth_date" id="birthDate" type="date" class="mt-1 block w-full" />
                                <x-input-error class="mt-2" :messages="$errors->get('birthDate')" />
                            </div>
                            <div>
                                <x-input-label for="gender" :value="__('Jenis Kelamin')" />
                                <select wire:model.defer="gender" id="gender" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                    <option value="">-- Pilih Jenis Kelamin --</option>
                                    <option value="Laki-laki">Laki-laki</option>
                                    <option value="Perempuan">Perempuan</option>
                                </select>
                                <x-input-error class="mt-2" :messages="$errors->get('gender')" />
                            </div>
                            <div class="sm:col-span-2">
                                <x-input-label for="address" :value="__('Alamat')" />
                                <textarea wire:model.defer="address" id="address" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"></textarea>
                                <x-input-error class="mt-2" :messages="$errors->get('address')" />
                            </div>
                        </div>

                        <div class="flex items-center gap-4">
                            <x-primary-button>{{ __('Simpan Perubahan') }}</x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
            {{-- FORM UPDATE PASSWORD --}}
            <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                <div class="max-w-xl">
                    <header>
                        <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                            Perbarui Password
                        </h2>
                        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                            Pastikan akun Anda menggunakan password yang panjang dan acak agar tetap aman.
                        </p>
                    </header>

                    <form wire:submit="updatePassword" class="mt-6 space-y-6">
                        <div>
                            <x-input-label for="current_password" :value="__('Password Saat Ini')" />
                            <x-text-input wire:model.defer="current_password" id="current_password" type="password" class="mt-1 block w-full" autocomplete="current-password" />
                            <x-input-error :messages="$errors->get('current_password')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="password" :value="__('Password Baru')" />
                            <x-text-input wire:model.defer="password" id="password" type="password" class="mt-1 block w-full" autocomplete="new-password" />
                            <x-input-error :messages="$errors->get('password')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="password_confirmation" :value="__('Konfirmasi Password Baru')" />
                            <x-text-input wire:model.defer="password_confirmation" id="password_confirmation" type="password" class="mt-1 block w-full" autocomplete="new-password" />
                            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                        </div>

                        <div class="flex items-center gap-4">
                            <x-primary-button>{{ __('Simpan') }}</x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
