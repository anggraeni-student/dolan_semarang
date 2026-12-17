<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Destination;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DestinationController extends Controller
{
    public function index(Request $request): View
    {
        $query = Destination::with('category', 'reviews');

        if ($search = trim((string) $request->query('q'))) {
            // FIX PENCARIAN KAPITAL/KECIL/ACAK (halaman Semua Tempat):
            // LIKE biasa di SQLite case-sensitive untuk ASCII — "lawang" tidak
            // menemukan "Lawang Sewu". Pakai LOWER() di kedua sisi supaya
            // keyword bebas kapital/kecil/campuran semuanya ketemu.
            $like = '%' . mb_strtolower($search) . '%';
            $query->where(fn ($w) => $w
                ->whereRaw('LOWER(name) LIKE ?', [$like])
                ->orWhereRaw('LOWER(location) LIKE ?', [$like])
                ->orWhereRaw('LOWER(description) LIKE ?', [$like]));
        }

        $htm = (string) $request->query('htm', '');
        $query->when($htm === 'gratis', fn ($q) => $q->where('htm', 0))
            ->when($htm === 'murah', fn ($q) => $q->whereBetween('htm', [1, 10000]))
            ->when($htm === 'sedang', fn ($q) => $q->whereBetween('htm', [10001, 50000]))
            ->when($htm === 'mahal', fn ($q) => $q->where('htm', '>', 50000));

        $sort = $request->query('sort', 'rating');
        $destinations = match ($sort) {
            'recent' => $query->latest()->get(),
            'review' => $query->get()->sortByDesc(fn ($d) => $d->review_count),
            default => $query->get()->sortByDesc(fn ($d) => [$d->rating, $d->review_count]),
        };

        $jam = (string) $request->query('jam', '');
        if ($jam !== '') {
            $destinations = $destinations->filter(fn ($d) => $this->matchesJamFilter($d, $jam))->values();
        }

        return view('destinations.index', [
            'categories' => Category::orderBy('position')->get(),
            'destinations' => $destinations,
            'sort' => $sort,
            'q' => trim((string) $request->query('q')),
            'htm' => $htm,
            'jam' => $jam,
        ]);
    }

    private function matchesJamFilter(Destination $destination, string $jam): bool
    {
        $span = $this->openingHoursSpan($destination->opening_hours);
        if ($span === null) {
            return false;
        }
        [$open, $close] = $span;

        return match ($jam) {
            'pagi' => $open <= 9.0,
            'malam' => $close >= 18.0,
            '24jam' => $close - $open >= 23.5,
            default => true,
        };
    }

    private function openingHoursSpan(?string $str): ?array
    {
        if (!$str) {
            return null;
        }

        if (preg_match('/24\s*jam/i', $str)) {
            return [0.0, 24.0];
        }

        if (preg_match('/(\d{1,2})[.:]?(\d{2})?\s*(?:-|–|—|s\.?d\.?|sampai)\s*(\d{1,2})[.:]?(\d{2})?/i', $str, $m)) {
            $open = (int) $m[1] + (int) ($m[2] ?? 0) / 60;
            $close = (int) $m[3] + (int) ($m[4] ?? 0) / 60;
            if ($open < 0 or $open > 24 or $close < 0 or $close > 24) {
                return null;
            }
            if ($close <= $open) {
                $close += 24;
            }
            return [$open, $close];
        }

        return null;
    }

    public function show(string $slug): View
    {
        $destination = Destination::with('category', 'reviews.user', 'creator')
            ->where('slug', $slug)
            ->firstOrFail();

        $reviews = $destination->reviews()
            ->with('user')
            ->orderByDesc('helpful_count')
            ->get();

        $dist = collect(range(5, 1))->mapWithKeys(function ($star) use ($reviews) {
            $count = $reviews->filter(fn ($r) => $r->score == $star)->count();
            return [$star => $count];
        });

        return view('destinations.show', [
            'destination' => $destination,
            'categories' => Category::orderBy('position')->get(),
            'reviews' => $reviews,
            'dist' => $dist,
            'topReviews' => $reviews->take(2),
        ]);
    }

    public function create(): View
    {
        return view('destinations.create', [
            'categories' => Category::orderBy('position')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'category_id' => 'required|exists:categories,id',
            'location' => 'required|string|max:150',
            'description' => 'required|string|min:20|max:2000',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'lat' => 'nullable|numeric|between:-90,90',
            'lng' => 'nullable|numeric|between:-180,180',
            'htm' => 'nullable|integer|min:0|max:100000000',
            'opening_hours' => 'nullable|string|max:100',
            'best_time' => 'nullable|string|max:100',
            'access_info' => 'nullable|string|max:255',
        ], [
            'name.required' => 'Nama tempat wajib diisi.',
            'category_id.required' => 'Pilih kategori dulu.',
            'location.required' => 'Lokasi wajib diisi.',
            'description.min' => 'Deskripsi minimal 20 karakter.',
            'photo.image' => 'File harus berupa gambar.',
            'photo.mimes' => 'Format foto harus JPG, PNG, atau WebP.',
            'photo.max' => 'Ukuran foto maksimal 5 MB.',
        ]);

        $base = Str::slug($validated['name']) ?: 'tempat-' . now()->format('His');
        $slug = $base;
        $i = 2;
        while (Destination::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $i;
            $i++;
        }

        $hero = 'images/kota-lama.jpg';
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $uploadDir = public_path('images/uploads');
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $filename = $slug . '-' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($uploadDir, $filename);
            $hero = 'images/uploads/' . $filename;
        }

        $destination = Destination::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'category_id' => $validated['category_id'],
            'location' => $validated['location'],
            'description' => $validated['description'],
            'hero_image' => $hero,
            'htm' => $validated['htm'] ?? 0,
            'lat' => $validated['lat'] ?? null,
            'lng' => $validated['lng'] ?? null,
            'opening_hours' => $validated['opening_hours'] ?: '–',
            'best_time' => $validated['best_time'] ?: '–',
            'access_info' => $validated['access_info'] ?: '–',
            'is_featured' => false,
            'created_by' => $request->user()->id,
        ]);

        return redirect()
            ->route('destinations.show', $destination->slug)
            ->with('success', 'Tempat baru berhasil ditambahkan.');
    }
}
