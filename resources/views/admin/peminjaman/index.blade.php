<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold text-gray-800">
            📖 Daftar Peminjaman Buku
        </h2>
    </x-slot>

    <div class="py-8 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Alert -->
            @if(session('error'))
                <div class="mb-4 p-4 rounded-lg bg-red-100 text-red-700 border border-red-200">
                    {{ session('error') }}
                </div>
            @endif

            @if(session('success'))
                <div class="mb-4 p-4 rounded-lg bg-green-100 text-green-700 border border-green-200">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Card -->
            <div class="bg-white shadow-lg rounded-2xl p-6">

                <div class="overflow-x-auto">
                    <table class="min-w-full border border-gray-200 rounded-lg overflow-hidden">
                        <thead>
                            <tr class="bg-gray-100 text-gray-700 text-sm uppercase">
                                <th class="border px-4 py-3 text-left">Nama User</th>
                                <th class="border px-4 py-3 text-left">Judul Buku</th>
                                <th class="border px-4 py-3 text-center">Tanggal Pinjam</th>
                                <th class="border px-4 py-3 text-center">Tanggal Kembali</th>
                                <th class="border px-4 py-3 text-center">Status</th>
                                <th class="border px-4 py-3 text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="text-sm text-gray-700">
                        @forelse ($peminjamans as $p)
                            <tr class="hover:bg-gray-50 transition
                                {{ $p->status === 'dipinjam' ? 'bg-red-50' : '' }}
                                {{ $p->status === 'menunggu' ? 'bg-yellow-50' : '' }}">

                                <!-- Nama -->
                                <td class="border px-4 py-3">
                                    {{ $p->user->name }}
                                </td>

                                <!-- Judul -->
                                <td class="border px-4 py-3 font-medium">
                                    {{ $p->book->judul }}
                                </td>

                                <!-- Tanggal Pinjam -->
                                <td class="border px-4 py-3 text-center">
                                    {{ $p->tanggal_pinjam }}
                                </td>

                                <!-- Tanggal Kembali -->
                                <td class="border px-4 py-3 text-center">
                                    {{ $p->tanggal_kembali ?? '-' }}
                                </td>

                                <!-- STATUS -->
                                <td class="border px-4 py-3 text-center">
                                    @if($p->status === 'dipinjam')
                                        <span class="inline-flex items-center px-3 py-1 rounded-full
                                                     bg-red-600 text-white text-xs font-semibold">
                                            Dipinjam
                                        </span>

                                    @elseif($p->status === 'menunggu')
                                        <span class="inline-flex items-center px-3 py-1 rounded-full
                                                     bg-yellow-500 text-white text-xs font-semibold">
                                            Menunggu Approve
                                        </span>

                                    @elseif($p->status === 'dikembalikan')
                                        <span class="inline-flex items-center px-3 py-1 rounded-full
                                                     bg-green-600 text-white text-xs font-semibold">
                                            Dikembalikan
                                        </span>
                                    @endif
                                </td>

                                <!-- AKSI -->
<td class="border px-4 py-3 text-center space-y-2">

    {{-- APPROVE (jika menunggu) --}}
    @if(auth()->user()->role === 'admin' && $p->status === 'menunggu')
        <form action="{{ route('admin.peminjaman.approve', $p->id) }}"
              method="POST"
              onsubmit="return confirm('Setujui peminjaman ini?')">
            @csrf
            <button
                class="bg-green-600 hover:bg-green-700
                       text-white px-4 py-1.5 rounded-lg
                       transition text-sm">
                Approve
            </button>
        </form>
    @endif

    {{-- KEMBALIKAN (jika sedang dipinjam) --}}
    @if(auth()->user()->role === 'admin' && $p->status === 'dipinjam')
        <form action="{{ route('admin.peminjaman.kembalikan', $p->id) }}"
              method="POST"
              onsubmit="return confirm('Yakin ingin mengembalikan buku ini?')">
            @csrf
            <button
                class="bg-blue-600 hover:bg-blue-700
                       text-white px-4 py-1.5 rounded-lg
                       transition text-sm">
                Kembalikan
            </button>
        </form>
    @endif

    @if($p->status === 'dikembalikan')
        <span class="text-gray-400">-</span>
    @endif

</td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-6 text-gray-500">
                                    📭 Belum ada data peminjaman
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
