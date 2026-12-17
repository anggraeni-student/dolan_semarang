@extends('layouts.app')
@section('title', 'Panduan - Dolan Semarang')

@section('content')
    @php
        $likedIds = session('liked_articles', []);
    @endphp

    <div style="margin-bottom:14px">
        <h1 style="margin-bottom:6px">Panduan</h1>
        <p style="color:var(--ink-mid);max-width:560px;margin:0">Rekomendasi rute dan tips jalan-jalan di Semarang.</p>
    </div>

    @if (session('success'))
        <div class="card" style="padding:12px 18px;border-left:4px solid #16A34A;margin-bottom:14px;font-size:14px">
            {{ session('success') }}
        </div>
    @endif

    {{-- Tombol tulis artikel: login (member/admin) --}}
    @auth
        <div style="margin-bottom:14px;display:flex;justify-content:flex-end">
            <a href="{{ route('articles.create') }}" class="btn btn-outline" style="padding:9px 18px;font-size:13.5px">
                <span class="material-icons" style="font-size:15px;vertical-align:-3px">edit_note</span> Tulis Panduan
            </a>
        </div>
    @endauth

    @if ($featured)
        @php $featuredLiked = in_array($featured->id, $likedIds, true); @endphp
        <a href="{{ route('articles.show', $featured->slug) }}" class="card card-link" style="display:flex;margin-top:12px;flex-wrap:wrap">
            <img src="{{ asset($featured->cover_image) }}" alt="{{ $featured->title }}" style="width:45%;min-width:280px;height:220px;object-fit:cover">
            <div style="flex:1;padding:16px 22px;display:flex;flex-direction:column;gap:8px;min-width:260px">
                <div><span class="tag" style="background:var(--pink-soft);letter-spacing:.6px">{{ $featured->tag }}</span></div>
                <h2 style="font-size:1.45rem;margin:0">{{ $featured->title }}</h2>
                <p style="font-size:14px;color:var(--ink-mid);margin:0;line-height:1.55">{{ $featured->excerpt }}</p>
                <div style="display:flex;align-items:center;gap:8px;font-size:12.5px;color:var(--ink-soft);margin-top:auto;flex-wrap:wrap">
                    <span>oleh <b style="color:var(--ink)">{{ $featured->author->name }}</b></span>
                    <span>· {{ $featured->read_minutes }} menit baca</span>
                    <button type="button"
                            class="article-like-btn {{ $featuredLiked ? 'active' : '' }}"
                            data-url="{{ route('articles.like', $featured) }}"
                            data-csrf="{{ csrf_token() }}"
                            style="margin-left:auto">
                        <span class="material-icons" style="font-size:14px">{{ $featuredLiked ? 'favorite' : 'favorite_border' }}</span>
                        <span class="like-count">{{ number_format($featured->likes) }}</span>
                    </button>
                </div>
            </div>
        </a>
    @endif

    <div class="section">
        <div class="section-title">
            <h2>Panduan Lainnya</h2>
        </div>
        <div class="grid-cards">
            @forelse ($articles as $article)
                @php $isLiked = in_array($article->id, $likedIds, true); @endphp
                <a href="{{ route('articles.show', $article->slug) }}" class="card card-link">
                    <div class="card-img">
                        <img src="{{ asset($article->cover_image) }}" alt="{{ $article->title }}" loading="lazy">
                    </div>
                    <div class="card-body">
                        <span class="tag" style="background:var(--pink-soft);letter-spacing:.6px">{{ $article->tag }}</span>
                        <h3 class="card-title" style="margin-top:8px">{{ $article->title }}</h3>
                        <div class="card-meta" style="margin-top:10px;display:flex;align-items:center;justify-content:space-between;gap:8px">
                            <span>{{ $article->read_minutes }} menit baca</span>
                            <button type="button"
                                    class="article-like-btn {{ $isLiked ? 'active' : '' }}"
                                    data-url="{{ route('articles.like', $article) }}"
                                    data-csrf="{{ csrf_token() }}">
                                <span class="material-icons" style="font-size:14px">{{ $isLiked ? 'favorite' : 'favorite_border' }}</span>
                                <span class="like-count">{{ number_format($article->likes) }}</span>
                            </button>
                        </div>
                    </div>
                </a>
            @empty
                <div class="empty-state" style="grid-column:1/-1">Belum ada panduan.</div>
            @endforelse
        </div>
    </div>

    <style>
        .article-like-btn {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 4px 10px;
            border-radius: 99px;
            border: 1px solid var(--line);
            background: #fff;
            color: var(--ink-mid);
            font-family: inherit;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: all .15s ease;
        }
        .article-like-btn:hover,
        .article-like-btn.active {
            border-color: var(--primary);
            color: var(--primary);
            background: var(--pink-soft);
        }
    </style>

    <script>
        document.addEventListener('click', async function (e) {
            const btn = e.target.closest('.article-like-btn');
            if (!btn) return;

            e.preventDefault();
            e.stopPropagation();

            if (btn.disabled) return;
            btn.disabled = true;

            try {
                const res = await fetch(btn.dataset.url, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': btn.dataset.csrf,
                        'Accept': 'application/json',
                    },
                });
                if (!res.ok) return;
                const data = await res.json();
                btn.classList.toggle('active', data.active);
                btn.querySelector('.like-count').textContent = data.likes.toLocaleString('id-ID');
                btn.querySelector('.material-icons').textContent = data.active ? 'favorite' : 'favorite_border';
            } finally {
                btn.disabled = false;
            }
        });
    </script>
@endsection
