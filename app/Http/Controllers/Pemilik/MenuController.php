<?php

namespace App\Http\Controllers\Pemilik;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Menu;
use App\Models\TempatMakan;
use App\Services\MenuMediaService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MenuController extends Controller
{
    public function __construct(private MenuMediaService $menuMediaService) {}

    /**
     * Menampilkan daftar menu dari seluruh tempat makan milik pemilik toko yang login.
     */
    public function index(Request $request): View
    {
        $userId = Auth::id();
        $search = trim((string) $request->query('q', ''));
        $selectedTempat = $request->query('tempat_makan_id');
        $selectedKategori = $request->query('kategori_id');

        $tempatMakanList = TempatMakan::where('user_id', $userId)
            ->orderBy('nama')
            ->get();

        $kategoriList = Kategori::orderBy('nama')->get();

        $menuList = Menu::whereHas('tempatMakan', function ($query) use ($userId): void {
            $query->where('user_id', $userId);
        })
            ->with(['tempatMakan', 'kategori', 'ratings'])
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

        return view('pemilik.menu.index', compact(
            'menuList',
            'tempatMakanList',
            'kategoriList',
            'search',
            'selectedTempat',
            'selectedKategori'
        ));
    }

    /**
     * Menampilkan formulir penambahan menu baru untuk tempat makan milik pemilik toko.
     */
    public function create(Request $request): View|RedirectResponse
    {
        $tempatMakanList = TempatMakan::where('user_id', Auth::id())
            ->orderBy('nama')
            ->get();

        if ($tempatMakanList->isEmpty()) {
            return redirect()->route('pemilik.dashboard')
                ->with('warning', 'Anda belum memiliki tempat makan terdaftar. Daftarkan tempat makan terlebih dahulu sebelum menambah menu.');
        }

        $kategoriList = Kategori::orderBy('nama')->get();
        $requestedTempatId = $request->query('tempat_makan_id');
        $defaultTempatId = $tempatMakanList->contains('id', (int) $requestedTempatId)
            ? (int) $requestedTempatId
            : $tempatMakanList->first()->id;

        return view('pemilik.menu.create', compact('tempatMakanList', 'kategoriList', 'defaultTempatId'));
    }

    /**
     * Menyimpan menu baru. Jika tempat makan sudah terbit, menu langsung tayang tanpa verifikasi admin.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->menuMediaService->validationRules());

        $tempatMakan = TempatMakan::where('id', $validated['tempat_makan_id'])
            ->where('user_id', Auth::id())
            ->first();

        if ($tempatMakan === null) {
            abort(403, 'Anda tidak memiliki izin menambahkan menu pada tempat makan ini.');
        }

        $foto = $this->menuMediaService->resolveFoto(
            $request->file('foto'),
            $validated['foto_url'] ?? null
        );

        Menu::create([
            'tempat_makan_id' => $tempatMakan->id,
            'kategori_id' => $validated['kategori_id'],
            'nama_menu' => $validated['nama_menu'],
            'harga' => $validated['harga'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'foto' => $foto,
            'is_tersedia' => $request->boolean('is_tersedia', true),
        ]);

        $message = $tempatMakan->isTerbit()
            ? "Menu \"{$validated['nama_menu']}\" berhasil ditambahkan dan langsung tampil di halaman publik."
            : "Menu \"{$validated['nama_menu']}\" berhasil ditambahkan.";

        return redirect()->route('pemilik.menu.index', ['tempat_makan_id' => $tempatMakan->id])
            ->with('success', $message);
    }

    /**
     * Menampilkan formulir ubah menu milik pemilik toko.
     */
    public function edit(Menu $menu): View
    {
        $this->authorizeMenuOwner($menu);

        $tempatMakanList = TempatMakan::where('user_id', Auth::id())
            ->orderBy('nama')
            ->get();
        $kategoriList = Kategori::orderBy('nama')->get();

        return view('pemilik.menu.edit', compact('menu', 'tempatMakanList', 'kategoriList'));
    }

    /**
     * Memperbarui menu & harga secara langsung tanpa mengubah status publikasi tempat makan.
     */
    public function update(Request $request, Menu $menu): RedirectResponse
    {
        $this->authorizeMenuOwner($menu);

        $validated = $request->validate($this->menuMediaService->validationRules());

        $targetTempat = TempatMakan::where('id', $validated['tempat_makan_id'])
            ->where('user_id', Auth::id())
            ->first();

        if ($targetTempat === null) {
            abort(403, 'Anda tidak memiliki izin memindahkan menu ke tempat makan ini.');
        }

        $foto = $this->menuMediaService->resolveFoto(
            $request->file('foto'),
            $validated['foto_url'] ?? null,
            $menu->foto,
            $request->boolean('hapus_foto')
        );

        $menu->update([
            'tempat_makan_id' => $targetTempat->id,
            'kategori_id' => $validated['kategori_id'],
            'nama_menu' => $validated['nama_menu'],
            'harga' => $validated['harga'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'foto' => $foto,
            'is_tersedia' => $request->boolean('is_tersedia'),
        ]);

        $message = $targetTempat->isTerbit()
            ? "Menu \"{$menu->nama_menu}\" berhasil diperbarui dan perubahan langsung tayang tanpa persetujuan admin."
            : "Menu \"{$menu->nama_menu}\" berhasil diperbarui.";

        return redirect()->route('pemilik.menu.index', ['tempat_makan_id' => $targetTempat->id])
            ->with('success', $message);
    }

    /**
     * Mengubah status ketersediaan menu (Tersedia / Habis) secara cepat.
     */
    public function toggleKetersediaan(Menu $menu): RedirectResponse
    {
        $this->authorizeMenuOwner($menu);

        $menu->update([
            'is_tersedia' => ! $menu->is_tersedia,
        ]);

        $statusLabel = $menu->is_tersedia ? 'Tersedia' : 'Habis';

        return back()->with('success', "Status ketersediaan \"{$menu->nama_menu}\" diubah menjadi {$statusLabel}.");
    }

    /**
     * Menghapus menu milik pemilik toko beserta file foto lokalnya.
     */
    public function destroy(Menu $menu): RedirectResponse
    {
        $this->authorizeMenuOwner($menu);

        $nama = $menu->nama_menu;
        $tempatId = $menu->tempat_makan_id;

        $this->menuMediaService->deleteLocalFoto($menu->foto);
        $menu->delete();

        return redirect()->route('pemilik.menu.index', ['tempat_makan_id' => $tempatId])
            ->with('success', "Menu \"{$nama}\" berhasil dihapus.");
    }

    /**
     * Memastikan menu dimiliki oleh pengguna pemilik toko yang sedang login.
     */
    private function authorizeMenuOwner(Menu $menu): void
    {
        $menu->loadMissing('tempatMakan');

        if ($menu->tempatMakan === null || $menu->tempatMakan->user_id !== Auth::id()) {
            abort(403, 'Akses ditolak. Menu ini bukan milik tempat makan Anda.');
        }
    }
}
