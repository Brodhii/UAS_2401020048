<?php

namespace App\Http\Controllers;

use App\Models\Kendaraan;
use App\Models\Permintaan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PermintaanController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $admin = $user->role === 'admin';
        $query = $admin ? Permintaan::with('user') : $user->permintaans();

        return view('permintaan.index', [
            'admin' => $admin,
            'daftar' => $query->with('kendaraan')->orderByDesc('id')->get(),
            'kendaraans' => $admin ? [] : Kendaraan::orderBy('kode')->get(),
        ]);
    }

    public function show(Permintaan $permintaan): View
    {
        return view('permintaan.show', compact('permintaan'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'kendaraan_id' => ['required', 'integer', 'exists:kendaraans,id'],
            'catatan' => ['required', 'string', 'max:200'],
        ], [
            'kendaraan_id.*' => 'Pilih kendaraan yang terdaftar.',
            'catatan.*' => 'Isi catatan pemohon, maksimal 200 karakter.',
        ]);

        $kode = Permintaan::ajukan($request->user(), $data)->kode;

        return to_route('permintaan.index')->with('pesan', "Permintaan $kode berhasil diajukan.");
    }

    public function putuskan(Request $request, Permintaan $permintaan): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:disetujui,ditolak'],
            'catatan_admin' => ['required', 'string', 'max:200'],
        ], [
            'status.*' => 'Pilih setujui atau tolak.',
            'catatan_admin.*' => 'Isi catatan keputusan, maksimal 200 karakter.',
        ]);

        $updated = Permintaan::whereKey($permintaan)->where('status', 'menunggu')->update($data);
        abort_unless($updated, 409);

        return to_route('permintaan.index')->with('pesan', "Permintaan {$permintaan->kode} {$data['status']}.");
    }

    public function destroy(Request $request, Permintaan $permintaan): RedirectResponse
    {
        $deleted = $request->user()->permintaans()->whereKey($permintaan)->where('status', 'menunggu')->delete();
        abort_unless($deleted, 409);

        return to_route('permintaan.index')->with('pesan', "Permintaan {$permintaan->kode} dibatalkan.");
    }
}
