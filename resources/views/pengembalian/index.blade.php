<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold">Pengembalian Buku</h2>
    </x-slot>

    <div class="p-6">
        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-2 mb-4 rounded">
                {{ session('success') }}
            </div>
        @endif

        @if(isset($peminjamans) && $peminjamans->count())
            <table class="w-full border">
                <tr class="bg-gray-200">
                    <th class="border p-2">Judul Buku</th>
                    <th class="border p-2">Tanggal Pinjam</th>
                    <th class="border p-2">Aksi</th>
                </tr>

                @foreach($peminjamans as $p)
                <tr>
                    <td class="border p-2">
                        {{ $p->book->judul ?? 'Buku tidak ditemukan' }}
                    </td>
                    <td class="border p-2">
                        {{ $p->tanggal_pinjam }}
                    </td>
                    <td class="border p-2">
                        <form action="{{ route('pengembalian.kembali', $p->id) }}" method="POST">
    @csrf
    <button class="bg-red-600 text-white px-3 py-1 rounded">
        Kembalikan
    </button>
</form>

                    </td>
                </tr>
                @endforeach
            </table>
        @else
            <p class="text-gray-500">Tidak ada buku yang sedang dipinjam.</p>
        @endif
    </div>
</x-app-layout>
