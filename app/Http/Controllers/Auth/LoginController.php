<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function show(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], ['required' => 'Nama akun dan kata sandi wajib diisi.']);

        if (! Auth::attempt($data)) {
            return back()->withErrors(['name' => 'Nama akun atau kata sandi salah.'])->onlyInput('name');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('permintaan.index'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return to_route('login');
    }
}
