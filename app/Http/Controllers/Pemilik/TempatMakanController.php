<?php

namespace App\Http\Controllers\Pemilik;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pemilik\StoreTempatMakanRequest;
use App\Http\Requests\Pemilik\UpdateTempatMakanRequest;
use App\Models\FotoTempat;
use App\Models\TempatMakan;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class TempatMakanController extends Controller
{
    /**
     * Menampilkan daftar seluruh tempat makan milik pemilik yang sedang login.
     */
    public function index(Request $request): View
    {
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

        $search = trim((string) $request->query('q', ''));

        $allTempat = TempatMakan::where('user_id', Auth::id())
            ->with(['fotoUtama', 'fotoTempat', 'menu', 'jamBuka'])
            ->latest()
            ->get();

        $statusCounts = [
            'semua' => $allTempat->count(),
            TempatMakan::STATUS_DRAFT => $allTempat->where('status_publikasi', TempatMakan::STATUS_DRAFT)->count(),
            TempatMakan::STATUS_MENUNGGU_VERIFIKASI => $allTempat->where('status_publikasi', TempatMakan::STATUS_MENUNGGU_VERIFIKASI)->count(),
            TempatMakan::STATUS_TERBIT => $allTempat->where('status_publikasi', TempatMakan::STATUS_TERBIT)->count(),
            TempatMakan::STATUS_DITOLAK => $allTempat->where('status_publikasi', TempatMakan::STATUS_DITOLAK)->count(),
        ];

        $tempatMakanList = $allTempat
            ->when($statusFilter, fn ($collection) => $collection->where('status_publikasi', $statusFilter))
            ->when($search !== '', function ($collection) use ($search) {
                $needle = mb_strtolower($search);

                return $collection->filter(fn (TempatMakan $item) => str_contains(mb_strtolower($item->nama), $needle)
                    || str_contains(mb_strtolower($item->alamat), $needle));
            })
            ->values();

        return view('pemilik.tempat-makan.index', compact('tempatMakanList', 'statusCounts', 'statusFilter', 'search'));
    }

    /**
     * Menampilkan form pendaftaran tempat makan baru.
     */
    public function create(): View
    {
        Gate::authorize('create', TempatMakan::class);

        return view('pemilik.tempat-makan.create');
    }

    /**
     * Menyimpan tempat makan baru beserta galeri foto awal.
     */
    public function store(StoreTempatMakanRequest $request): RedirectResponse
    {
        Gate::authorize('create', TempatMakan::class);

        $validated = $request->validated();
        $status = $this->resolveInitialStatus($request, $validated['status_publikasi'] ?? null);

        $tempatMakan = DB::transaction(function () use ($request, $validated, $status): TempatMakan {
            $tempatMakan = TempatMakan::create([
                'user_id' => Auth::id(),
                'nama' => $validated['nama'],
                'slug' => TempatMakan::generateUniqueSlug($validated['nama']),
                'deskripsi' => $validated['deskripsi'] ?? null,
                'alamat' => $validated['alamat'],
                'google_maps_url' => $validated['google_maps_url'] ?? null,
                'status_publikasi' => $status,
            ]);

            if ($request->hasFile('fotos')) {
                $captions = $request->input('captions', []);
                $isFirst = true;

                foreach ($request->file('fotos') as $index => $file) {
                    $path = $file->store("tempat-makan/{$tempatMakan->id}", 'public');

                    FotoTempat::create([
                        'tempat_makan_id' => $tempatMakan->id,
                        'foto_path' => $path,
                        'caption' => isset($captions[$index]) ? trim((string) $captions[$index]) ?: null : null,
                        'is_utama' => $isFirst,
                    ]);

                    $isFirst = false;
                }
            }

            return $tempatMakan;
        });

        $message = $tempatMakan->isDraft()
            ? 'Tempat makan berhasil disimpan sebagai Draft. Anda dapat melengkapi galeri foto atau detailnya sebelum diajukan.'
            : 'Tempat makan berhasil disimpan dengan status Menunggu Verifikasi.';

        return redirect()
            ->route('pemilik.tempat-makan.show', $tempatMakan)
            ->with('success', $message);
    }

    /**
     * Menampilkan halaman pratinjau & detail pengelolaan tempat makan milik pemilik.
     */
    public function show(TempatMakan $tempatMakan): View
    {
        Gate::authorize('view', $tempatMakan);

        $tempatMakan->load([
            'fotoTempat' => fn ($query) => $query->orderByDesc('is_utama')->latest('id'),
            'jamBuka',
            'menu.kategori',
            'menu.ratings',
            'pengajuan',
        ]);

        return view('pemilik.tempat-makan.show', compact('tempatMakan'));
    }

    /**
     * Menampilkan form edit tempat makan.
     */
    public function edit(TempatMakan $tempatMakan): View
    {
        Gate::authorize('update', $tempatMakan);

        $tempatMakan->load([
            'fotoTempat' => fn ($query) => $query->orderByDesc('is_utama')->latest('id'),
        ]);

        return view('pemilik.tempat-makan.edit', compact('tempatMakan'));
    }

    /**
     * Memperbarui data dasar, alamat, tautan Google Maps, dan opsional status draft tempat makan.
     */
    public function update(UpdateTempatMakanRequest $request, TempatMakan $tempatMakan): RedirectResponse
    {
        Gate::authorize('update', $tempatMakan);

        $validated = $request->validated();
        $newSlug = $tempatMakan->nama !== $validated['nama']
            ? TempatMakan::generateUniqueSlug($validated['nama'], $tempatMakan->id)
            : $tempatMakan->slug;

        $newStatus = $this->resolveUpdatedStatus($request, $tempatMakan, $validated['status_publikasi'] ?? null);

        $updateData = [
            'nama' => $validated['nama'],
            'slug' => $newSlug,
            'deskripsi' => $validated['deskripsi'] ?? null,
            'alamat' => $validated['alamat'],
            'google_maps_url' => $validated['google_maps_url'] ?? null,
            'status_publikasi' => $newStatus,
        ];

        if ($newStatus === TempatMakan::STATUS_MENUNGGU_VERIFIKASI) {
            $updateData['alasan_penolakan'] = null;
        }

        $tempatMakan->update($updateData);

        $message = $newStatus === TempatMakan::STATUS_DRAFT && $request->input('action') === 'draft'
            ? 'Perubahan disimpan dan status tempat makan diatur ke Draft.'
            : 'Informasi tempat makan berhasil diperbarui.';

        return redirect()
            ->route('pemilik.tempat-makan.edit', $tempatMakan)
            ->with('success', $message);
    }

    /**
     * Mengubah status draft tempat makan (simpan ke draft / siap verifikasi).
     */
    public function updateStatus(Request $request, TempatMakan $tempatMakan): RedirectResponse
    {
        Gate::authorize('update', $tempatMakan);

        $validated = $request->validate([
            'status_publikasi' => [
                'required',
                Rule::in([
                    TempatMakan::STATUS_DRAFT,
                    TempatMakan::STATUS_MENUNGGU_VERIFIKASI,
                ]),
            ],
        ], [
            'status_publikasi.required' => 'Status tujuan wajib dipilih.',
            'status_publikasi.in' => 'Pemilik hanya dapat mengubah status antara Draft dan Menunggu Verifikasi.',
        ]);

        $targetStatus = $validated['status_publikasi'];

        $payload = ['status_publikasi' => $targetStatus];
        if ($targetStatus === TempatMakan::STATUS_MENUNGGU_VERIFIKASI) {
            $payload['alasan_penolakan'] = null;
        }

        $tempatMakan->update($payload);

        $message = $targetStatus === TempatMakan::STATUS_DRAFT
            ? "Tempat makan \"{$tempatMakan->nama}\" dipindahkan ke Draft dan tidak ditampilkan secara publik."
            : "Tempat makan \"{$tempatMakan->nama}\" dikeluarkan dari Draft dan berstatus Menunggu Verifikasi.";

        return back()->with('success', $message);
    }

    /**
     * Menghapus tempat makan beserta seluruh file foto galeri lokalnya.
     */
    public function destroy(TempatMakan $tempatMakan): RedirectResponse
    {
        Gate::authorize('delete', $tempatMakan);

        $nama = $tempatMakan->nama;
        $tempatId = $tempatMakan->id;
        $fotos = $tempatMakan->fotoTempat()->get();

        foreach ($fotos as $foto) {
            if ($foto->isLocalFile()) {
                Storage::disk('public')->delete($foto->storageDiskPath());
            }
        }

        $tempatMakan->delete();

        $directory = "tempat-makan/{$tempatId}";
        if (Storage::disk('public')->exists($directory)) {
            Storage::disk('public')->deleteDirectory($directory);
        }

        return redirect()
            ->route('pemilik.dashboard')
            ->with('success', "Tempat makan \"{$nama}\" berhasil dihapus.");
    }

    /**
     * Menentukan status awal dari tombol aksi atau input status.
     */
    private function resolveInitialStatus(Request $request, ?string $requestedStatus): string
    {
        $action = $request->input('action');

        if ($action === TempatMakan::STATUS_MENUNGGU_VERIFIKASI) {
            return TempatMakan::STATUS_MENUNGGU_VERIFIKASI;
        }

        if ($action === TempatMakan::STATUS_DRAFT) {
            return TempatMakan::STATUS_DRAFT;
        }

        return $requestedStatus ?? TempatMakan::STATUS_DRAFT;
    }

    /**
     * Menentukan status pembaruan tanpa menimpa status terbit kecuali diminta eksplisit ke draft.
     */
    private function resolveUpdatedStatus(Request $request, TempatMakan $tempatMakan, ?string $requestedStatus): string
    {
        $action = $request->input('action');

        if ($action === TempatMakan::STATUS_DRAFT) {
            return TempatMakan::STATUS_DRAFT;
        }

        if ($action === TempatMakan::STATUS_MENUNGGU_VERIFIKASI) {
            return TempatMakan::STATUS_MENUNGGU_VERIFIKASI;
        }

        if ($requestedStatus !== null) {
            return $requestedStatus;
        }

        return $tempatMakan->status_publikasi;
    }
}
