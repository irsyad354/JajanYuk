<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Menu;
use App\Models\TempatMakan;
use App\Services\MenuMediaService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function __construct(private MenuMediaService $menuMediaService) {}

    /**
     * Menampilkan seluruh daftar menu dari semua tempat makan.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $selectedTempat = $request->query('tempat_makan_id');
        $selectedKategori = $request->query('kategori_id');

        $tempatMakanList = TempatMakan::orderBy('nama')->get();
        $kategoriList = Kategori::orderBy('nama')->get();

        $menuList = Menu::with(['tempatMakan', 'kategori', 'ratings'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where('nama_menu', 'like', "%{$search}%");
            })
            ->when($selectedTempat, function ($query) use ($selectedTempat): void {
                $query->where('tempat_makan_id', $selectedTempat);
            })
            ->when($selectedKategori, function ($query) use ($selectedKategori): void {
                $query->where('kategori_id', $selectedKategori);
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.menu.index', compact(
            'menuList',
            'tempatMakanList',
            'kategoriList',
            'search',
            'selectedTempat',
            'selectedKategori'
        ));
    }

    /**
     * Menampilkan formulir tambah menu baru oleh admin.
     */
    public function create(Request $request): View
    {
        $tempatMakanList = TempatMakan::orderBy('nama')->get();
        $kategoriList = Kategori::orderBy('nama')->get();
        $defaultTempatId = $request->query('tempat_makan_id');

        return view('admin.menu.create', compact('tempatMakanList', 'kategoriList', 'defaultTempatId'));
    }

    /**
     * Menyimpan menu baru ke tempat makan terpilih.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->menuMediaService->validationRules());

        $foto = $this->menuMediaService->resolveFoto(
            $request->file('foto'),
            $validated['foto_url'] ?? null
        );

        Menu::create([
            'tempat_makan_id' => $validated['tempat_makan_id'],
            'kategori_id' => $validated['kategori_id'],
            'nama_menu' => $validated['nama_menu'],
            'harga' => $validated['harga'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'foto' => $foto,
            'is_tersedia' => $request->boolean('is_tersedia', true),
        ]);

        return redirect()->route('admin.menu.index')
            ->with('success', "Menu \"{$validated['nama_menu']}\" berhasil ditambahkan.");
    }

    /**
     * Menampilkan formulir edit menu oleh admin.
     */
    public function edit(Menu $menu): View
    {
        $tempatMakanList = TempatMakan::orderBy('nama')->get();
        $kategoriList = Kategori::orderBy('nama')->get();

        return view('admin.menu.edit', compact('menu', 'tempatMakanList', 'kategoriList'));
    }

    /**
     * Memperbarui data menu yang dipilih tanpa mengubah status publikasi tempat makan.
     */
    public function update(Request $request, Menu $menu): RedirectResponse
    {
        $validated = $request->validate($this->menuMediaService->validationRules());

        $foto = $this->menuMediaService->resolveFoto(
            $request->file('foto'),
            $validated['foto_url'] ?? null,
            $menu->foto,
            $request->boolean('hapus_foto')
        );

        $menu->update([
            'tempat_makan_id' => $validated['tempat_makan_id'],
            'kategori_id' => $validated['kategori_id'],
            'nama_menu' => $validated['nama_menu'],
            'harga' => $validated['harga'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'foto' => $foto,
            'is_tersedia' => $request->boolean('is_tersedia'),
        ]);

        return redirect()->route('admin.menu.index')
            ->with('success', "Menu \"{$menu->nama_menu}\" berhasil diperbarui.");
    }

    /**
     * Menghapus menu dari database beserta file foto lokalnya.
     */
    public function destroy(Menu $menu): RedirectResponse
    {
        $nama = $menu->nama_menu;
        $this->menuMediaService->deleteLocalFoto($menu->foto);
        $menu->delete();

        return redirect()->route('admin.menu.index')
            ->with('success', "Menu \"{$nama}\" berhasil dihapus.");
    }
}
