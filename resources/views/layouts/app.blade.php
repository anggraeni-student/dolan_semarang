<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dolan Semarang') - Dolan Semarang</title>
    <meta name="description" content="@yield('meta-desc', 'Direktori tempat dan review di Semarang dan sekitarnya.')">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('head')
</head>
<body>

@hasSection('bare')
    @yield('bare')
@else
    @php
        $userInitials = '';
        if (auth()->check()) {
            $rawInitials = trim((string) auth()->user()->avatar_initials);
            if ($rawInitials === '' || $rawInitials === '??') {
                $userInitials = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', auth()->user()->name), 0, 2)) ?: 'DS';
            } else {
                $userInitials = $rawInitials;
            }
        }
    @endphp

    <nav class="site-nav">
        <div class="container inner" style="gap:10px">
            <a href="{{ route('home') }}" class="logo" title="Ke halaman utama" style="white-space:nowrap;flex-shrink:0;font-size:17px">
                <span class="logo-mark"><span class="material-icons" style="font-size:17px">explore</span></span>
                Dolan Semarang
            </a>
            <div class="nav-links" style="gap:11px;flex-shrink:0;font-size:13.5px">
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
            <form class="nav-search" method="GET" action="{{ route('search') }}" role="search" style="min-width:110px;max-width:185px;flex:1">
                <span class="material-icons" style="font-size:16px;flex-shrink:0">search</span>
                <input type="search" name="q" value="{{ request()->query('q') }}" placeholder="Cari tempat..." aria-label="Cari tempat" autocomplete="off" style="border:none;background:none;outline:none;flex:1;min-width:0;font:inherit;color:var(--ink);font-size:12.5px">
            </form>
            <div class="nav-user" style="gap:5px;flex-shrink:0">
                @auth
                    <a href="{{ route('wishlist.index') }}" class="btn btn-ghost {{ request()->routeIs('wishlist.*') ? 'active' : '' }}" title="Wishlist" style="padding:6px 8px;display:inline-flex;align-items:center;gap:4px;white-space:nowrap;font-size:12.5px">
                        <span class="material-icons" style="font-size:16px;color:var(--primary)">favorite_border</span>
                        <span class="nav-hide-compact">Wishlist</span>
                    </a>
                    <a href="{{ route('itineraries.index') }}" class="btn btn-ghost {{ request()->routeIs('itineraries.*') ? 'active' : '' }}" title="Trip Planner" style="padding:6px 8px;display:inline-flex;align-items:center;gap:4px;white-space:nowrap;font-size:12.5px">
                        <span class="material-icons" style="font-size:16px;color:var(--primary)">event_note</span>
                        <span class="nav-hide-compact">Trip</span>
                    </a>
                    @if (auth()->user()->is_admin)
                        <a href="/admin" title="Panel Admin" style="display:inline-flex;align-items:center;gap:4px;background:#2B2432;color:#FFFFFF;font-weight:700;font-size:12px;padding:6px 10px;border-radius:10px;text-decoration:none;white-space:nowrap">
                            <span class="material-icons" style="font-size:15px">admin_panel_settings</span>Admin
                        </a>
                    @endif
                    <a href="{{ route('profiles.show', auth()->user()->username) }}" class="avatar" style="width:32px;height:32px;font-size:12.5px;flex-shrink:0" title="{{ auth()->user()->name }}">
                        {{ $userInitials }}
                    </a>
                    <form method="POST" action="{{ route('logout') }}" style="margin:0;flex-shrink:0" class="desktop-only-logout">
                        @csrf
                        <button type="submit" class="btn btn-ghost" style="padding:6px 8px;white-space:nowrap;font-size:12.5px">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-ghost desktop-auth-btn" style="white-space:nowrap">Masuk</a>
                    <a href="{{ route('register') }}" class="btn-nav desktop-auth-btn" style="white-space:nowrap">Daftar</a>
                @endauth

                {{-- Tombol Search & Menu Hamburger Khusus Mobile --}}
                <button type="button" class="mobile-nav-btn" onclick="toggleMobilePanel('search')" aria-label="Cari tempat">
                    <span class="material-icons" style="font-size:20px">search</span>
                </button>
                <button type="button" class="mobile-nav-btn" id="mobile-menu-toggle" onclick="toggleMobilePanel('menu')" aria-label="Buka menu navigasi">
                    <span class="material-icons" id="mobile-menu-icon" style="font-size:22px">menu</span>
                </button>
            </div>
        </div>

        {{-- Search Bar Dropdown Mobile --}}
        <div id="mobile-search-bar" class="mobile-drawer">
            <div class="container" style="padding-top:10px;padding-bottom:10px">
                <form method="GET" action="{{ route('search') }}" role="search" class="mobile-search-form">
                    <span class="material-icons" style="font-size:18px;color:var(--ink-mid)">search</span>
                    <input type="search" id="mobile-search-input" name="q" value="{{ request()->query('q') }}" placeholder="Cari tempat, kuliner, atau wisata..." aria-label="Cari tempat" autocomplete="off">
                    <button type="submit" class="btn-nav" style="padding:6px 14px;font-size:12.5px">Cari</button>
                </form>
            </div>
        </div>

        {{-- Menu Navigasi Drawer Mobile --}}
        <div id="mobile-nav-drawer" class="mobile-drawer">
            <div class="container mobile-drawer-inner">
                <a href="{{ route('home') }}" class="mobile-nav-link {{ request()->routeIs('home') ? 'active' : '' }}">
                    <span class="material-icons">home</span> Beranda
                </a>
                <a href="{{ route('destinations.index') }}" class="mobile-nav-link {{ request()->routeIs('destinations.index', 'destinations.show', 'categories.show', 'destinations.create') ? 'active' : '' }}">
                    <span class="material-icons">place</span> Tempat
                </a>
                <a href="{{ route('reviews.all') }}" class="mobile-nav-link {{ request()->routeIs('reviews.*') ? 'active' : '' }}">
                    <span class="material-icons">rate_review</span> Review
                </a>
                <a href="{{ route('articles.index') }}" class="mobile-nav-link {{ request()->routeIs('articles.*') ? 'active' : '' }}">
                    <span class="material-icons">menu_book</span> Panduan
                </a>
                <a href="{{ route('community.index') }}" class="mobile-nav-link {{ request()->routeIs('community.*') ? 'active' : '' }}">
                    <span class="material-icons">forum</span> Komunitas
                </a>

                @auth
                    <a href="{{ route('chat.index') }}" class="mobile-nav-link {{ request()->routeIs('chat.*') ? 'active' : '' }}">
                        <span class="material-icons">chat</span> Chat
                        @if (($chatUnread = auth()->user()->chatUnreadCount()) > 0)
                            <span class="nav-badge">{{ $chatUnread > 9 ? '9+' : $chatUnread }}</span>
                        @endif
                    </a>
                    @if (auth()->user()->is_admin)
                        <a href="{{ route('moderation.index') }}" class="mobile-nav-link {{ request()->routeIs('moderation.*') ? 'active' : '' }}">
                            <span class="material-icons">gavel</span> Moderasi
                        </a>
                    @endif
                    <div class="mobile-drawer-divider"></div>
                    <form method="POST" action="{{ route('logout') }}" style="margin:0">
                        @csrf
                        <button type="submit" class="mobile-nav-link" style="width:100%;border:none;background:none;text-align:left;cursor:pointer;color:#DC2626;font-family:inherit">
                            <span class="material-icons">logout</span> Keluar
                        </button>
                    </form>
                @else
                    <div class="mobile-drawer-divider"></div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;padding-top:4px">
                        <a href="{{ route('login') }}" class="btn btn-ghost" style="text-align:center;border:1px solid #E5E7EB">Masuk</a>
                        <a href="{{ route('register') }}" class="btn-nav" style="text-align:center">Daftar</a>
                    </div>
                @endauth
            </div>
        </div>
    </nav>

    <script>
        function toggleMobilePanel(type) {
            const searchBar = document.getElementById('mobile-search-bar');
            const navDrawer = document.getElementById('mobile-nav-drawer');
            const menuIcon = document.getElementById('mobile-menu-icon');

            if (type === 'search') {
                const isOpen = searchBar.classList.toggle('open');
                navDrawer.classList.remove('open');
                if (menuIcon) menuIcon.textContent = 'menu';
                if (isOpen) {
                    setTimeout(() => document.getElementById('mobile-search-input')?.focus(), 50);
                }
            } else {
                const isOpen = navDrawer.classList.toggle('open');
                searchBar.classList.remove('open');
                if (menuIcon) menuIcon.textContent = isOpen ? 'close' : 'menu';
            }
        }
    </script>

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
                    @else
                        <button type="button"
                                class="cat-chip"
                                style="border-style:dashed;font-weight:800;cursor:pointer;background:#fff;font-family:inherit"
                                onclick="openAuthModal('login', 'Masuk dulu untuk menambah tempat baru.')">
                            <span class="material-icons" style="font-size:15px">add_location_alt</span>Tambah Tempat
                        </button>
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

    <footer class="ds-footer">
        <div class="container ds-footer-grid">
            <div class="ds-footer-brand">
                <a href="{{ route('home') }}" class="logo" style="color:var(--ink);margin-bottom:10px">
                    <span class="logo-mark"><span class="material-icons" style="font-size:17px">explore</span></span>
                    Dolan Semarang
                </a>
                <p>Berbagi info dan review tempat di Semarang.</p>
            </div>

            <div class="ds-footer-col">
                <h4>Menu</h4>
                <a href="{{ route('home') }}">Beranda</a>
                <a href="{{ route('destinations.index') }}">Semua Tempat</a>
                <a href="{{ route('map.index') }}">Peta</a>
                <a href="{{ route('articles.index') }}">Panduan</a>
                <a href="{{ route('community.index') }}">Komunitas</a>
            </div>

            <div class="ds-footer-col">
                <h4>Kategori</h4>
                @foreach (\App\Models\Category::orderBy('position')->limit(5)->get() as $cat)
                    <a href="{{ route('categories.show', $cat->slug) }}">{{ $cat->name }}</a>
                @endforeach
            </div>

            <div class="ds-footer-col">
                <h4>Kontribusi</h4>
                <a href="{{ route('reviews.all') }}">Semua Review</a>
                @auth
                    <a href="{{ route('destinations.create') }}">Tambah Tempat</a>
                    <a href="{{ route('profiles.show', auth()->user()->username) }}">Profil Saya</a>
                @else
                    <a href="#" onclick="event.preventDefault(); openAuthModal('login', 'Masuk dulu untuk menambah tempat baru.')">Tambah Tempat</a>
                    <a href="#" onclick="event.preventDefault(); openAuthModal('login')">Masuk / Daftar</a>
                @endauth
            </div>
        </div>

        <div class="container ds-footer-bottom">
            <span>© 2026 Dolan Semarang</span>
            <span>Semarang, Jawa Tengah</span>
        </div>
    </footer>

    @guest
        <div id="auth-modal" class="auth-modal-backdrop" aria-hidden="true" role="dialog" aria-modal="true">
            <div class="auth-modal-card">
                <button type="button" class="auth-modal-close" onclick="closeAuthModal()" aria-label="Tutup">&times;</button>

                <div style="text-align:center;margin-bottom:16px">
                    <div class="logo" style="justify-content:center">
                        <span class="logo-mark"><span class="material-icons" style="font-size:17px">explore</span></span>
                        Dolan Semarang
                    </div>
                    <p id="auth-modal-subtitle" style="color:var(--ink-mid);font-size:13.5px;margin:8px 0 0;line-height:1.5">
                        Masuk atau daftar untuk menambah tempat baru dan menulis review.
                    </p>
                </div>

                <div class="auth-modal-tabs">
                    <button type="button" id="tab-btn-login" class="auth-modal-tab active" onclick="switchAuthTab('login')">Masuk</button>
                    <button type="button" id="tab-btn-register" class="auth-modal-tab" onclick="switchAuthTab('register')">Daftar</button>
                </div>

                <div id="auth-panel-login">
                    @if ($errors->any() && old('_auth_modal') === 'login')
                        <p style="color:#DC2626;font-size:13px;font-weight:600;margin:0 0 14px;text-align:center">
                            {{ $errors->first() }}
                        </p>
                    @endif

                    <form method="POST" action="{{ route('login.attempt') }}">
                        @csrf
                        <input type="hidden" name="_auth_modal" value="login">

                        <label class="label" for="modal-login-email">Email</label>
                        <input id="modal-login-email" type="email" name="email" class="input"
                               value="{{ old('_auth_modal') === 'login' ? old('email') : '' }}"
                               style="{{ old('_auth_modal') === 'login' && $errors->has('email') ? 'border:1.5px solid #DC2626;background:#FEF2F2' : '' }}"
                               required>

                        <label class="label" for="modal-login-password">Password</label>
                        <input id="modal-login-password" type="password" name="password" class="input"
                               style="{{ old('_auth_modal') === 'login' && $errors->has('password') ? 'border:1.5px solid #DC2626;background:#FEF2F2' : '' }}"
                               required>

                        <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;margin:12px 0 16px;flex-wrap:wrap">
                            <label style="display:flex;align-items:center;gap:8px;font-size:13px;color:var(--ink-mid)">
                                <input type="checkbox" name="remember" value="1" style="accent-color:var(--primary)"> Ingat saya
                            </label>
                            <a href="{{ route('password.request') }}" style="font-size:12.5px;font-weight:700;color:var(--primary)">Lupa password?</a>
                        </div>

                        <button type="submit" class="btn btn-primary" style="width:100%">Masuk</button>
                    </form>
                </div>

                <div id="auth-panel-register" style="display:none">
                    @if ($errors->any() && old('_auth_modal') === 'register')
                        <p style="color:#DC2626;font-size:13px;font-weight:600;margin:0 0 14px;text-align:center">
                            {{ $errors->first() }}
                        </p>
                    @endif

                    <form method="POST" action="{{ route('register.store') }}">
                        @csrf
                        <input type="hidden" name="_auth_modal" value="register">

                        <label class="label" for="modal-reg-name">Nama Lengkap</label>
                        <input id="modal-reg-name" type="text" name="name" class="input"
                               value="{{ old('_auth_modal') === 'register' ? old('name') : '' }}" required>

                        <label class="label" for="modal-reg-username">Username</label>
                        <input id="modal-reg-username" type="text" name="username" class="input"
                               placeholder="misal: dina-semarang"
                               value="{{ old('_auth_modal') === 'register' ? old('username') : '' }}" required>

                        <label class="label" for="modal-reg-email">Email</label>
                        <input id="modal-reg-email" type="email" name="email" class="input"
                               value="{{ old('_auth_modal') === 'register' ? old('email') : '' }}" required>

                        <label class="label" for="modal-reg-password">Password (minimal 8 karakter)</label>
                        <input id="modal-reg-password" type="password" name="password" class="input" required minlength="8">

                        <label class="label" for="modal-reg-password-confirm">Konfirmasi Password</label>
                        <input id="modal-reg-password-confirm" type="password" name="password_confirmation" class="input" required minlength="8">

                        <button type="submit" class="btn btn-primary" style="width:100%;margin-top:14px">Daftar</button>
                    </form>
                </div>
            </div>
        </div>

        <script>
            function openAuthModal(tab = 'login', message = null) {
                var modal = document.getElementById('auth-modal');
                if (!modal) return;
                if (message) {
                    var sub = document.getElementById('auth-modal-subtitle');
                    if (sub) sub.textContent = message;
                }
                switchAuthTab(tab);
                modal.classList.add('open');
                modal.setAttribute('aria-hidden', 'false');
                document.body.style.overflow = 'hidden';
            }

            function closeAuthModal() {
                var modal = document.getElementById('auth-modal');
                if (!modal) return;
                modal.classList.remove('open');
                modal.setAttribute('aria-hidden', 'true');
                document.body.style.overflow = '';
            }

            function switchAuthTab(tab) {
                var isLogin = tab !== 'register';
                document.getElementById('auth-panel-login').style.display = isLogin ? 'block' : 'none';
                document.getElementById('auth-panel-register').style.display = isLogin ? 'none' : 'block';
                document.getElementById('tab-btn-login').classList.toggle('active', isLogin);
                document.getElementById('tab-btn-register').classList.toggle('active', !isLogin);
            }

            document.getElementById('auth-modal')?.addEventListener('click', function (e) {
                if (e.target === this) closeAuthModal();
            });

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') closeAuthModal();
            });

            @if ($errors->any() && in_array(old('_auth_modal'), ['login', 'register'], true))
                document.addEventListener('DOMContentLoaded', function () {
                    openAuthModal('{{ old('_auth_modal') }}');
                });
            @endif
        </script>
    @endguest

    <style>
        /* Responsivitas Navbar & Search Bar Mobile */
        .mobile-nav-btn {
            display: none;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            border: 1px solid #E5E7EB;
            border-radius: 10px;
            background: #FFFFFF;
            color: var(--ink);
            cursor: pointer;
            padding: 0;
        }
        .mobile-drawer {
            display: none;
            background: #FFFFFF;
            border-top: 1px solid #F1F5F9;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.06);
        }
        .mobile-drawer.open {
            display: block;
        }
        .mobile-search-form {
            display: flex;
            align-items: center;
            gap: 8px;
            background: #F8F9FA;
            border: 1px solid #E5E7EB;
            border-radius: 12px;
            padding: 6px 8px 6px 12px;
        }
        .mobile-search-form input {
            flex: 1;
            min-width: 0;
            border: none;
            background: transparent;
            outline: none;
            font: inherit;
            font-size: 13.5px;
            color: var(--ink);
        }
        .mobile-drawer-inner {
            display: flex;
            flex-direction: column;
            gap: 4px;
            padding-top: 10px;
            padding-bottom: 14px;
        }
        .mobile-nav-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 700;
            color: var(--ink);
            text-decoration: none;
        }
        .mobile-nav-link .material-icons {
            font-size: 19px;
            color: var(--ink-mid);
        }
        .mobile-nav-link.active,
        .mobile-nav-link:hover {
            background: var(--pink-soft);
            color: var(--primary);
        }
        .mobile-nav-link.active .material-icons {
            color: var(--primary);
        }
        .mobile-drawer-divider {
            height: 1px;
            background: #E5E7EB;
            margin: 6px 0;
        }

        @media (max-width: 820px) {
            .nav-links,
            .nav-search,
            .desktop-auth-btn,
            .desktop-only-logout {
                display: none !important;
            }
            .mobile-nav-btn {
                display: inline-flex;
            }
            .site-nav .inner {
                justify-content: space-between;
            }
        }
        @media (min-width: 821px) {
            .mobile-drawer {
                display: none !important;
            }
        }

        .ds-footer {
            margin-top: 64px;
            background: #F8F9FA;
            border-top: 1px solid #E5E7EB;
            color: #52525B;
            padding: 48px 0 24px;
        }
        .ds-footer-grid {
            display: grid;
            grid-template-columns: 1.8fr 1fr 1fr 1fr;
            gap: 32px;
            padding-bottom: 36px;
        }
        .ds-footer-brand p {
            margin: 0;
            max-width: 280px;
            font-size: 13.5px;
            line-height: 1.6;
            color: #71717A;
        }
        .ds-footer-col {
            display: flex;
            flex-direction: column;
            gap: 9px;
        }
        .ds-footer-col h4 {
            margin: 0 0 6px;
            font-size: 11.5px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: #18181B;
        }
        .ds-footer-col a {
            font-size: 13.5px;
            color: #52525B;
            text-decoration: none;
            transition: color 0.15s ease;
        }
        .ds-footer-col a:hover {
            color: var(--primary);
        }
        .ds-footer-bottom {
            border-top: 1px solid #E5E7EB;
            padding-top: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
            font-size: 12.5px;
            color: #A1A1AA;
        }
        @media (max-width: 768px) {
            .ds-footer-grid {
                grid-template-columns: 1fr 1fr;
                gap: 24px;
            }
            .ds-footer-brand {
                grid-column: 1 / -1;
            }
        }
        .nav-badge {
            display: inline-block; min-width: 17px; padding: 1px 5px; margin-left: 4px;
            background: #E23A4E; color: #fff; font-size: 10px; font-weight: 800;
            border-radius: 99px; text-align: center; vertical-align: 1px; line-height: 1.5;
        }
        .auth-modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(20, 16, 28, 0.55);
            backdrop-filter: blur(4px);
            display: none;
            align-items: center;
            justify-content: center;
            padding: 16px;
            z-index: 9999;
        }
        .auth-modal-backdrop.open {
            display: flex;
        }
        .auth-modal-card {
            position: relative;
            width: 100%;
            max-width: 430px;
            max-height: 90vh;
            overflow-y: auto;
            background: #fff;
            border-radius: 22px;
            padding: 28px;
            box-shadow: 0 24px 60px rgba(0, 0, 0, .24);
            animation: authPop .18s ease-out;
        }
        @keyframes authPop {
            from { opacity: 0; transform: translateY(10px) scale(.97); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
        .auth-modal-close {
            position: absolute;
            top: 14px;
            right: 16px;
            width: 32px;
            height: 32px;
            border: none;
            border-radius: 50%;
            background: var(--pink-soft);
            color: var(--ink-mid);
            font-size: 20px;
            line-height: 1;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .auth-modal-close:hover {
            background: var(--primary);
            color: #fff;
        }
        .auth-modal-tabs {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 6px;
            background: var(--pink-soft);
            padding: 4px;
            border-radius: 12px;
            margin-bottom: 18px;
        }
        .auth-modal-tab {
            border: none;
            background: transparent;
            padding: 9px 12px;
            border-radius: 9px;
            font-family: inherit;
            font-size: 13.5px;
            font-weight: 700;
            color: var(--ink-mid);
            cursor: pointer;
            transition: all .15s ease;
        }
        .auth-modal-tab.active {
            background: #fff;
            color: var(--primary);
            box-shadow: 0 2px 8px rgba(0, 0, 0, .06);
        }
        @media (max-width: 1180px) {
            .nav-hide-compact { display: none; }
        }
        .crumb, .breadcrumb, .breadcrumbs { display: none !important; }
    </style>
@endif

@if (!request()->is('chat*'))
    <a href="{{ url('/chat') }}" id="floating-chat-btn" title="Chat Admin"
       style="position: fixed; bottom: 24px; right: 24px; z-index: 9999; width: 54px; height: 54px; border-radius: 50%; background: #e11d48; color: #ffffff; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 14px rgba(0,0,0,0.22); text-decoration: none; cursor: grab; touch-action: none; user-select: none;">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
            <path d="M20 2H4c-1.1 0-2 .9-2 2v18l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm0 14H5.17L4 17.17V4h16v12z"/>
        </svg>
    </a>

    <script>
        (function () {
            const btn = document.getElementById('floating-chat-btn');
            if (!btn) return;

            let isDragging = false, hasMoved = false;
            let startX, startY, startLeft, startTop;

            btn.addEventListener('pointerdown', (e) => {
                isDragging = true;
                hasMoved = false;
                const rect = btn.getBoundingClientRect();
                startX = e.clientX;
                startY = e.clientY;
                startLeft = rect.left;
                startTop = rect.top;
                btn.style.cursor = 'grabbing';
                btn.setPointerCapture(e.pointerId);
            });

            btn.addEventListener('pointermove', (e) => {
                if (!isDragging) return;
                const dx = e.clientX - startX;
                const dy = e.clientY - startY;

                if (Math.abs(dx) > 5 || Math.abs(dy) > 5) {
                    hasMoved = true;
                    const maxX = window.innerWidth - btn.offsetWidth - 8;
                    const maxY = window.innerHeight - btn.offsetHeight - 8;
                    const nextLeft = Math.min(Math.max(8, startLeft + dx), maxX);
                    const nextTop = Math.min(Math.max(8, startTop + dy), maxY);

                    btn.style.left = nextLeft + 'px';
                    btn.style.top = nextTop + 'px';
                    btn.style.right = 'auto';
                    btn.style.bottom = 'auto';
                }
            });

            btn.addEventListener('pointerup', (e) => {
                isDragging = false;
                btn.style.cursor = 'grab';
                btn.releasePointerCapture(e.pointerId);
            });

            btn.addEventListener('click', (e) => {
                if (hasMoved) e.preventDefault();
            });
        })();
    </script>
@endif

</body>
</html>