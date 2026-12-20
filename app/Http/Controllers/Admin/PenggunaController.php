<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class PenggunaController extends Controller
{
    private const PERAN = [
        'pemilik_toko' => 'Pemilik toko',
        'customer' => 'Customer',
        'admin' => 'Admin',
    ];

    public function index(Request $request): View
    {
        $peran = $request->query('peran');
        if (! array_key_exists($peran, self::PERAN)) {
            $peran = null;
        }

        $pengguna = User::query()
            ->when($peran, fn ($q) => $q->where('role', $peran))
            ->withCount('tempatMakan')
            ->orderBy('role')
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.pengguna.index', ['pengguna' => $pengguna, 'peran' => $peran, 'namaPeran' => self::PERAN]);
    }

    public function create(): View
    {
        return view('admin.pengguna.form', ['pengguna' => new User()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'no_telp' => ['nullable', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:8'],
        ], $this->pesan());

        User::create($data + ['role' => 'pemilik_toko']);

        return redirect()->route('admin.pengguna.index')->with('success', 'Akun pemilik toko berhasil dibuat.');
    }

    public function edit(User $pengguna): View
    {
        abort_if($pengguna->isAdmin(), 403, 'Akun admin tidak dikelola dari halaman ini.');

        return view('admin.pengguna.form', compact('pengguna'));
    }

    public function update(Request $request, User $pengguna): RedirectResponse
    {
        abort_if($pengguna->isAdmin(), 403, 'Akun admin tidak dikelola dari halaman ini.');

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($pengguna->id)],
            'no_telp' => ['nullable', 'string', 'max:20'],
            'password' => ['nullable', 'string', 'min:8'],
        ], $this->pesan());

        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        $pengguna->update($data);

        return redirect()->route('admin.pengguna.index')->with('success', 'Data akun berhasil diperbarui.');
    }

    public function destroy(User $pengguna): RedirectResponse
    {
        abort_if($pengguna->isAdmin() || $pengguna->id === Auth::id(), 403, 'Akun ini tidak bisa dihapus.');

        $nama = $pengguna->name;
        $pengguna->delete();

        return redirect()->route('admin.pengguna.index')->with('success', "Akun $nama dihapus.");
    }

    private function pesan(): array
    {
        return [
            'name.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
        ];
    }
}
