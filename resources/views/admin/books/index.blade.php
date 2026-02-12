<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-gray-800">📚 Data Buku</h2>
    </x-slot>

    <div class="p-6">

        {{-- TOMBOL TAMBAH --}}
        <div class="mb-4">
            <a href="{{ route('admin.books.create') }}"
               class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg shadow">
                + Tambah Buku
            </a>
        </div>

        {{-- TABLE --}}
        <div class="overflow-x-auto bg-white shadow rounded-lg">
            <table class="w-full border-collapse">
                <thead>
                    <tr class="bg-gray-100 text-gray-700 text-center">
                        <th class="p-3 border">Judul</th>
                        <th class="p-3 border">Penulis</th>
                        <th class="p-3 border">Stok</th>
                        <th class="p-3 border">Gambar</th>
                        <th class="p-3 border">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($books as $b)
                        <tr class="text-center hover:bg-gray-50">
                            <td class="p-3 border">{{ $b->judul }}</td>
                            <td class="p-3 border">{{ $b->penulis }}</td>

                            {{-- STOK --}}
                            <td class="p-3 border">
                                <span class="px-3 py-1 rounded-full text-sm
                                    {{ $b->stok > 0 ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                    {{ $b->stok }}
                                </span>
                            </td>

                            {{-- GAMBAR --}}
                            <td class="p-3 border">
                                @if ($b->gambar)
                                    <img src="{{ asset('storage/'.$b->gambar) }}"
                                         class="mx-auto w-16 h-20 object-cover rounded shadow">
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>

                            {{-- AKSI --}}
                            <td class="p-3 border space-x-2">
                                <a href="{{ route('admin.books.edit',$b->id) }}"
                                   class="text-blue-600 hover:underline font-medium">
                                    Edit
                                </a>

                                <form action="{{ route('admin.books.destroy',$b->id) }}"
                                      method="POST"
                                      class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button
                                        onclick="return confirm('Hapus buku?')"
                                        class="text-red-600 hover:underline font-medium">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5"
                                class="p-6 text-center text-gray-500">
                                Belum ada data buku
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</x-app-layout>
