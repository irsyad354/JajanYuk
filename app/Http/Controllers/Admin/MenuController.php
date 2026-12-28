<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Menu;
use App\Models\TempatMakan;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Semua menu dari semua tempat. Form tambah, ubah, dan hapus memakai Kelola\MenuController.
 */
class MenuController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $kategori = (string) $request->query('kategori', '');
        $stok = in_array($request->query('stok'), ['tersedia', 'habis'], true) ? $request->query('stok') : '';

        $menuList = Menu::with(['tempatMakan:id,nama,status', 'kategori:id,nama'])
            ->when($q !== '', fn ($m) => $m->where(fn ($w) => $w->where('nama_menu', 'like', "%{$q}%")
                ->orWhereHas('tempatMakan', fn ($t) => $t->where('nama', 'like', "%{$q}%"))))
            ->when($kategori !== '', fn ($m) => $m->whereHas('kategori', fn ($k) => $k->where('slug', $kategori)))
            ->when($stok !== '', fn ($m) => $m->where('is_tersedia', $stok === 'tersedia'))
            ->orderBy('nama_menu')
            ->paginate(25)
            ->withQueryString();

        return view('admin.menu.index', [
            'menuList' => $menuList,
            'kategoriList' => Kategori::orderBy('nama')->get(),
            'tempatList' => TempatMakan::orderBy('nama')->get(['id', 'nama']),
            'q' => $q,
            'kategori' => $kategori,
            'stok' => $stok,
        ]);
    }

    /** Menu selalu milik satu tempat, jadi pilih tempatnya dulu lalu lanjut ke form. */
    public function baru(Request $request): RedirectResponse
    {
        $data = $request->validate(
            ['tempat' => ['required', 'integer', 'exists:tempat_makan,id']],
            ['tempat.required' => 'Pilih tempat makannya dulu.', 'tempat.exists' => 'Tempat ini sudah tidak ada.'],
        );

        return redirect()->route('kelola.menu.create', [$data['tempat'], 'dari' => 'admin']);
    }

    public function stok(Menu $menu): RedirectResponse
    {
        $menu->update(['is_tersedia' => ! $menu->is_tersedia]);

        return back()->with('success', '"'.$menu->nama_menu.'" ditandai '.($menu->is_tersedia ? 'tersedia' : 'habis').'.');
    }
}
