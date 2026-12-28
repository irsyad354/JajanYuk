<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\TempatMakan;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SambutanController extends Controller
{
    public function __invoke(Request $request): View|RedirectResponse
    {
        // Tautan lama ke hasil pencarian, misalnya /?q=soto, tetap berlaku.
        if ($request->hasAny(['q', 'kategori', 'min', 'max', 'urut', 'tempat', 'page'])) {
            return redirect()->route('home', $request->query());
        }

        $tayang = TempatMakan::terbit()
            ->with(['fotoUtama', 'jamBuka', 'menu:id,tempat_makan_id,kategori_id,nama_menu,harga', 'menu.kategori:id,nama,icon'])
            ->withMin('menu', 'harga')->withMax('menu', 'harga')->withAvg('ratings', 'rating')->withCount('ratings')
            ->get();

        $kategori = Kategori::orderBy('id')->get()->map(function (Kategori $k) use ($tayang): array {
            $menu = $tayang->flatMap->menu->where('kategori_id', $k->id);

            return [
                'nama' => $k->nama, 'slug' => $k->slug, 'gambar' => $k->gambar,
                'jumlah' => $menu->unique('tempat_makan_id')->count(), 'mulai' => $menu->min('harga'),
            ];
        })->where('jumlah', '>', 0)->values();

        $buka = $tayang->filter(fn (TempatMakan $t) => $t->isBukaSekarang() === true);

        return view('sambutan', [
            'kategori' => $kategori,
            'total' => $tayang->count(),
            'jumlahBuka' => $buka->count(),
            // Yang paling dekat kampus dulu, yang belum punya titik peta di belakang.
            'buka' => $buka->sortBy(fn (TempatMakan $t) => $t->jarakKampusKm() ?? INF)->take(6)->values(),
        ]);
    }
}
