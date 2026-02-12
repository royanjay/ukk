<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index() {
           return view('admin.dashboard');
    }

    public function peminjaman()
{
    $peminjamans = Peminjaman::with(['user', 'book'])
        ->orderBy('created_at', 'desc')
        ->get();

    return view('admin.peminjaman.index', compact('peminjamans'));
}

}
