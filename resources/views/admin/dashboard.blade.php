<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            📚 Dashboard Admin Perpustakaan
        </h2>
    </x-slot>

    <div class="py-8 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Card Container -->
            <div class="bg-white shadow-lg rounded-2xl p-8">

                <h3 class="text-2xl font-bold text-gray-700 mb-6">
                    Menu Admin
                </h3>

                <!-- Grid Menu -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

                    <!-- Kelola Buku -->
                    <a href="{{ route('admin.books.index') }}"
                       class="group block p-6 rounded-xl border border-gray-200
                              hover:bg-indigo-600 hover:border-indigo-600
                              transition duration-300">

                        <div class="flex items-center justify-between">
                            <div>
                                <h4 class="text-lg font-semibold text-gray-700
                                           group-hover:text-white">
                                    Kelola Buku
                                </h4>
                                <p class="text-sm text-gray-500
                                          group-hover:text-indigo-100">
                                    Tambah, edit, dan hapus data buku
                                </p>
                            </div>

                            <span class="text-indigo-600 text-3xl
                                         group-hover:text-white">
                                📘
                            </span>
                        </div>
                    </a>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>
