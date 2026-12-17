<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use App\Models\Destination;
use App\Models\Thread;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SearchController extends Controller
{
    /** Pencarian global: destinasi, artikel, dan thread komunitas */
    public function __invoke(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $results = collect();

        if ($q !== '') {
            // FIX PENCARIAN KAPITAL/KECIL/ACAK:
            // LIKE pada SQLite bersifat case-sensitive untuk huruf ASCII, sehingga
            // "semarang" tidak menemukan "Semarang" dan sebaliknya.
            // Solusi: bandingkan kolom dan keyword yang sama-sama sudah di-lowercase
            // dengan LOWER() di SQL — bekerja identik di SQLite (lokal) dan PostgreSQL (Railway).
            $like = '%' . mb_strtolower($q) . '%';

            $destinations = Destination::with('category', 'reviews')
                ->where(fn ($w) => $w
                    ->whereRaw('LOWER(name) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(location) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(description) LIKE ?', [$like]))
                ->get()
                ->sortByDesc(fn ($d) => [$d->rating, $d->review_count]);

            $articles = Article::with('author')
                ->where(fn ($w) => $w
                    ->whereRaw('LOWER(title) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(excerpt) LIKE ?', [$like]))
                ->latest()
                ->get();

            $threads = Thread::with('user')
                ->where(fn ($w) => $w
                    ->whereRaw('LOWER(title) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(body) LIKE ?', [$like]))
                ->orderByDesc('last_activity_at')
                ->get();

            $results = collect([
                ['key' => 'destinasi', 'label' => 'Tempat', 'icon' => 'place', 'items' => $destinations],
                ['key' => 'artikel', 'label' => 'Artikel Panduan', 'icon' => 'menu_book', 'items' => $articles],
                ['key' => 'thread', 'label' => 'Diskusi Komunitas', 'icon' => 'forum', 'items' => $threads],
            ]);
        }

        return view('search.results', [
            'q' => $q,
            'results' => $results,
            'total' => $results->sum(fn ($group) => $group['items']->count()),
            'categories' => Category::orderBy('position')->get(),
        ]);
    }
}
