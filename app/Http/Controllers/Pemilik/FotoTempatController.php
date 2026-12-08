<?php

namespace App\Http\Controllers\Pemilik;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pemilik\StoreFotoTempatRequest;
use App\Http\Requests\Pemilik\UpdateFotoTempatRequest;
use App\Models\FotoTempat;
use App\Models\TempatMakan;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class FotoTempatController extends Controller
{
    public const MAX_FOTOS_PER_TEMPAT = 10;

    /**
     * Menampilkan halaman pengelolaan galeri foto tempat makan.
     */
    public function index(TempatMakan $tempatMakan): View
    {
        Gate::authorize('update', $tempatMakan);

        $tempatMakan->load([
            'fotoTempat' => fn ($query) => $query->orderByDesc('is_utama')->latest('id'),
        ]);

        return view('pemilik.tempat-makan.galeri', [
            'tempatMakan' => $tempatMakan,
            'maxFotos' => self::MAX_FOTOS_PER_TEMPAT,
        ]);
    }

    /**
     * Mengunggah satu atau beberapa foto ke galeri tempat makan.
     */
    public function store(StoreFotoTempatRequest $request, TempatMakan $tempatMakan): RedirectResponse
    {
        Gate::authorize('update', $tempatMakan);

        $files = array_values($request->file('fotos', []));
        $existingCount = $tempatMakan->fotoTempat()->count();

        if ($existingCount + count($files) > self::MAX_FOTOS_PER_TEMPAT) {
            return back()
                ->withErrors([
                    'fotos' => 'Maksimal '.self::MAX_FOTOS_PER_TEMPAT." foto per tempat makan (saat ini sudah ada {$existingCount} foto).",
                ])
                ->withInput();
        }

        $validated = $request->validated();
        $caption = isset($validated['caption']) ? trim((string) $validated['caption']) ?: null : null;
        $makeUtama = $request->boolean('is_utama');

        DB::transaction(function () use ($tempatMakan, $files, $caption, $makeUtama, $existingCount): void {
            $hasUtama = $tempatMakan->fotoTempat()->where('is_utama', true)->exists();

            if ($makeUtama && $existingCount > 0) {
                FotoTempat::where('tempat_makan_id', $tempatMakan->id)->update(['is_utama' => false]);
            }

            foreach ($files as $index => $file) {
                $path = $file->store("tempat-makan/{$tempatMakan->id}", 'public');
                $shouldBeUtama = ($makeUtama && $index === 0) || (! $hasUtama && $index === 0);

                FotoTempat::create([
                    'tempat_makan_id' => $tempatMakan->id,
                    'foto_path' => $path,
                    'caption' => $caption,
                    'is_utama' => $shouldBeUtama,
                ]);

                if ($shouldBeUtama) {
                    $hasUtama = true;
                }
            }
        });

        $uploadedCount = count($files);

        return back()->with('success', "{$uploadedCount} foto berhasil ditambahkan ke galeri tempat makan.");
    }

    /**
     * Memperbarui caption atau menjadikan foto sebagai foto utama.
     */
    public function update(UpdateFotoTempatRequest $request, TempatMakan $tempatMakan, FotoTempat $foto): RedirectResponse
    {
        Gate::authorize('update', $tempatMakan);
        abort_if($foto->tempat_makan_id !== $tempatMakan->id, 404);

        $validated = $request->validated();
        $caption = isset($validated['caption']) ? trim((string) $validated['caption']) ?: null : null;
        $makeUtama = $request->boolean('is_utama');

        DB::transaction(function () use ($tempatMakan, $foto, $caption, $makeUtama): void {
            if ($makeUtama) {
                FotoTempat::where('tempat_makan_id', $tempatMakan->id)
                    ->where('id', '!=', $foto->id)
                    ->update(['is_utama' => false]);
            }

            $foto->update([
                'caption' => $caption,
                'is_utama' => $makeUtama ? true : $foto->is_utama,
            ]);
        });

        return back()->with('success', 'Detail foto galeri berhasil diperbarui.');
    }

    /**
     * Menjadikan foto terpilih sebagai foto utama (sampul tempat makan).
     */
    public function setUtama(TempatMakan $tempatMakan, FotoTempat $foto): RedirectResponse
    {
        Gate::authorize('update', $tempatMakan);
        abort_if($foto->tempat_makan_id !== $tempatMakan->id, 404);

        DB::transaction(function () use ($tempatMakan, $foto): void {
            FotoTempat::where('tempat_makan_id', $tempatMakan->id)->update(['is_utama' => false]);
            $foto->update(['is_utama' => true]);
        });

        return back()->with('success', 'Foto utama tempat makan berhasil diperbarui.');
    }

    /**
     * Menghapus foto dari galeri dan mempromosikan foto lain jika foto utama dihapus.
     */
    public function destroy(TempatMakan $tempatMakan, FotoTempat $foto): RedirectResponse
    {
        Gate::authorize('update', $tempatMakan);
        abort_if($foto->tempat_makan_id !== $tempatMakan->id, 404);

        $wasUtama = $foto->is_utama;

        if ($foto->isLocalFile()) {
            Storage::disk('public')->delete($foto->storageDiskPath());
        }

        $foto->delete();

        if ($wasUtama) {
            $nextFoto = $tempatMakan->fotoTempat()->oldest('id')->first();
            if ($nextFoto) {
                $nextFoto->update(['is_utama' => true]);
            }
        }

        return back()->with('success', 'Foto berhasil dihapus dari galeri.');
    }
}
