<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Rating;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RatingController extends Controller
{
    /**
     * Menyimpan atau memperbarui rating (1-5) customer untuk sebuah menu.
     * Satu customer hanya memiliki satu rating aktif per menu.
     */
    public function store(Request $request, Menu $menu): RedirectResponse|JsonResponse
    {
        $menu->loadMissing('tempatMakan');

        if ($menu->tempatMakan === null || ! $menu->tempatMakan->isTerbit()) {
            abort(403, 'Menu dari tempat makan yang belum terbit tidak dapat diberi rating.');
        }

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
        ]);

        $userId = Auth::id();
        $isUpdate = Rating::where('user_id', $userId)
            ->where('menu_id', $menu->id)
            ->exists();

        $ratingRecord = Rating::updateOrCreate(
            [
                'user_id' => $userId,
                'menu_id' => $menu->id,
            ],
            [
                'rating' => (int) $validated['rating'],
            ]
        );

        $message = $isUpdate
            ? "Rating Anda untuk \"{$menu->nama_menu}\" berhasil diperbarui menjadi {$ratingRecord->rating} bintang."
            : "Terima kasih! Rating {$ratingRecord->rating} bintang untuk \"{$menu->nama_menu}\" berhasil disimpan.";

        if ($request->expectsJson()) {
            $menu->unsetRelation('ratings');

            return response()->json([
                'message' => $message,
                'rating' => $ratingRecord->rating,
                'average_rating' => $menu->averageRating(),
                'rating_count' => $menu->ratingCount(),
            ]);
        }

        return back()->with('success', $message);
    }

    /**
     * Menghapus rating milik customer yang sedang login.
     */
    public function destroy(Request $request, Rating $rating): RedirectResponse|JsonResponse
    {
        if ($rating->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki izin untuk menghapus rating ini.');
        }

        $rating->loadMissing('menu');
        $menu = $rating->menu;
        $menuNama = $menu->nama_menu ?? 'menu';

        $rating->delete();

        $message = "Rating Anda untuk \"{$menuNama}\" telah dihapus.";

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $message,
                'average_rating' => $menu !== null ? $menu->averageRating() : 0.0,
                'rating_count' => $menu !== null ? $menu->ratingCount() : 0,
            ]);
        }

        return back()->with('success', $message);
    }
}
