<?php

namespace App\Http\Controllers\Admin;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::all();
        return view('admin.books.index', compact('books'));
    }

    public function create()
    {
        return view('admin.books.create');
    }
public function store(Request $request)
{
    $request->validate([
        'judul' => 'required',
        'penulis' => 'required',
        'penerbit' => 'required',
        'tahun' => 'required|numeric',
        'stok' => 'required|numeric',
        'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:10240'
    ]);

    $data = $request->all();

    // Jika ada gambar
    if ($request->hasFile('gambar')) {
        $path = $request->file('gambar')->store('books', 'public');
        $data['gambar'] = $path;
    }

    Book::create($data);

    return redirect()->route('admin.books.index')
        ->with('success', 'Buku berhasil ditambahkan');
}


    
    public function edit(Book $book)
    {
        return view('admin.books.edit', compact('book'));
    }

    public function update(Request $request, Book $book)
{
    $request->validate([
        'judul' => 'required',
        'penulis' => 'required',
        'penerbit' => 'required',
        'tahun' => 'required|digits:4',
        'stok' => 'required|integer|min:0',
        'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:10240.',
    ]);

    $data = $request->all();

    if ($request->hasFile('gambar')) {
        if ($book->gambar) {
            Storage::disk('public')->delete($book->gambar);
        }
        $data['gambar'] = $request->file('gambar')->store('books', 'public');
    }

    $book->update($data);

    return redirect()->route('admin.books.index')
        ->with('success', 'Buku berhasil diupdate');
}


    public function destroy(Book $book)
    {
        $book->delete();
        return back()->with('success','Buku berhasil dihapus');
    }
}
