@extends('layout')
@section('judul', 'Detail '.$permintaan->kode)
@section('isi')
    <p>Pemohon: {{ $permintaan->user->name }}</p>
    <p>Kendaraan: {{ $permintaan->kendaraan->kode }} - {{ $permintaan->kendaraan->nama }}</p>
    <p>Catatan pemohon: {{ $permintaan->catatan }}</p>
    <p>Status: <strong>{{ $permintaan->status }}</strong></p>
    @if ($permintaan->catatan_admin !== null)
        <p>Catatan admin: {{ $permintaan->catatan_admin }}</p>
    @endif
    @can('putuskan', $permintaan)
        <form method="post" action="{{ route('permintaan.putusan', $permintaan) }}">
            @csrf
            @method('PATCH')
            <p><label>Catatan keputusan (maksimal 200 karakter)<br>
                <textarea name="catatan_admin" rows="3" cols="28" maxlength="200" required>{{ old('catatan_admin') }}</textarea>
            </label></p>
            <button name="status" value="disetujui">Setujui</button>
            <button name="status" value="ditolak">Tolak</button>
        </form>
    @endcan
    @can('delete', $permintaan)
        <form method="post" action="{{ route('permintaan.destroy', $permintaan) }}">
            @csrf
            @method('DELETE')
            <button type="submit">Batalkan permintaan</button>
        </form>
    @endcan
    <p><a href="{{ route('permintaan.index') }}">Kembali ke daftar</a></p>
@endsection
