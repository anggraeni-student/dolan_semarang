<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dolan Semarang') — Dolan Semarang</title>
    <meta name="description" content="@yield('meta-desc', 'Review & rekomendasi tempat asyik dikunjungi di Semarang dan sekitarnya.')">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('head')
</head>
<body>

@hasSection('bare') {{-- halaman tanpa nav (auth/onboarding) --}}
    @yield('bare')
@else
    <nav class="site-nav">
        <div class="container inner" style="gap:14px">
            <a href="{{ route('home') }}" class="logo" title="Ke halaman utama" style="white-space:nowrap;flex-shrink:0">
                <span class="logo-mark"><span class="material-icons" style="font-size:17px">explore</span></span>
                Dolan Semarang
            </a>
            <div class="nav-links" style="gap:14px;flex-shrink:0">
                <a href="{{ route('destinations.index') }}" class="{{ request()->routeIs('destinations.index', 'destinations.show', 'categories.show', 'destinations.create') ? 'active' : '' }}" style="white-space:nowrap">Tempat</a>
                <a href="{{ route('reviews.all') }}" class="{{ request()->routeIs('reviews.*') ? 'active' : '' }}" style="white-space:nowrap">Review</a>
                <a href="{{ route('articles.index') }}" class="{{ request()->routeIs('articles.*') ? 'active' : '' }}" style="white-space:nowrap">Panduan</a>
                <a href="{{ route('community.index') }}" class="{{ request()->routeIs('community.*') ? 'active' : '' }}" style="white-space:nowrap">Komunitas</a>
                @auth
                    <a href="{{ route('chat.index') }}" class="{{ request()->routeIs('chat.*') ? 'active' : '' }}" style="white-space:nowrap">
                        Chat
                        @if (($chatUnread = auth()->user()->chatUnreadCount()) > 0)
                            <span class="nav-badge">{{ $chatUnread > 9 ? '9+' : $chatUnread }}</span>
                        @endif
                    </a>
                    @if (auth()->user()->is_admin)
                        <a href="{{ route('moderation.index') }}" class="{{ request()->routeIs('moderation.*') ? 'active' : '' }}" style="white-space:nowrap">
                            Moderasi
                            @if (($openReports = \App\Models\Report::where('status', 'open')->count()) > 0)
                                <span class="nav-badge">{{ $openReports > 9 ? '9+' : $openReports }}</span>
                            @endif
                        </a>
                    @endif
                @endauth
            </div>
            <form class="nav-search" method="GET" action="{{ route('search') }}" role="search" style="min-width:130px;max-width:210px;flex:1">
                <span class="material-icons" style="font-size:17px;flex-shrink:0">search</span>
                <input type="search" name="q" value="{{ request()->query('q') }}" placeholder="Cari destinasi…" aria-label="Cari destinasi" autocomplete="off" style="border:none;background:none;outline:none;flex:1;min-width:0;font:inherit;color:var(--ink);font-size:13px">
            </form>
            <div class="nav-user" style="gap:6px;flex-shrink:0">
                @auth
                    <a href="{{ route('wishlist.index') }}" class="btn btn-ghost {{ request()->routeIs('wishlist.*') ? 'active' : '' }}" style="padding:7px 9px;display:inline-flex;align-items:center;gap:4px;white-space:nowrap;font-size:13px">
                        <span class="material-icons" style="font-size:17px;color:var(--primary)">favorite_border</span> Wishlist
                    </a>
                    <a href="{{ route('itineraries.index') }}" class="btn btn-ghost {{ request()->routeIs('itineraries.*') ? 'active' : '' }}" style="padding:7px 9px;display:inline-flex;align-items:center;gap:4px;white-space:nowrap;font-size:13px">
                        <span class="material-icons" style="font-size:17px;color:var(--primary)">event_note</span> Trip Planner
                    </a>
                    @if (auth()->user()->is_admin)
                        <a href="/admin" title="Buka panel admin Filament" style="display:inline-flex;align-items:center;gap:5px;background:#2B2432;color:#FFFFFF;font-weight:700;font-size:12.5px;padding:7px 12px;border-radius:10px;text-decoration:none;white-space:nowrap">
                            <span class="material-icons" style="font-size:15px">admin_panel_settings</span>Panel Admin
                        </a>
                    @endif
                    <a href="{{ route('profiles.show', auth()->user()->username) }}" class="avatar" style="width:34px;height:34px;font-size:13px;flex-shrink:0" title="{{ auth()->user()->name }}">
                        {{ auth()->user()->avatar_initials }}
                    </a>
                    <form method="POST" action="{{ route('logout') }}" style="margin:0;flex-shrink:0">
                        @csrf
                        <button type="submit" class="btn btn-ghost" style="padding:7px 9px;white-space:nowrap;font-size:13px">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-ghost" style="white-space:nowrap">Masuk</a>
                    <a href="{{ route('register') }}" class="btn-nav" style="white-space:nowrap">Daftar</a>
                @endauth
            </div>
        </div>
    </nav>

    {{-- Strip kategori: HANYA di halaman yang memang tentang destinasi
         (index semua destinasi, kategori, detail, form tambah). Halaman
         review/artikel/komunitas/peta/profil tidak lagi menampilkan
         filter kategori yang tidak relevan. --}}
    @php
        $showCatStrip = request()->routeIs('destinations.index', 'categories.show', 'destinations.show', 'destinations.create');
    @endphp
    @if ($showCatStrip)
        <div class="cat-strip">
            <div class="container inner" style="padding:0">
                <div class="inner" style="padding:10px 0;overflow-x:auto">
                    @foreach ($categories ?? \App\Models\Category::orderBy('position')->get() as $cat)
                        <a href="{{ route('categories.show', $cat->slug) }}"
                           class="cat-chip {{ request()->routeIs('categories.show') && request()->route('slug') === $cat->slug ? 'active' : '' }}">
                            <span class="material-icons" style="font-size:15px">{{ $cat->icon }}</span>{{ $cat->name }}
                        </a>
                    @endforeach
                    @auth
                        <a href="{{ route('destinations.create') }}" class="cat-chip" style="border-style:dashed;font-weight:800">
                            <span class="material-icons" style="font-size:15px">add_location_alt</span>Tambah Tempat
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    @endif

    <main class="container page-body">
        @if (session('success'))
            <div class="flash">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="flash" style="background:#FDECEF;border-color:#F4C2CC;color:#B3213B">{{ session('error') }}</div>
        @endif
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container inner" style="padding-left:0;padding-right:0">
            <div style="max-width:280px">
                <div class="logo" style="color:#fff;margin-bottom:10px">
                    <span class="logo-mark"><span class="material-icons" style="font-size:17px">explore</span></span>
                    Dolan Semarang
                </div>
                <p style="color:#C9CFD6;font-size:13.5px">Review tempat sejujur teman sendiri — dari kuliner legendaris sampai sudut foto estetik, semua di Semarang dan sekitarnya.</p>
            </div>
            <div>
                <h4>Dolan Semarang</h4>
                <a href="{{ route('home') }}">Homepage</a>
                <a href="{{ route('destinations.index') }}">Semua Destinasi</a>
                <a href="{{ route('map.index') }}">Peta Destinasi</a>
                <a href="{{ route('articles.index') }}">Panduan Perjalanan</a>
                <a href="{{ route('community.index') }}">Komunitas</a>
            </div>
            <div>
                <h4>Kategori</h4>
                @foreach (\App\Models\Category::orderBy('position')->limit(5)->get() as $cat)
                    <a href="{{ route('categories.show', $cat->slug) }}">{{ $cat->name }}</a>
                @endforeach
            </div>
            <div>
                <h4>Komunitas</h4>
                <a href="{{ route('profiles.show', 'dina-rahma') }}">Reviewer Teratas</a>
                <a href="{{ route('reviews.all') }}">Jelajah Review</a>
                <a href="{{ route('destinations.create') }}">+ Tambah Tempat</a>
                <a href="{{ route('login') }}">Masuk / Daftar</a>
            </div>
        </div>
        <div class="footer-bottom">© 2026 Dolan Semarang — Dibuat untuk warga & pengunjung Semarang Raya.</div>
    </footer>

    <style>
        .nav-badge {
            display: inline-block; min-width: 17px; padding: 1px 5px; margin-left: 4px;
            background: #E23A4E; color: #fff; font-size: 10px; font-weight: 800;
            border-radius: 99px; text-align: center; vertical-align: 1px; line-height: 1.5;
        }
    </style>
@endif

</body>
</html>