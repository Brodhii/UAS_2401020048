<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul') | Paket B</title>
</head>
<body>
<header>
    <strong>Paket B: Peminjaman Kendaraan Operasional</strong>
    @auth
        <form method="post" action="{{ route('logout') }}">
            @csrf
            Akun: {{ auth()->user()->name }}
            <button type="submit">Keluar</button>
        </form>
    @endauth
</header>
<main>
    <h1>@yield('judul')</h1>
    @if (session('pesan'))
        <p role="status">{{ session('pesan') }}</p>
    @endif
    @if ($errors->any())
        <ul role="alert">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif
    @yield('isi')
</main>
</body>
</html>
