<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class KategoriController extends Controller
{
    /**
     * Menampilkan daftar kategori makanan beserta jumlah menu terkait.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $kategoriList = Kategori::withCount('menu')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($subQuery) use ($search): void {
                    $subQuery->where('nama', 'like', "%{$search}%")
                        ->orWhere('deskripsi', 'like', "%{$search}%");
                });
            })
            ->orderBy('nama')
            ->paginate(12)
            ->withQueryString();

        return view('admin.kategori.index', compact('kategoriList', 'search'));
    }

    /**
     * Menampilkan formulir tambah kategori makanan baru.
     */
    public function create(): View
    {
        $iconOptions = $this->iconOptions();

        return view('admin.kategori.create', compact('iconOptions'));
    }

    /**
     * Menyimpan kategori makanan baru ke database.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100', 'unique:kategori,nama'],
            'slug' => ['nullable', 'string', 'max:120', 'alpha_dash', 'unique:kategori,slug'],
            'deskripsi' => ['nullable', 'string', 'max:500'],
            'icon' => ['nullable', 'string', 'max:100'],
        ]);

        $slug = ! empty($validated['slug'])
            ? Str::slug($validated['slug'])
            : $this->generateUniqueSlug($validated['nama']);

        Kategori::create([
            'nama' => $validated['nama'],
            'slug' => $slug,
            'deskripsi' => $validated['deskripsi'] ?? null,
            'icon' => $validated['icon'] ?: 'utensils',
        ]);

        return redirect()->route('admin.kategori.index')
            ->with('success', "Kategori \"{$validated['nama']}\" berhasil ditambahkan.");
    }

    /**
     * Menampilkan formulir ubah kategori makanan.
     */
    public function edit(Kategori $kategori): View
    {
        $iconOptions = $this->iconOptions();

        return view('admin.kategori.edit', compact('kategori', 'iconOptions'));
    }

    /**
     * Memperbarui data kategori makanan yang dipilih.
     */
    public function update(Request $request, Kategori $kategori): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100', Rule::unique('kategori', 'nama')->ignore($kategori->id)],
            'slug' => ['nullable', 'string', 'max:120', 'alpha_dash', Rule::unique('kategori', 'slug')->ignore($kategori->id)],
            'deskripsi' => ['nullable', 'string', 'max:500'],
            'icon' => ['nullable', 'string', 'max:100'],
        ]);

        $slug = ! empty($validated['slug'])
            ? Str::slug($validated['slug'])
            : $this->generateUniqueSlug($validated['nama'], $kategori->id);

        $kategori->update([
            'nama' => $validated['nama'],
            'slug' => $slug,
            'deskripsi' => $validated['deskripsi'] ?? null,
            'icon' => $validated['icon'] ?: 'utensils',
        ]);

        return redirect()->route('admin.kategori.index')
            ->with('success', "Kategori \"{$kategori->nama}\" berhasil diperbarui.");
    }

    /**
     * Menghapus kategori makanan apabila tidak memiliki menu terkait.
     */
    public function destroy(Kategori $kategori): RedirectResponse
    {
        $menuCount = $kategori->menu()->count();

        if ($menuCount > 0) {
            return redirect()->route('admin.kategori.index')
                ->with('warning', "Kategori \"{$kategori->nama}\" tidak dapat dihapus karena masih digunakan oleh {$menuCount} menu.");
        }

        $nama = $kategori->nama;
        $kategori->delete();

        return redirect()->route('admin.kategori.index')
            ->with('success', "Kategori \"{$nama}\" berhasil dihapus.");
    }

    /**
     * Membuat slug unik dari nama kategori.
     */
    private function generateUniqueSlug(string $nama, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($nama);
        if ($baseSlug === '') {
            $baseSlug = 'kategori';
        }

        $slug = $baseSlug;
        $counter = 2;

        while (
            Kategori::where('slug', $slug)
                ->when($ignoreId !== null, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    /**
     * Daftar pilihan ikon preset Font Awesome untuk kategori.
     *
     * @return array<string, string>
     */
    private function iconOptions(): array
    {
        return [
            'utensils' => 'Makanan / Umum (utensils)',
            'drumstick-bite' => 'Ayam & Bebek (drumstick-bite)',
            'bowl-food' => 'Mie & Kuah (bowl-food)',
            'cookie' => 'Camilan & Snack (cookie)',
            'mug-hot' => 'Minuman & Kopi (mug-hot)',
            'burger' => 'Fast Food & Burger (burger)',
            'fish' => 'Seafood & Ikan (fish)',
            'ice-cream' => 'Dessert & Es (ice-cream)',
        ];
    }
}
