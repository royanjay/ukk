<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold text-gray-800">
            ✏️ Edit Buku
        </h2>
    </x-slot>

    <div class="py-10 bg-gray-100 min-h-screen">
        <div class="max-w-xl mx-auto px-4">

            <!-- Card -->
            <div class="bg-white shadow-lg rounded-2xl p-8">

                <form method="POST"
                      action="{{ route('admin.books.update', $book->id) }}"
                      enctype="multipart/form-data"
                      class="space-y-5">

                    @csrf
                    @method('PUT')

                    <!-- Judul -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Judul Buku
                        </label>
                        <input type="text" name="judul"
                               value="{{ $book->judul }}"
                               class="w-full rounded-lg border-gray-300
                                      focus:ring-indigo-500 focus:border-indigo-500">
                    </div>

                    <!-- Penulis -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Penulis
                        </label>
                        <input type="text" name="penulis"
                               value="{{ $book->penulis }}"
                               class="w-full rounded-lg border-gray-300
                                      focus:ring-indigo-500 focus:border-indigo-500">
                    </div>

                    <!-- Penerbit -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Penerbit
                        </label>
                        <input type="text" name="penerbit"
                               value="{{ $book->penerbit }}"
                               class="w-full rounded-lg border-gray-300
                                      focus:ring-indigo-500 focus:border-indigo-500">
                    </div>

                    <!-- Tahun & Stok -->
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Tahun
                            </label>
                            <input type="number" name="tahun"
                                   value="{{ $book->tahun }}"
                                   class="w-full rounded-lg border-gray-300
                                          focus:ring-indigo-500 focus:border-indigo-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Stok
                            </label>
                            <input type="number" name="stok"
                                   value="{{ $book->stok }}"
                                   class="w-full rounded-lg border-gray-300
                                          focus:ring-indigo-500 focus:border-indigo-500">
                        </div>
                    </div>

                    <!-- Preview Gambar -->
                    @if ($book->gambar)
                        <div>
                            <p class="text-sm text-gray-600 mb-2">
                                Gambar Saat Ini
                            </p>
                            <img src="{{ asset('storage/'.$book->gambar) }}"
                                 alt="Gambar Buku"
                                 class="w-32 h-40 object-cover rounded-lg shadow">
                        </div>
                    @endif

                    <!-- Upload Gambar Baru -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Ganti Gambar (Opsional)
                        </label>
                        <input type="file" name="gambar"
                               class="block w-full text-sm text-gray-500
                                      file:mr-4 file:py-2 file:px-4
                                      file:rounded-lg file:border-0
                                      file:bg-indigo-600 file:text-white
                                      hover:file:bg-indigo-700">
                    </div>

                    <!-- Tombol -->
                    <div class="pt-4 flex gap-3">
                        <button
                            type="submit"
                            class="flex-1 bg-blue-600 hover:bg-blue-700
                                   text-white font-semibold
                                   py-2.5 rounded-lg
                                   transition shadow">
                            💾 Update Buku
                        </button>

                        <a href="{{ route('admin.books.index') }}"
                           class="flex-1 text-center bg-gray-200 hover:bg-gray-300
                                  text-gray-700 font-semibold
                                  py-2.5 rounded-lg transition">
                            Batal
                        </a>
                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>
