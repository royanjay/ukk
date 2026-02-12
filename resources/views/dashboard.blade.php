<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold">📚 Daftar Buku Perpustakaan</h2>
    </x-slot>

    <div class="p-6 grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach ($books as $b)
            <div class="border rounded p-4 shadow">
                @if ($b->gambar)
                    <img src="{{ asset('storage/'.$b->gambar) }}"
                         class="w-full h-40 object-cover mb-2">
                @endif

                <h3 class="font-bold text-lg">{{ $b->judul }}</h3>
                <p>Penulis: {{ $b->penulis }}</p>
                <p>Stok:
                    <span class="{{ $b->stok > 0 ? 'text-green-600' : 'text-red-600' }}">
                        {{ $b->stok }}
                    </span>
                </p>

                @if ($b->stok > 0)
                <form action="{{ route('pinjam', $b->id) }}" method="POST">
                    @csrf
                    <button class="mt-2 bg-blue-600 text-white px-3 py-1 rounded">
                        Pinjam
                    </button>
                </form>
                @else
                    <p class="text-red-600 mt-2">Stok habis</p>
                @endif
            </div>
        @endforeach
    </div>
</x-app-layout>
