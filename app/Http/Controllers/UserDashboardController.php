<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class UserDashboardController extends Controller
{
      public function index()
    {
        $books = Book::all();
        return view('dashboard', compact('books'));
    }
}
