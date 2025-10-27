<div>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-jm-blue dark:text-gray-200 flex justify-between items-center min-h-12">
            Panduan Penggunaan Aplikasi
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            {{-- <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 md:p-8">
                <h3 class="font-semibold text-xl text-gray-800 dark:text-gray-100">Selamat Datang di Pusat Bantuan</h3>
                <p class="mt-2 text-gray-600 dark:text-gray-400">
                    Halaman ini berisi panduan dan penjelasan untuk setiap fitur utama dalam aplikasi Inventaris Konsesi. Gunakan panduan ini untuk membantu Anda dalam menggunakan aplikasi secara efektif dan efisien.
                </p>
            </div> --}}

            <section class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 flex items-start space-x-2">
                    <div class="flex-shrink-0 w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6 text-jm-blue" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 8.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 018.25 20.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6A2.25 2.25 0 0115.75 3.75h2.25A2.25 2.25 0 0120.25 6v2.25a2.25 2.25 0 01-2.25 2.25h-2.25A2.25 2.25 0 0113.5 8.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25h-2.25a2.25 2.25 0 01-2.25-2.25v-2.25z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Dashboard</h3>
                        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                            Halaman ini menampilkan ringkasan seluruh aktivitas di aplikasi. Anda dapat melihat data inventaris yang rusak, laporan survey terbaru, jadwal monitoring bulan ini, serta grafik kondisi aset.
                            Di sini juga tersedia fitur pencarian global untuk mencari data di seluruh modul aplikasi dengan cepat.
                        </p>
                    </div>
                </div>
            </section>

            <section class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 flex items-start space-x-4">
                    <div class="flex-shrink-0 w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6 text-jm-blue" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                             <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.75V12A2.25 2.25 0 014.5 9.75h15A2.25 2.25 0 0121.75 12v.75m-8.69-6.44l-2.12-2.12a1.5 1.5 0 00-1.061-.44H4.5A2.25 2.25 0 002.25 6v12a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9a2.25 2.25 0 00-2.25-2.25h-5.379a1.5 1.5 0 01-1.06-.44z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Manajemen Inventaris</h3>
                        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                            Modul ini digunakan untuk mengelola semua aset. Admin dapat menambahkan, mengedit, dan menghapus data barang. Gunakan fitur pencarian atau filter untuk menemukan barang tertentu, serta tombol "Download .csv" untuk mengekspor data.
                        </p>
                    </div>
                </div>
            </section>

            <section class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 flex items-start space-x-4">
                     <div class="flex-shrink-0 w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6 text-jm-blue" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                           <path stroke-linecap="round" stroke-linejoin="round" d="M9 17.25v1.007a3 3 0 01-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0115 18.257V17.25m6-12V15a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 15V5.25A2.25 2.25 0 015.25 3h4.5M15 2.25h3.75a2.25 2.25 0 012.25 2.25v6.75a2.25 2.25 0 01-2.25 2.25h-3.75a2.25 2.25 0 01-2.25-2.25V4.5a2.25 2.25 0 012.25-2.25z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Laporan Survey</h3>
                        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                           Gunakan modul ini untuk melaporkan kondisi aset di lapangan. Klik "Tambah Survey Baru", isi formulir yang tersedia, dan lampirkan foto jika diperlukan. Laporan akan dikirimkan ke admin untuk ditindaklanjuti.
                        </p>
                    </div>
                </div>
            </section>

            <section class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 flex items-start space-x-4">
                    <div class="flex-shrink-0 w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6 text-jm-blue" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                           <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0h18" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Jadwal Pemeliharaan</h3>
                        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                           Halaman ini menampilkan daftar jadwal pemeliharaan rutin. Hanya admin yang dapat menambahkan atau mengedit jadwal, serta menetapkan staf sebagai penanggung jawab.
                        </p>
                    </div>
                </div>
            </section>

            <section class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 flex items-start space-x-4">
                    <div class="flex-shrink-0 w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6 text-jm-blue" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-4.663M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zM12 6.375a2.625 2.625 0 00-5.25 0v.003l.001.001h5.248a2.625 2.625 0 00.001-.004z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Manajemen Pengguna (Admin)</h3>
                        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                           Menu ini khusus untuk Admin dan berfungsi untuk mengelola akun pengguna. Admin dapat menambah, mengedit, dan menghapus akun, serta mengubah peran pengguna (Admin atau Staf).
                        </p>
                    </div>
                </div>
            </section>

            <section class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 flex items-start space-x-4">
                    <div class="flex-shrink-0 w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6 text-jm-blue" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                             <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 12h16.5m-16.5 3.75h16.5M3.75 19.5h16.5M5.625 4.5h12.75a1.875 1.875 0 010 3.75H5.625a1.875 1.875 0 010-3.75z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Log Aktivitas (Admin)</h3>
                        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                           Halaman ini adalah jejak audit yang mencatat semua aktivitas penting di aplikasi, seperti siapa yang membuat atau mengubah data, serta kapan aksi tersebut dilakukan. Fitur ini membantu menjaga akuntabilitas dan keamanan data.
                        </p>
                    </div>
                </div>
            </section>

        </div>
    </div>
</div>