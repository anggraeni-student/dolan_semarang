<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Destination;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function all(Request $request): View
    {
        $sort = $request->query('sort', 'helpful');

        $query = Review::with('user', 'destination.category');

        $activeCategory = null;
        if ($catSlug = $request->query('kategori')) {
            $activeCategory = Category::where('slug', $catSlug)->first();
            if ($activeCategory) {
                $query->whereHas('destination.category', fn ($q) => $q->where('slug', $catSlug));
            }
        }

        $reviews = match ($sort) {
            'recent' => $query->latest()->get(),
            'rating' => $query->get()->sortByDesc(fn ($r) => $r->score),
            default => $query->orderByDesc('helpful_count')->get(),
        };

        return view('reviews.all', [
            'categories' => Category::orderBy('position')->get(),
            'reviews' => $reviews,
            'sort' => $sort,
            'activeCategory' => $activeCategory,
            'topDestinations' => Destination::with('category', 'reviews')
                ->get()
                ->sortByDesc(fn ($d) => $d->rating)
                ->take(5),
        ]);
    }

    public function index(string $slug): View
    {
        $destination = Destination::where('slug', $slug)->firstOrFail();
        $sort = request('sort', 'helpful');

        $reviews = $destination->reviews()->with('user');
        $reviews = match ($sort) {
            'recent' => $reviews->latest(),
            'rating' => $reviews->orderByDesc('score_view'),
            default => $reviews->orderByDesc('helpful_count'),
        };
        $reviews = $reviews->get();

        $dist = collect(range(5, 1))->mapWithKeys(function ($star) use ($destination) {
            $count = $destination->reviews->filter(fn ($r) => $r->score == $star)->count();
            return [$star => $count];
        });

        return view('reviews.index', [
            'destination' => $destination,
            'categories' => Category::orderBy('position')->get(),
            'reviews' => $reviews,
            'dist' => $dist,
            'sort' => $sort,
        ]);
    }

    public function create(string $slug): View
    {
        $destination = Destination::where('slug', $slug)->firstOrFail();

        return view('reviews.create', [
            'destination' => $destination,
            'categories' => Category::orderBy('position')->get(),
        ]);
    }

    public function store(Request $request, string $slug)
    {
        $destination = Destination::where('slug', $slug)->firstOrFail();

        $validated = $request->validate([
            'score_view' => 'required|integer|min:1|max:5',
            'score_access' => 'required|integer|min:1|max:5',
            'score_cleanliness' => 'required|integer|min:1|max:5',
            'score_facility' => 'required|integer|min:1|max:5',
            'body' => 'required|string|min:20|max:2000',
            'parking_info' => 'nullable|string|max:100',
            'access_info' => 'nullable|string|max:100',
            'media' => 'nullable|array|max:5',
            'media.*' => 'file|mimes:jpg,jpeg,png,webp,mp4,mov,webm|max:20480',
        ], [
            'body.min' => 'Ulasan minimal 20 karakter.',
            'body.required' => 'Ulasan wajib diisi.',
            'media.max' => 'Maksimal 5 foto atau video per review.',
            'media.*.mimes' => 'Format harus JPG, PNG, WEBP, MP4, MOV, atau WEBM.',
            'media.*.max' => 'Ukuran maksimal tiap file 20 MB.',
        ]);

        if ($destination->reviews()->where('user_id', $request->user()->id)->exists()) {
            return back()->withErrors(['body' => 'Kamu sudah menulis review untuk destinasi ini.']);
        }

        $mediaItems = [];
        if ($request->hasFile('media')) {
            $uploadDir = public_path('images/uploads/reviews');
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            foreach ($request->file('media') as $file) {
                $mime = $file->getMimeType() ?? '';
                $ext = $file->getClientOriginalExtension();
                $filename = $destination->slug . '-' . time() . '-' . Str::random(6) . '.' . $ext;
                $file->move($uploadDir, $filename);

                $mediaItems[] = [
                    'path' => 'images/uploads/reviews/' . $filename,
                    'type' => str_starts_with($mime, 'video/') ? 'video' : 'image',
                ];
            }
        }

        unset($validated['media']);

        $destination->reviews()->create($validated + [
            'user_id' => $request->user()->id,
            'media' => $mediaItems,
            'photo_count' => count($mediaItems),
            'helpful_count' => 0,
            'visited_at' => now()->toDateString(),
        ]);

        return redirect()
            ->route('destinations.show', $destination->slug)
            ->with('success', 'Review berhasil dikirim.');
    }

    public function toggleHelpful(Request $request, Review $review)
    {
        $liked = $request->session()->get('helpful_reviews', []);

        if (in_array($review->id, $liked, true)) {
            if ($review->helpful_count > 0) {
                $review->decrement('helpful_count');
            }
            $liked = array_values(array_diff($liked, [$review->id]));
            $active = false;
        } else {
            $review->increment('helpful_count');
            $liked[] = $review->id;
            $active = true;
        }

        $request->session()->put('helpful_reviews', $liked);

        return response()->json([
            'helpful_count' => (int) $review->fresh()->helpful_count,
            'active' => $active,
        ]);
    }
}