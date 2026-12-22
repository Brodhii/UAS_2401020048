@extends('layout')
@section('judul', 'Halaman Login')
@section('isi')
    <form action="{{ route('login.proses') }}" method="post">
        @csrf
        <p><label>Nama akun<br><input name="name" value="{{ old('name') }}" autocomplete="username" required></label></p>
        <p><label>Kata sandi<br><input type="password" name="password" autocomplete="current-password" required></label></p>
        <button type="submit">Masuk</button>
    </form>
@endsection
