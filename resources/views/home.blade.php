@extends('layouts.app')
@section('title', 'Review & Rekomendasi Tempat Asyik di Semarang')

@section('content')

    {{-- HERO ringkas + aksi cepat langsung --}}
    <div style="display:flex;align-items:flex-end;justify-content:space-between;gap:16px;flex-wrap:wrap;margin-bottom:14px">
        <div>
            <h1 style="margin-bottom:6px">Dolan ke Mana <span style="color:var(--primary)">Hari Ini?</span></h1>
            <p style="color:var(--ink-mid);max-width:580px;margin:0">
                Review jujur dari warga — temukan tempat asyik di Kota Semarang, baca pengalaman asli, lalu bagikan rekomendasimu.
            </p>
        </div>
        <div style="display:flex;gap:10px;flex-wrap:wrap">
            <a href="{{ route('reviews.all') }}" class="btn btn-outline" style="display:inline-flex;align-items:center;gap:6px">
                <span class="material-icons" style="font-size:17px">rate_review</span> Baca Review
            </a>
            @auth
                <a href="{{ route('destinations.create') }}" class="btn btn-primary" style="display:inline-flex;align-items:center;gap:6px">
                    <span class="material-icons" style="font-size:17px">add_location_alt</span> Tambah Tempat Baru
                </a>
            @else
                <button type="button"
                        class="btn btn-primary"
                        style="display:inline-flex;align-items:center;gap:6px;cursor:pointer"
                        onclick="openAuthModal('login', 'Gabung komunitas Dolan Semarang dulu untuk menambahkan tempat baru dan membagikan review jujurmu.')">
                    <span class="material-icons" style="font-size:17px">add_location_alt</span> Tambah Tempat Baru
                </button>
            @endauth
        </div>
    </div>

    {{-- Rekomendasi personal (kalau user punya minat) --}}
    @if ($forYou && $forYou->isNotEmpty())
        <div class="section" style="margin-top:20px">
            <div class="section-title">
                <h2>Sesuai Minatmu</h2>
                <a class="see-all" href="{{ route('destinations.index') }}">Lihat semua ›</a>
            </div>
            <div class="grid-cards">
                @foreach ($forYou as $destination)
                    <x-destination-card :destination="$destination" />
                @endforeach
            </div>
        </div>
    @endif

    {{-- Grid utama dengan filter Kota Semarang vs Sekitar Semarang --}}
    <div class="section" id="destinasi-utama">
        <div class="section-title" style="flex-wrap:wrap;gap:12px">
            <div>
                <h2 style="margin-bottom:2px">
                    @if ($activeWilayah === 'sekitar')
                        Sekitar Semarang
                    @elseif ($activeWilayah === 'semua')
                        Semua Tempat Populer
                    @else
                        Tempat Populer di Semarang
                    @endif
                </h2>
                <p style="margin:0;font-size:13.5px;color:var(--ink-soft)">
                    @if ($activeWilayah === 'sekitar')
                        Destinasi terdekat di luar Kota Semarang (Bandungan, Demak, Ambarawa, Salatiga, & sekitarnya).
                    @elseif ($activeWilayah === 'semua')
                        Gabungan destinasi di dalam Kota Semarang dan wilayah terdekat sekitarnya.
                    @else
                        Fokus pilihan terbaik di dalam Kota Semarang. Mau cari yang agak ke luar kota? Pilih tab Sekitar Semarang.
                    @endif
                </p>
            </div>
            <a class="see-all" href="{{ route('destinations.index') }}">Lihat semua ›</a>
        </div>

        {{-- Filter Tab Wilayah --}}
        <div class="wilayah-tabs">
            <a href="{{ route('home', ['wilayah' => 'semarang']) }}#destinasi-utama"
               class="wilayah-tab {{ $activeWilayah === 'semarang' ? 'active' : '' }}">
                <span class="material-icons" style="font-size:16px">location_city</span>
                Kota Semarang
                <span class="wilayah-count">{{ $countSemarang }}</span>
            </a>
            <a href="{{ route('home', ['wilayah' => 'sekitar']) }}#destinasi-utama"
               class="wilayah-tab {{ $activeWilayah === 'sekitar' ? 'active' : '' }}">
                <span class="material-icons" style="font-size:16px">explore</span>
                Sekitar Semarang
                <span class="wilayah-count">{{ $countSekitar }}</span>
            </a>
            <a href="{{ route('home', ['wilayah' => 'semua']) }}#destinasi-utama"
               class="wilayah-tab {{ $activeWilayah === 'semua' ? 'active' : '' }}">
                <span class="material-icons" style="font-size:16px">public</span>
                Semua Wilayah
                <span class="wilayah-count">{{ $countSemua }}</span>
            </a>
        </div>

        @if ($destinations->isEmpty())
            <div class="surface" style="text-align:center;padding:32px">
                <p style="margin:0 0 12px;color:var(--ink-mid)">Belum ada destinasi yang cocok untuk wilayah ini.</p>
                <a href="{{ route('home', ['wilayah' => 'semua']) }}" class="btn btn-outline">Tampilkan Semua Wilayah</a>
            </div>
        @else
            <div class="grid-cards">
                @foreach ($destinations as $destination)
                    <x-destination-card :destination="$destination" />
                @endforeach
            </div>
        @endif
    </div>

    {{-- Panduan editor + komunitas --}}
    <div style="display:grid;grid-template-columns:1.6fr 1fr;gap:24px" class="two-col">
        <div class="section" style="margin-top:36px">
            <div class="section-title">
                <h2>Panduan Editor</h2>
                <a class="see-all" href="{{ route('articles.index') }}">Lihat semua ›</a>
            </div>
            @foreach ($articles as $article)
                <a href="{{ route('articles.show', $article->slug) }}" class="card card-link" style="display:flex;gap:14px;padding:12px;margin-bottom:12px;align-items:center">
                    <img src="{{ asset($article->cover_image) }}" alt="{{ $article->title }}" style="width:96px;height:72px;object-fit:cover;border-radius:10px;flex-shrink:0" loading="lazy">
                    <div>
                        <span class="tag" style="background:var(--pink-soft)">{{ $article->tag }}</span>
                        <div style="font-weight:800;font-size:14.5px;margin-top:6px">{{ $article->title }}</div>
                        <div class="card-meta">{{ $article->read_minutes }} menit baca · ★ disukai {{ number_format($article->likes) }}</div>
                    </div>
                </a>
            @endforeach
        </div>

        <div class="section" style="margin-top:36px">
            <div class="section-title">
                <h2>Komunitas Teraktif</h2>
            </div>
            <div class="surface">
                @foreach ($topUsers as $i => $u)
                    <div style="display:flex;align-items:center;gap:12px;padding:10px 0;{{ $i < count($topUsers) - 1 ? 'border-bottom:1px solid var(--pink-line)' : '' }}">
                        <span class="avatar">{{ $u->avatar_initials ?: strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $u->name), 0, 2)) }}</span>
                        <div style="min-width:0">
                            <a href="{{ route('profiles.show', $u->username) }}" style="font-weight:700;color:var(--ink)">{{ $u->name }}</a>
                            <div class="card-meta">{{ $u->reviews_count }} review</div>
                        </div>
                        @if ($i === 0)
                            <span class="badge-lime" style="margin-left:auto">Legenda Dolan</span>
                        @endif
                    </div>
                @endforeach
                <div style="margin-top:16px;display:flex;gap:10px;flex-wrap:wrap">
                    @auth
                        <a href="{{ route('destinations.create') }}" class="btn btn-primary">+ Tambah Tempat</a>
                    @else
                        <button type="button"
                                class="btn btn-primary"
                                style="cursor:pointer"
                                onclick="openAuthModal('login', 'Masuk atau daftar akun dulu untuk menambah tempat baru dan berkontribusi di komunitas.')">
                            + Tambah Tempat
                        </button>
                    @endauth
                    <a href="{{ route('reviews.all') }}" class="btn btn-outline">Jelajah Review</a>
                    <a href="{{ route('community.index') }}" class="btn btn-outline">Lihat Komunitas</a>
                </div>
            </div>
        </div>
    </div>

    {{-- CTA peta --}}
    <div class="surface" style="margin-top:40px;display:flex;align-items:center;gap:20px;flex-wrap:wrap">
        <span class="material-icons" style="font-size:44px;color:var(--primary)">map</span>
        <div style="flex:1;min-width:220px">
            <h3 style="margin-bottom:4px">Cari tempat lewat peta?</h3>
            <p style="margin:0;color:var(--ink-mid);font-size:14px">Lihat sebaran tempat dari Kota Lama sampai Bandungan dalam satu layar.</p>
        </div>
        <a href="{{ route('map.index') }}" class="btn btn-primary">Buka Peta Dolan</a>
    </div>

    <style>
        .wilayah-tabs {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin: 14px 0 20px;
        }
        .wilayah-tab {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 9px 15px;
            border-radius: 999px;
            border: 1.5px solid var(--pink-line);
            background: #fff;
            color: var(--ink-mid);
            font-size: 13.5px;
            font-weight: 700;
            text-decoration: none;
            transition: all .15s ease;
        }
        .wilayah-tab:hover {
            border-color: var(--primary);
            color: var(--primary);
        }
        .wilayah-tab.active {
            background: var(--primary);
            border-color: var(--primary);
            color: #fff;
        }
        .wilayah-count {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 22px;
            height: 20px;
            padding: 0 6px;
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 800;
            background: var(--pink-soft);
            color: var(--primary);
        }
        .wilayah-tab.active .wilayah-count {
            background: rgba(255, 255, 255, .22);
            color: #fff;
        }
        @media (max-width: 900px) {
            .two-col { grid-template-columns: 1fr !important; }
        }
    </style>
@endsection