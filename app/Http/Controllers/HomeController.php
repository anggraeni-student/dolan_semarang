<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use App\Models\Destination;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(Request $request): View
    {
        $activeWilayah = $request->query('wilayah', 'semarang');
        if (!in_array($activeWilayah, ['semarang', 'sekitar', 'semua'], true)) {
            $activeWilayah = 'semarang';
        }

        $hasFilter = $request->filled('budget') || $request->filled('area') || $request->filled('waktu');

        $relations = [];
        if (method_exists(Destination::class, 'category')) {
            $relations[] = 'category';
        }
        if (method_exists(Destination::class, 'reviews')) {
            $relations[] = 'reviews';
        }

        try {
            $allDestinations = Destination::with($relations)->get();
        } catch (\Throwable $e) {
            $allDestinations = new Collection();
        }

        $countSemarang = $allDestinations->filter(fn ($d) => $this->isKotaSemarang($d))->count();
        $countSekitar  = $allDestinations->filter(fn ($d) => !$this->isKotaSemarang($d))->count();
        $countSemua    = $allDestinations->count();

        $destinations = match ($activeWilayah) {
            'semarang' => $allDestinations->filter(fn ($d) => $this->isKotaSemarang($d)),
            'sekitar'  => $allDestinations->filter(fn ($d) => !$this->isKotaSemarang($d)),
            default    => $allDestinations,
        };

        if ($request->filled('budget')) {
            $destinations = $destinations->filter(
                fn ($d) => ($d->budget_tier ?? null) === $request->budget
            );
        }

        if ($request->filled('area')) {
            $destinations = $destinations->filter(
                fn ($d) => ($d->area ?? null) === $request->area
            );
        }

        if ($request->filled('waktu')) {
            $destinations = $destinations->filter(
                fn ($d) => ($d->best_time ?? null) === $request->waktu
            );
        }

        $destinations = $destinations->sortByDesc(fn ($d) => $d->rating ?? 0)->values();

        if (!$hasFilter && $activeWilayah !== 'semua') {
            $destinations = $destinations->take(8);
        }

        $forYou = null;
        try {
            if ($request->user() && $request->user()->interests->isNotEmpty()) {
                $slugs = $request->user()->interests->pluck('slug');
                $matched = $allDestinations->filter(
                    fn ($d) => $d->category && $slugs->contains($d->category->slug)
                );

                $semarangMatched = $matched->filter(fn ($d) => $this->isKotaSemarang($d));
                $forYou = ($semarangMatched->isNotEmpty() ? $semarangMatched : $matched)
                    ->sortByDesc(fn ($d) => $d->rating ?? 0)
                    ->take(4)
                    ->values();
            }
        } catch (\Throwable $e) {
            $forYou = null;
        }

        return view('home', [
            'categories'    => Category::orderBy('position')->get(),
            'destinations'  => $destinations,
            'forYou'        => $forYou,
            'activeWilayah' => $activeWilayah,
            'countSemarang' => $countSemarang,
            'countSekitar'  => $countSekitar,
            'countSemua'    => $countSemua,
            'articles'      => Article::with('author')->latest()->take(2)->get(),
            'topUsers'      => User::withCount('reviews')->orderByDesc('reviews_count')->take(3)->get(),
        ]);
    }

    private function isKotaSemarang(Destination $d): bool
    {
        $text = strtolower(implode(' ', array_filter([
            $d->city ?? '',
            $d->location ?? '',
            $d->address ?? '',
            $d->area ?? '',
        ])));

        $outsideKeywords = [
            'kab. semarang',
            'kabupaten semarang',
            'demak',
            'salatiga',
            'bandungan',
            'ambarawa',
            'ungaran',
            'kendal',
            'banyubiru',
            'getasan',
            'bawen',
            'tuntang',
            'sumowono',
            'bergas',
            'pringapus',
            'susukan',
            'kaliwungu',
            'boja',
            'limbangan',
            'cepu',
            'blora',
            'boyolali',
            'magelang',
            'jepara',
            'kudus',
            'grobogan',
            'batang',
        ];

        foreach ($outsideKeywords as $keyword) {
            if (str_contains($text, $keyword)) {
                return false;
            }
        }

        return str_contains($text, 'kota semarang') || str_contains($text, 'semarang');
    }
}