@if ($errors->any())
    <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif


<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold text-gray-800">
            ➕ Tambah Buku
        </h2>
    </x-slot>

    <div class="py-10 bg-gray-100 min-h-screen">
        <div class="max-w-xl mx-auto px-4">

            <div class="bg-white shadow-lg rounded-2xl p-8">
                <form method="POST"
                      action="{{ route('admin.books.store') }}"
                      enctype="multipart/form-data"
                      class="space-y-5">

                    @csrf

                    <!-- Judul -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Judul Buku
                        </label>
                        <input type="text" name="judul" placeholder="Judul buku"
                            class="w-full rounded-lg border-gray-300
                                   focus:ring-indigo-500 focus:border-indigo-500">
                    </div>

                    <!-- Penulis -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Penulis
                        </label>
                        <input type="text" name="penulis" placeholder="Nama penulis"
                            class="w-full rounded-lg border-gray-300
                                   focus:ring-indigo-500 focus:border-indigo-500">
                    </div>

                    <!-- Penerbit -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Penerbit
                        </label>
                        <input type="text" name="penerbit" placeholder="Penerbit"
                            class="w-full rounded-lg border-gray-300
                                   focus:ring-indigo-500 focus:border-indigo-500">
                    </div>

                    <!-- Tahun & Stok -->
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Tahun
                            </label>
                            <input type="number" name="tahun" placeholder="2024"
                                class="w-full rounded-lg border-gray-300
                                       focus:ring-indigo-500 focus:border-indigo-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Stok
                            </label>
                            <input type="number" name="stok" placeholder="10"
                                class="w-full rounded-lg border-gray-300
                                       focus:ring-indigo-500 focus:border-indigo-500">
                        </div>
                    </div>

                    <!-- Gambar -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Gambar Buku
                        </label>
                        <input type="file" name="gambar"
                            class="block w-full text-sm text-gray-500
                                   file:mr-4 file:py-2 file:px-4
                                   file:rounded-lg file:border-0
                                   file:bg-indigo-600 file:text-white
                                   hover:file:bg-indigo-700">
                    </div>

                    <!-- Tombol -->
                    <div class="pt-4">
                        <button
                            type="submit"
                            class="w-full bg-green-600 hover:bg-green-700
                                   text-white font-semibold
                                   py-2.5 rounded-lg
                                   transition shadow">
                            💾 Simpan Buku
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </div>
</x-app-layout>
