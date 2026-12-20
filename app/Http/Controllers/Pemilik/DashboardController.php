<?php

namespace App\Http\Controllers\Pemilik;

use App\Http\Controllers\Controller;
use App\Models\TempatMakan;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Tampilan dashboard pemilik toko (daftar tempat makan & ringkasan status).
     */
    public function index(Request $request): View
    {
        $user = Auth::user();
        $allowedStatuses = [
            TempatMakan::STATUS_DRAFT,
            TempatMakan::STATUS_MENUNGGU_VERIFIKASI,
            TempatMakan::STATUS_TERBIT,
            TempatMakan::STATUS_DITOLAK,
        ];

        $statusFilter = $request->query('status');
        if (! in_array($statusFilter, $allowedStatuses, true)) {
            $statusFilter = null;
        }

        $allTempat = TempatMakan::where('user_id', $user->id)
            ->with(['fotoUtama', 'fotoTempat', 'menu', 'jamBuka', 'pengajuan'])
            ->latest()
            ->get();

        $statusCounts = [
            'semua' => $allTempat->count(),
            TempatMakan::STATUS_DRAFT => $allTempat->where('status_publikasi', TempatMakan::STATUS_DRAFT)->count(),
            TempatMakan::STATUS_MENUNGGU_VERIFIKASI => $allTempat->where('status_publikasi', TempatMakan::STATUS_MENUNGGU_VERIFIKASI)->count(),
            TempatMakan::STATUS_TERBIT => $allTempat->where('status_publikasi', TempatMakan::STATUS_TERBIT)->count(),
            TempatMakan::STATUS_DITOLAK => $allTempat->where('status_publikasi', TempatMakan::STATUS_DITOLAK)->count(),
        ];

        $tempatMakanList = $statusFilter
            ? $allTempat->where('status_publikasi', $statusFilter)->values()
            : $allTempat;

        return view('pemilik.dashboard', compact('user', 'tempatMakanList', 'statusCounts', 'statusFilter'));
    }
}
