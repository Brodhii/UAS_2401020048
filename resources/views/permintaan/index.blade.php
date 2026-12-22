@extends('layout')
@section('judul', $admin ? 'Dasbor admin sarana' : 'Permintaan saya')
@section('isi')
    <table border="1" cellspacing="0">
        <thead>
            <tr>
                <th scope="col">Kode</th>
                @if ($admin)
                    <th scope="col">Pemohon</th>
                @endif
                <th scope="col">Kenda<wbr>raan</th>
                <th scope="col">Status</th>
                <th scope="col">Catatan</th>
                <th scope="col">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($daftar as $item)
                <tr>
                    <th scope="row">{{ $item->kode }}</th>
                    @if ($admin)
                        <td>{{ $item->user->name }}</td>
                    @endif
                    <td>{{ $item->kendaraan->kode }} - {{ $item->kendaraan->nama }}</td>
                    <td><strong>{{ $item->status }}</strong></td>
                    <td>
                        Pemohon: {{ $item->catatan }}
                        @if ($item->catatan_admin !== null)
                            <br>Admin: {{ $item->catatan_admin }}
                        @endif
                    </td>
                    <td><a href="{{ route('permintaan.show', $item) }}" aria-label="Detail {{ $item->kode }}">Detail</a></td>
                </tr>
            @empty
                <tr><td colspan="{{ $admin ? 6 : 5 }}">Belum ada permintaan.</td></tr>
            @endforelse
        </tbody>
    </table>
    @unless ($admin)
        <h2>Ajukan peminjaman</h2>
        <form method="post" action="{{ route('permintaan.store') }}">
            @csrf
            <label for="kendaraan">Kendaraan</label><br>
            <select id="kendaraan" name="kendaraan_id" required>
                <option value="">Pilih kendaraan</option>
                @foreach ($kendaraans as $kendaraan)
                    <option value="{{ $kendaraan->id }}" @selected(old('kendaraan_id') == $kendaraan->id)>{{ $kendaraan->kode }} - {{ $kendaraan->nama }}</option>
                @endforeach
            </select>
            <p><label>Catatan pemohon (maksimal 200 karakter)<br>
                <textarea name="catatan" rows="3" cols="28" maxlength="200" required>{{ old('catatan') }}</textarea>
            </label></p>
            <button type="submit">Ajukan permintaan</button>
        </form>
    @endunless
@endsection
