<?php

namespace App\Http\Controllers\Pemilik;

use App\Http\Controllers\Controller;
use App\Models\Pengajuan;
use App\Models\TempatMakan;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PengajuanController extends Controller
{
    /**
     * Daftar tempat milik pemilik beserta status dan riwayat pengajuannya.
     */
    public function index(): View
    {
        $tempatList = TempatMakan::where('user_id', Auth::id())
            ->withCount(['menu', 'jamBuka'])
            ->with(['pengajuan' => fn ($q) => $q->latest()])
            ->latest()
            ->get();

        return view('pemilik.pengajuan.index', compact('tempatList'));
    }

    /**
     * Mengajukan tempat makan ke admin. Boleh dari Draft, atau dari Ditolak untuk pengajuan ulang.
     */
    public function store(Request $request, TempatMakan $tempatMakan): RedirectResponse
    {
        abort_unless($tempatMakan->user_id === Auth::id(), 403, 'Anda bukan pemilik tempat makan ini.');

        $request->validate([
            'catatan_pemilik' => ['nullable', 'string', 'max:1000'],
        ], [
            'catatan_pemilik.max' => 'Catatan maksimal 1000 karakter.',
        ]);

        if (! in_array($tempatMakan->status_publikasi, ['draft', 'ditolak'], true)) {
            return back()->with('warning', 'Tempat ini sedang menunggu verifikasi atau sudah terbit, jadi tidak perlu diajukan lagi.');
        }

        $kurang = [];
        if (blank($tempatMakan->alamat)) {
            $kurang[] = 'alamat';
        }
        if ($tempatMakan->menu()->doesntExist()) {
            $kurang[] = 'minimal satu menu';
        }
        if ($tempatMakan->jamBuka()->doesntExist()) {
            $kurang[] = 'jam operasional';
        }

        if ($kurang !== []) {
            return back()->with('warning', 'Data belum lengkap. Lengkapi dulu: ' . implode(', ', $kurang) . '.');
        }

        DB::transaction(function () use ($request, $tempatMakan): void {
            Pengajuan::create([
                'tempat_makan_id' => $tempatMakan->id,
                'user_id' => Auth::id(),
                'status' => 'menunggu',
                'catatan_pemilik' => $request->input('catatan_pemilik'),
            ]);

            $tempatMakan->update([
                'status_publikasi' => 'menunggu_verifikasi',
                'alasan_penolakan' => null,
            ]);
        });

        return back()->with('success', "Tempat \"{$tempatMakan->nama}\" sudah diajukan. Admin akan memeriksanya.");
    }
}
