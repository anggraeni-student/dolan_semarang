<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function index(): View
    {
        $featured = Article::with('author')->where('is_featured', true)->first();

        $articles = Article::with('author')
            ->when($featured, fn ($q) => $q->where('id', '!=', $featured->id))
            ->latest()
            ->get();

        return view('articles.index', [
            'featured' => $featured,
            'articles' => $articles,
            'categories' => Category::orderBy('position')->get(),
        ]);
    }

    public function show(string $slug): View
    {
        $article = Article::with('author')->where('slug', $slug)->firstOrFail();

        return view('articles.show', [
            'article' => $article,
            'categories' => Category::orderBy('position')->get(),
        ]);
    }

    // ================== CRUD ARTIKEL OLEH MEMBER/ADMIN ==================

    /** Form tulis artikel baru (login wajib, member atau admin sama-sama boleh) */
    public function create(): View
    {
        return view('articles.create', [
            'categories' => Category::orderBy('position')->get(),
        ]);
    }

    /** Simpan artikel baru — penulis otomatis user yang login */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'tag' => 'required|in:ITINERARY,TIPS,SEJARAH,KULINER,KELUARGA,NONGKRONG',
            'excerpt' => 'required|string|min:20|max:500',
            'read_minutes' => 'nullable|integer|min:1|max:120',
            'cover' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ], [
            'title.required' => 'Judul artikel wajib diisi.',
            'tag.in' => 'Pilih tag dari daftar yang tersedia.',
            'excerpt.required' => 'Ringkasan wajib diisi.',
            'excerpt.min' => 'Ringkasan minimal 20 karakter.',
            'cover.image' => 'File harus berupa gambar.',
            'cover.mimes' => 'Format cover harus JPG, PNG, atau WebP.',
            'cover.max' => 'Ukuran cover maksimal 5 MB.',
        ]);

        // Slug unik — ikut pola DestinationController::store()
        $base = Str::slug($validated['title']) ?: 'artikel-' . now()->format('His');
        $slug = $base;
        $i = 2;
        while (Article::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $i;
            $i++;
        }

        // Cover: unggah ke public/images/uploads, atau pakai cover bawaan
        $cover = 'images/kota-lama.jpg';
        if ($request->hasFile('cover')) {
            $file = $request->file('cover');
            $uploadDir = public_path('images/uploads');
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $filename = $slug . '-' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($uploadDir, $filename);
            $cover = 'images/uploads/' . $filename;
        }

        $article = Article::create([
            'slug' => $slug,
            'title' => $validated['title'],
            'tag' => $validated['tag'],
            'cover_image' => $cover,
            'excerpt' => $validated['excerpt'],
            'author_id' => $request->user()->id, // penulis = yang login (member/admin)
            'read_minutes' => $validated['read_minutes'] ?? 5,
            'likes' => 0,
            'is_featured' => false, // hanya admin via panel yang bisa set unggulan
        ]);

        return redirect()
            ->route('articles.show', $article->slug)
            ->with('success', 'Artikel panduan berhasil diterbitkan.');
    }

    /** Form edit — HANYA pemilik artikel. Admin tidak mengedit artikel member
     *  (admin hanya moderasi: lihat/hapus via panel atau laporan). */
    public function edit(string $slug): View
    {
        $article = Article::where('slug', $slug)->firstOrFail();

        if ($article->author_id !== auth()->id()) {
            abort(403, 'Kamu hanya bisa mengedit artikel milikmu sendiri.');
        }

        return view('articles.edit', [
            'article' => $article,
            'categories' => Category::orderBy('position')->get(),
        ]);
    }

    /** Simpan perubahan artikel — HANYA pemilik (admin tidak mengedit artikel member) */
    public function update(Request $request, string $slug): RedirectResponse
    {
        $article = Article::where('slug', $slug)->firstOrFail();

        if ($article->author_id !== auth()->id()) {
            abort(403, 'Kamu hanya bisa mengedit artikel milikmu sendiri.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'tag' => 'required|in:ITINERARY,TIPS,SEJARAH,KULINER,KELUARGA,NONGKRONG',
            'excerpt' => 'required|string|min:20|max:500',
            'read_minutes' => 'nullable|integer|min:1|max:120',
            'cover' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ], [
            'title.required' => 'Judul artikel wajib diisi.',
            'tag.in' => 'Pilih tag dari daftar yang tersedia.',
            'excerpt.min' => 'Ringkasan minimal 20 karakter.',
            'cover.image' => 'File harus berupa gambar.',
            'cover.mimes' => 'Format cover harus JPG, PNG, atau WebP.',
            'cover.max' => 'Ukuran cover maksimal 5 MB.',
        ]);

        $data = [
            'title' => $validated['title'],
            'tag' => $validated['tag'],
            'excerpt' => $validated['excerpt'],
            'read_minutes' => $validated['read_minutes'] ?? $article->read_minutes,
        ];

        // Ganti cover hanya jika diunggah baru; kalau tidak, pertahankan yang lama
        if ($request->hasFile('cover')) {
            $file = $request->file('cover');
            $uploadDir = public_path('images/uploads');
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $filename = $article->slug . '-' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($uploadDir, $filename);
            $data['cover_image'] = 'images/uploads/' . $filename;
        }

        $article->update($data);

        return redirect()
            ->route('articles.show', $article->slug)
            ->with('success', 'Artikel berhasil diperbarui.');
    }

    /** Hapus artikel — HANYA pemilik, atau admin via panel moderasi (lihat
     *  ArticleResource: admin bisa hapus di /admin, tapi tidak mengedit). */
    public function destroy(Request $request, string $slug): RedirectResponse
    {
        $article = Article::where('slug', $slug)->firstOrFail();

        if ($article->author_id !== auth()->id() && !auth()->user()->is_admin) {
            abort(403, 'Kamu hanya bisa menghapus artikel milikmu sendiri.');
        }

        $article->delete();

        return redirect()
            ->route('articles.index')
            ->with('success', 'Artikel telah dihapus.');
    }

    public function toggleLike(Request $request, Article $article): JsonResponse
    {
        $liked = $request->session()->get('liked_articles', []);

        if (in_array($article->id, $liked, true)) {
            if ($article->likes > 0) {
                $article->decrement('likes');
            }
            $liked = array_values(array_diff($liked, [$article->id]));
            $active = false;
        } else {
            $article->increment('likes');
            $liked[] = $article->id;
            $active = true;
        }

        $request->session()->put('liked_articles', $liked);

        return response()->json([
            'likes' => (int) $article->fresh()->likes,
            'active' => $active,
        ]);
    }
}
