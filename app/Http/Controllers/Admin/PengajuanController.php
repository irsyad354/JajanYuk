<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengajuan;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PengajuanController extends Controller
{
    private const STATUS = ['menunggu', 'disetujui', 'ditolak'];

    public function index(Request $request): View
    {
        $status = $request->query('status', 'menunggu');
        if (! in_array($status, self::STATUS, true)) {
            $status = 'menunggu';
        }

        $pengajuan = Pengajuan::with(['tempatMakan', 'user'])
            ->where('status', $status)
            ->oldest()
            ->paginate(10)
            ->withQueryString();

        $jumlah = Pengajuan::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        return view('admin.pengajuan.index', compact('pengajuan', 'status', 'jumlah'));
    }

    public function show(Pengajuan $pengajuan): View
    {
        $pengajuan->load(['tempatMakan.menu', 'tempatMakan.jamBuka', 'tempatMakan.fotoTempat', 'user', 'adminVerifikator']);

        $riwayat = Pengajuan::with('adminVerifikator')
            ->where('tempat_makan_id', $pengajuan->tempat_makan_id)
            ->latest()
            ->get();

        return view('admin.pengajuan.show', compact('pengajuan', 'riwayat'));
    }

    public function setujui(Pengajuan $pengajuan): RedirectResponse
    {
        return $this->putuskan($pengajuan, 'disetujui', null);
    }

    public function tolak(Request $request, Pengajuan $pengajuan): RedirectResponse
    {
        $data = $request->validate([
            'catatan_admin' => ['required', 'string', 'min:10', 'max:1000'],
        ], [
            'catatan_admin.required' => 'Alasan penolakan wajib diisi agar pemilik tahu apa yang harus diperbaiki.',
            'catatan_admin.min' => 'Alasan penolakan minimal 10 karakter.',
            'catatan_admin.max' => 'Alasan penolakan maksimal 1000 karakter.',
        ]);

        return $this->putuskan($pengajuan, 'ditolak', $data['catatan_admin']);
    }

    /**
     * Keputusan dikunci di transaksi supaya dua admin tidak memproses pengajuan yang sama.
     */
    private function putuskan(Pengajuan $pengajuan, string $keputusan, ?string $catatan): RedirectResponse
    {
        $hasil = DB::transaction(function () use ($pengajuan, $keputusan, $catatan): bool {
            $baru = Pengajuan::with('tempatMakan')->lockForUpdate()->find($pengajuan->id);

            if (! $baru || $baru->status !== 'menunggu') {
                return false;
            }

            $baru->update([
                'status' => $keputusan,
                'catatan_admin' => $catatan,
                'tanggal_verifikasi' => now(),
                'diverifikasi_oleh' => Auth::id(),
            ]);

            $baru->tempatMakan->update($keputusan === 'disetujui'
                ? ['status_publikasi' => 'terbit', 'alasan_penolakan' => null]
                : ['status_publikasi' => 'ditolak', 'alasan_penolakan' => $catatan]);

            return true;
        });

        if (! $hasil) {
            return redirect()->route('admin.pengajuan.index')
                ->with('warning', 'Pengajuan ini sudah diproses sebelumnya.');
        }

        return redirect()->route('admin.pengajuan.index')
            ->with('success', $keputusan === 'disetujui' ? 'Pengajuan disetujui dan tempat sudah terbit.' : 'Pengajuan ditolak dan alasannya dikirim ke pemilik.');
    }
}
