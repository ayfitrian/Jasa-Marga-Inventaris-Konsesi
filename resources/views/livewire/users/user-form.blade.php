<div>
    <x-slot name="header">
        <div class="flex justify-between items-center min-h-12">
            <h2 class="font-semibold text-xl text-jm-blue dark:text-blue-300 leading-tight">
                {{ $userId ? 'Edit Pengguna' : 'Tambah Pengguna Baru' }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form wire:submit="save" class="space-y-6">
                    <div>
                        <x-input-label for="name" value="Nama" />
                        {{-- DIUBAH: wire:model menjadi "name" --}}
                        <x-text-input wire:model.defer="name" id="name" class="block mt-1 w-full" type="text" required />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="email" value="Email" />
                        {{-- DIUBAH: wire:model menjadi "email" --}}
                        <x-text-input wire:model.defer="email" id="email" class="block mt-1 w-full" type="email" required />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="role" value="Role" />
                        {{-- DIUBAH: wire:model menjadi "role" --}}
                        <select wire:model.defer="role" id="role" class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                            <option value="staf">Staf</option>
                            <option value="admin">Admin</option>
                        </select>
                        <x-input-error :messages="$errors->get('role')" class="mt-2" />
                    </div>

                    <div class="border-t border-gray-200 dark:border-gray-700 pt-6">
                        <p class="text-sm text-gray-600 dark:text-gray-400">
                            Kosongkan password jika tidak ingin mengubahnya.
                        </p>
                        <div class="mt-4">
                            <x-input-label for="password" value="Password Baru" />
                            <x-text-input wire:model.defer="password" id="password" class="block mt-1 w-full" type="password" />
                            <x-input-error :messages="$errors->get('password')" class="mt-2" />
                        </div>
                         <div class="mt-4">
                            <x-input-label for="password_confirmation" value="Konfirmasi Password Baru" />
                            <x-text-input wire:model.defer="password_confirmation" id="password_confirmation" class="block mt-1 w-full" type="password" />
                        </div>
                    </div>

                    <div class="flex items-center justify-end">
                        <a href="{{ route('users.list') }}" wire:navigate class="text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md mr-4">
                            Batal
                        </a>
                        <x-primary-button type="submit">
                            {{ __('Simpan') }}
                        </x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>