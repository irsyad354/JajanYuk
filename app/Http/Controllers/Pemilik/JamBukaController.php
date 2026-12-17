<?php

namespace App\Http\Controllers\Pemilik;

use App\Http\Controllers\Controller;
use App\Models\JamBuka;
use App\Models\TempatMakan;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class JamBukaController extends Controller
{
    public const HARI = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];

    /**
     * Form jam operasional satu minggu untuk satu tempat makan.
     */
    public function edit(TempatMakan $tempatMakan): View
    {
        $this->pastikanPemilik($tempatMakan);

        $jam = $tempatMakan->jamBuka()->get()->keyBy('hari');

        return view('pemilik.jam-buka.edit', [
            'tempatMakan' => $tempatMakan,
            'hari' => self::HARI,
            'jam' => $jam,
        ]);
    }

    /**
     * Menyimpan jam buka, jam tutup, dan hari libur untuk ketujuh hari sekaligus.
     */
    public function update(Request $request, TempatMakan $tempatMakan): RedirectResponse
    {
        $this->pastikanPemilik($tempatMakan);

        $rules = [];
        $messages = [];
        foreach (self::HARI as $hari) {
            $libur = $request->boolean("jam.$hari.is_libur");
            $rules["jam.$hari.jam_buka"] = $libur ? ['nullable'] : ['required', 'date_format:H:i'];
            $rules["jam.$hari.jam_tutup"] = $libur ? ['nullable'] : ['required', 'date_format:H:i', "after:jam.$hari.jam_buka"];
            $messages["jam.$hari.jam_buka.required"] = "Jam buka hari $hari wajib diisi atau tandai libur.";
            $messages["jam.$hari.jam_buka.date_format"] = "Jam buka hari $hari harus berformat jam:menit.";
            $messages["jam.$hari.jam_tutup.required"] = "Jam tutup hari $hari wajib diisi atau tandai libur.";
            $messages["jam.$hari.jam_tutup.date_format"] = "Jam tutup hari $hari harus berformat jam:menit.";
            $messages["jam.$hari.jam_tutup.after"] = "Jam tutup hari $hari harus setelah jam buka.";
        }

        $request->validate($rules, $messages);

        DB::transaction(function () use ($request, $tempatMakan): void {
            foreach (self::HARI as $hari) {
                $libur = $request->boolean("jam.$hari.is_libur");

                JamBuka::updateOrCreate(
                    ['tempat_makan_id' => $tempatMakan->id, 'hari' => $hari],
                    [
                        'jam_buka' => $libur ? null : $request->input("jam.$hari.jam_buka"),
                        'jam_tutup' => $libur ? null : $request->input("jam.$hari.jam_tutup"),
                        'is_libur' => $libur,
                    ],
                );
            }
        });

        return redirect()
            ->route('pemilik.pengajuan.index')
            ->with('success', "Jam operasional \"{$tempatMakan->nama}\" berhasil disimpan.");
    }

    private function pastikanPemilik(TempatMakan $tempatMakan): void
    {
        abort_unless($tempatMakan->user_id === Auth::id(), 403, 'Anda bukan pemilik tempat makan ini.');
    }
}
