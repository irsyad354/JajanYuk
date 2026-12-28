<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Menu;
use App\Models\Pengajuan;
use App\Models\Rating;
use App\Models\TempatMakan;
use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;

class DashboardController extends Controller
{
    /** Menu yang tidak diperbarui selama ini dianggap perlu dicek ulang harganya. */
    private const HARI_MENU_LAMA = 90;

    public function index(): View
    {
        $antrean = Pengajuan::with(['tempatMakan.fotoTempat', 'tempatMakan.jamBuka', 'tempatMakan.menu', 'pengaju'])
            ->where('status', 'menunggu')
            ->oldest()
            ->get()
            ->filter(fn (Pengajuan $p) => $p->tempatMakan !== null);

        $perStatus = TempatMakan::selectRaw('status, count(*) as jumlah')->groupBy('status')->pluck('jumlah', 'status');

        return view('admin.dashboard', [
            'antrean' => $antrean,
            'perStatus' => $perStatus,
            'totalTempat' => $perStatus->sum(),
            'tanpaPemilik' => TempatMakan::whereNull('user_id')->count(),
            'jumlah' => [
                ['Menu', Menu::count(), route('admin.menu.index')],
                ['Pemilik toko', User::where('role', 'pemilik_toko')->count(), route('admin.pengguna.index')],
                ['Customer', User::where('role', 'customer')->count(), route('admin.pengguna.index', ['peran' => 'customer'])],
                ['Rating', Rating::count(), route('admin.rating.index')],
            ],
            'perluDilengkapi' => $this->perluDilengkapi(),
            'kategori' => Kategori::withCount('menu')->orderByDesc('menu_count')->orderBy('nama')->get(),
            'aktivitas' => $this->aktivitas(),
        ]);
    }

    /**
     * Tempat yang datanya kurang atau menunya lama tidak diperbarui, di luar yang sedang diperiksa.
     *
     * @return Collection<int, array{tempat: TempatMakan, catatan: list<string>}>
     */
    private function perluDilengkapi(): Collection
    {
        return TempatMakan::with(['fotoTempat', 'jamBuka', 'menu'])
            ->whereIn('status', ['draft', 'terbit'])
            ->orderBy('nama')
            ->get()
            ->map(function (TempatMakan $t): array {
                $catatan = $t->kekurangan();
                if (! $t->punya_koordinat) {
                    $catatan[] = 'Titik peta';
                }
                if ($t->status === 'terbit' && $t->menu_diperbarui_pada?->lt(now()->subDays(self::HARI_MENU_LAMA))) {
                    $catatan[] = 'Harga menu belum diperbarui sejak '.$t->menu_diperbarui_pada->translatedFormat('j F Y');
                }

                return ['tempat' => $t, 'catatan' => $catatan];
            })
            ->filter(fn (array $b) => $b['catatan'] !== [])
            ->values();
    }

    /**
     * Kejadian terbaru dari pengajuan, keputusan, rating, dan akun baru.
     *
     * @return Collection<int, array{waktu: CarbonInterface, teks: string, url: string}>
     */
    private function aktivitas(int $batas = 15): Collection
    {
        $kirim = Pengajuan::with(['tempatMakan', 'pengaju'])->latest()->take($batas)->get()
            ->map(fn (Pengajuan $p) => [
                'waktu' => $p->created_at,
                'teks' => ($p->pengaju?->name ?? 'Pemilik').' mengajukan '.($p->tempatMakan?->nama ?? 'tempat yang sudah dihapus'),
                'url' => route('admin.pengajuan.show', $p),
            ]);

        $putusan = Pengajuan::with(['tempatMakan', 'pemeriksa'])->whereIn('status', ['disetujui', 'ditolak'])
            ->whereNotNull('diperiksa_pada')->latest('diperiksa_pada')->take($batas)->get()
            ->map(fn (Pengajuan $p) => [
                'waktu' => $p->diperiksa_pada,
                'teks' => ($p->tempatMakan?->nama ?? 'Tempat yang sudah dihapus').' '.$p->status.($p->pemeriksa ? ' oleh '.$p->pemeriksa->name : ''),
                'url' => route('admin.pengajuan.show', $p),
            ]);

        $rating = Rating::with(['user', 'menu.tempatMakan'])->latest('updated_at')->take($batas)->get()
            ->map(fn (Rating $r) => [
                'waktu' => $r->updated_at,
                'teks' => ($r->user?->name ?? 'Customer')." memberi nilai {$r->rating} untuk ".($r->menu?->nama_menu ?? 'menu').' di '.($r->menu?->tempatMakan?->nama ?? '-'),
                'url' => route('admin.rating.index'),
            ]);

        $akun = User::where('role', '!=', 'admin')->latest()->take($batas)->get()
            ->map(fn (User $u) => [
                'waktu' => $u->created_at,
                'teks' => 'Akun '.($u->isPemilikToko() ? 'pemilik toko' : 'customer').' baru: '.$u->name,
                'url' => route('admin.pengguna.edit', $u),
            ]);

        return collect([$kirim, $putusan, $rating, $akun])->flatten(1)
            ->filter(fn (array $a) => $a['waktu'] !== null)
            ->sortByDesc('waktu')
            ->take($batas)
            ->values();
    }
}
