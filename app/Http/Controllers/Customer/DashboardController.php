<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Rating;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Tampilan dashboard customer (riwayat rating, ubah rating, & rekomendasi kuliner).
     */
    public function index(): View
    {
        $user = Auth::user();

        $ratings = Rating::where('user_id', $user->id)
            ->with(['menu.tempatMakan', 'menu.kategori', 'menu.ratings'])
            ->latest('updated_at')
            ->get();

        $recommendations = $this->buildRecommendations($ratings);

        return view('customer.dashboard', compact('user', 'ratings', 'recommendations'));
    }

    /**
     * Menyusun daftar rekomendasi menu berdasarkan kategori favorit dan rating tertinggi.
     *
     * @param  Collection<int, Rating>  $ratings
     * @return Collection<int, Menu>
     */
    private function buildRecommendations(Collection $ratings): Collection
    {
        $ratedMenuIds = $ratings->pluck('menu_id')->all();

        $favoriteCategoryIds = $ratings
            ->where('rating', '>=', 4)
            ->map(fn (Rating $rating): ?int => $rating->menu?->kategori_id)
            ->filter()
            ->unique()
            ->values()
            ->all();

        $recommendations = collect();

        if (! empty($favoriteCategoryIds)) {
            $recommendations = Menu::query()
                ->where('is_tersedia', true)
                ->whereIn('kategori_id', $favoriteCategoryIds)
                ->whereNotIn('id', $ratedMenuIds)
                ->whereHas('tempatMakan', function ($query): void {
                    $query->where('status_publikasi', 'terbit');
                })
                ->with(['tempatMakan', 'kategori', 'ratings'])
                ->withAvg('ratings', 'rating')
                ->orderByDesc('ratings_avg_rating')
                ->take(6)
                ->get();
        }

        if ($recommendations->count() < 3) {
            $excludeIds = array_merge($ratedMenuIds, $recommendations->pluck('id')->all());

            $fallbackMenus = Menu::query()
                ->where('is_tersedia', true)
                ->whereNotIn('id', $excludeIds)
                ->whereHas('tempatMakan', function ($query): void {
                    $query->where('status_publikasi', 'terbit');
                })
                ->with(['tempatMakan', 'kategori', 'ratings'])
                ->withAvg('ratings', 'rating')
                ->orderByDesc('ratings_avg_rating')
                ->take(6 - $recommendations->count())
                ->get();

            $recommendations = $recommendations->concat($fallbackMenus);
        }

        return $recommendations;
    }
}
