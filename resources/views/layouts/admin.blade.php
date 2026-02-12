<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel</title>
</head>
<link rel="stylesheet" href="{{ asset('css/custom.css') }}">

<body>

    <nav>
        <a href="{{ route('admin.dashboard') }}">Dashboard</a> |
        <a href="{{ route('admin.books.index') }}">Buku</a> |
        <a href="{{ route('admin.peminjaman') }}">Peminjaman</a> |
        <form action="{{ route('logout') }}" method="POST" style="display:inline;">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </nav>

    <hr>

    <div>
        @yield('content')
    </div>

</body>
</html>
