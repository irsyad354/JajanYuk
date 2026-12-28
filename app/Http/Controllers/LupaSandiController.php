<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password as Sandi;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class LupaSandiController extends Controller
{
    public function form(): View
    {
        return view('auth.lupa-sandi');
    }

    public function kirim(Request $request): RedirectResponse
    {
        $data = $request->validate(['email' => ['required', 'email']]);
        Sandi::sendResetLink($data);

        // Jawabannya sama untuk email yang tidak terdaftar, supaya daftar akun tidak bisa ditebak.
        return back()->with('success', 'Jika email itu terdaftar, tautan untuk membuat kata sandi baru sudah dikirim. Berlaku 60 menit.');
    }

    public function formBaru(Request $request, string $token): View
    {
        return view('auth.sandi-baru', ['token' => $token, 'email' => (string) $request->query('email', '')]);
    }

    public function simpan(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [], ['password' => 'kata sandi']);

        $hasil = Sandi::reset($data, function (User $user, string $sandi): void {
            $user->forceFill(['password' => $sandi, 'remember_token' => Str::random(60)])->save();
        });

        if ($hasil !== Sandi::PasswordReset) {
            return back()->withInput($request->only('email'))
                ->withErrors(['email' => 'Tautan ini sudah tidak berlaku atau emailnya tidak cocok. Minta tautan baru.']);
        }

        return redirect()->route('auth.select-role')->with('success', 'Kata sandi sudah diganti. Silakan masuk.');
    }
}
