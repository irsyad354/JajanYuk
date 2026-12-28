<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

/**
 * Kelola akun pemilik toko dan customer (FR-11.5), termasuk ganti sandi manual (OQ-10).
 * Akun admin sengaja tidak bisa diubah dari sini.
 */
class PenggunaController extends Controller
{
    public function index(Request $request): View
    {
        $peran = $request->query('peran') === 'customer' ? 'customer' : 'pemilik_toko';
        $q = trim((string) $request->query('q', ''));

        $query = User::where('role', $peran)->latest();
        if ($q !== '') {
            $query->where(fn ($w) => $w->where('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%"));
        }

        $peran === 'pemilik_toko'
            ? $query->with('tempatMakan:id,user_id,nama,status')
            : $query->withCount('ratings');

        return view('admin.pengguna.index', [
            'penggunaList' => $query->paginate(20)->withQueryString(),
            'peran' => $peran,
            'q' => $q,
        ]);
    }

    public function create(Request $request): View
    {
        $peran = $request->query('peran') === 'customer' ? 'customer' : 'pemilik_toko';

        return view('admin.pengguna.form', ['user' => new User(['role' => $peran])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = User::create($this->validasi($request));

        return redirect()->route('admin.pengguna.index', $this->tab($user))
            ->with('success', "Akun {$user->name} dibuat. Sampaikan email dan kata sandinya secara langsung.");
    }

    public function edit(User $user): View
    {
        abort_if($user->isAdmin(), 403);

        return view('admin.pengguna.form', ['user' => $user->load('tempatMakan:id,user_id,nama,status')]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        abort_if($user->isAdmin(), 403);

        $data = $this->validasi($request, $user);
        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }
        $user->update($data);

        return redirect()->route('admin.pengguna.index', $this->tab($user))->with('success', "Akun {$user->name} diperbarui.");
    }

    /** Tempat milik akun yang dihapus tetap ada dan menjadi "tanpa pemilik". Rating customer ikut terhapus. */
    public function destroy(User $user): RedirectResponse
    {
        abort_if($user->isAdmin(), 403);

        $tab = $this->tab($user);
        $user->delete();

        return redirect()->route('admin.pengguna.index', $tab)->with('success', "Akun {$user->name} dihapus.");
    }

    private function validasi(Request $request, ?User $user = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user?->id)],
            'no_telp' => ['nullable', 'string', 'max:20'],
            'password' => [$user ? 'nullable' : 'required', Password::min(8)],
            // Peran hanya dipilih saat membuat akun, supaya pemilik tidak kehilangan tempatnya.
            ...($user ? [] : ['role' => ['required', Rule::in(['pemilik_toko', 'customer'])]]),
        ], [
            'email.unique' => 'Email ini sudah dipakai akun lain.',
        ], [
            'name' => 'nama', 'no_telp' => 'nomor WhatsApp', 'password' => 'kata sandi', 'role' => 'jenis akun',
        ]);
    }

    private function tab(User $user): array
    {
        return $user->isCustomer() ? ['peran' => 'customer'] : [];
    }

    public function resetPassword(Request $request, User $user): RedirectResponse
    {
        abort_if($user->isAdmin(), 403);

        $data = $request->validate(
            ['password_baru' => ['required', Password::min(8)]],
            [],
            ['password_baru' => 'kata sandi baru'],
        );

        $user->update(['password' => $data['password_baru']]);

        return back()->with('success', 'Kata sandi '.$user->name.' sudah diganti. Sampaikan kata sandi baru secara langsung.');
    }
}
