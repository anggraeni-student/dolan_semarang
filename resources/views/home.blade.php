@extends('layouts.app')
@section('title', 'Dolan Semarang')

@section('content')

    {{-- Header ringkas: baca review + tambah tempat --}}
    <div class="home-head">
        <div>
            <h1>Dolan ke Mana <span style="color:var(--primary)">Hari Ini?</span></h1>
            <p>Cek review tempat di Semarang atau tambahkan tempat yang kamu tahu.</p>
        </div>
        <div style="display:flex;gap:10px;flex-wrap:wrap">
            <a href="{{ route('reviews.all') }}" class="btn btn-outline">Baca Review</a>
            @auth
                <a href="{{ route('destinations.create') }}" class="btn btn-primary">+ Tambah Tempat</a>
            @else
                <button type="button"
                        class="btn btn-primary"
                        style="cursor:pointer"
                        onclick="openAuthModal('login', 'Masuk dulu untuk menambah tempat baru.')">
                    + Tambah Tempat
                </button>
            @endauth
        </div>
    </div>

    {{-- Rekomendasi sesuai minat --}}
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

    {{-- Daftar tempat utama --}}
    <div class="section" id="destinasi-utama">
        <div class="section-title" style="flex-wrap:wrap;gap:12px">
            <h2 style="margin:0">
                @if ($activeWilayah === 'sekitar')
                    Sekitar Semarang
                @elseif ($activeWilayah === 'semua')
                    Semua Tempat
                @else
                    Tempat di Semarang
                @endif
            </h2>
            <a class="see-all" href="{{ route('destinations.index') }}">Semua tempat ›</a>
        </div>

        <div class="wilayah-tabs">
            <a href="{{ route('home', ['wilayah' => 'semarang']) }}#destinasi-utama"
               class="wilayah-tab {{ $activeWilayah === 'semarang' ? 'active' : '' }}">
                Kota Semarang
                <span class="wilayah-count">{{ $countSemarang }}</span>
            </a>
            <a href="{{ route('home', ['wilayah' => 'sekitar']) }}#destinasi-utama"
               class="wilayah-tab {{ $activeWilayah === 'sekitar' ? 'active' : '' }}">
                Sekitar Semarang
                <span class="wilayah-count">{{ $countSekitar }}</span>
            </a>
            <a href="{{ route('home', ['wilayah' => 'semua']) }}#destinasi-utama"
               class="wilayah-tab {{ $activeWilayah === 'semua' ? 'active' : '' }}">
                Semua
                <span class="wilayah-count">{{ $countSemua }}</span>
            </a>
        </div>

        @if ($destinations->isEmpty())
            <div class="surface" style="text-align:center;padding:28px">
                <p style="margin:0 0 12px;color:var(--ink-mid)">Belum ada tempat di wilayah ini.</p>
                <a href="{{ route('home', ['wilayah' => 'semua']) }}" class="btn btn-outline">Tampilkan Semua</a>
            </div>
        @else
            <div class="grid-cards">
                @foreach ($destinations as $destination)
                    <x-destination-card :destination="$destination" />
                @endforeach
            </div>
        @endif
    </div>

    <style>
        .home-head {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
            padding: 18px 22px;
            border-radius: 16px;
            border: 1.5px solid var(--pink-line);
            background: #fff;
        }
        .home-head h1 {
            margin: 0 0 4px;
            font-size: 1.85rem;
        }
        .home-head p {
            margin: 0;
            color: var(--ink-mid);
            font-size: 14px;
        }
        .wilayah-tabs {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            margin: 12px 0 18px;
        }
        .wilayah-tab {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 14px;
            border-radius: 999px;
            border: 1.5px solid var(--pink-line);
            background: #fff;
            color: var(--ink-mid);
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
        }
        .wilayah-tab.active {
            background: var(--primary);
            border-color: var(--primary);
            color: #fff;
        }
        .wilayah-count {
            min-width: 20px;
            height: 20px;
            padding: 0 6px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: var(--pink-soft);
            color: var(--primary);
        }
        .wilayah-tab.active .wilayah-count {
            background: rgba(255, 255, 255, .22);
            color: #fff;
        }
    </style>
@endsection