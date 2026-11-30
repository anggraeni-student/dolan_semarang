@extends('layouts.app')
@section('title', 'Trip Planner — Rencana & Riwayat Perjalanan')

@section('content')
    <div class="crumb">
        <a href="{{ route('home') }}">Home</a> / Trip Planner
    </div>

    <div class="section-title" style="margin-bottom:20px">
        <div>
            <h1 style="font-size:1.8rem">Trip Planner Semarang</h1>
            <p style="color:var(--ink-mid);font-size:14px">Susun jadwal liburanmu dan pantau riwayat perjalanan yang sudah terlaksana.</p>
        </div>
    </div>

    <div style="display:grid;grid-template-columns:1fr 1.6fr;gap:24px" class="planner-grid">
        {{-- Kolom Kiri: Form Buat Trip Baru + Ringkasan Riwayat --}}
        <div style="display:flex;flex-direction:column;gap:16px;align-self:start">
            <div class="surface">
                <h3 style="margin-bottom:12px">Buat Rencana Trip Baru</h3>
                <form method="POST" action="{{ route('itineraries.store') }}" style="display:flex;flex-direction:column;gap:12px">
                    @csrf
                    <div>
                        <label style="display:block;font-size:13px;font-weight:700;margin-bottom:4px">Nama Rencana Trip *</label>
                        <input type="text" name="title" required placeholder="Contoh: Kuliner Seharian di Kota Lama"
                               style="width:100%;padding:10px 12px;border:1px solid var(--line);border-radius:10px;font-family:inherit">
                    </div>
                    <div>
                        <label style="display:block;font-size:13px;font-weight:700;margin-bottom:4px">Tanggal Berangkat</label>
                        <input type="date" name="trip_date"
                               style="width:100%;padding:10px 12px;border:1px solid var(--line);border-radius:10px;font-family:inherit">
                        <small style="color:var(--ink-mid);font-size:11.5px;display:block;margin-top:4px">
                            *Trip dengan tanggal yang sudah lewat otomatis masuk ke Riwayat Perjalanan.
                        </small>
                    </div>
                    <div>
                        <label style="display:block;font-size:13px;font-weight:700;margin-bottom:4px">Catatan Singkat</label>
                        <textarea name="description" rows="3" placeholder="Misal: Berangkat bareng teman kampus naik motor"
                                  style="width:100%;padding:10px 12px;border:1px solid var(--line);border-radius:10px;font-family:inherit"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width:100%">+ Buat Jadwal Trip</button>
                </form>
            </div>

            {{-- Kartu Ringkasan Jejak Dolan --}}
            <div class="surface" style="background:linear-gradient(135deg,#FFF5F7 0%,#FFFFFF 100%);border-color:#F4C2CC">
                <div style="display:flex;align-items:center;gap:8px;margin-bottom:10px">
                    <span class="material-icons" style="color:var(--primary);font-size:20px">history</span>
                    <h4 style="margin:0;font-size:15px">Jejak Dolan Kamu</h4>
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px">
                    <div style="background:#fff;padding:10px 12px;border-radius:10px;border:1px solid var(--line)">
                        <div style="font-size:20px;font-weight:800;color:var(--primary)">{{ $historyTrips->count() }}</div>
                        <div style="font-size:12px;color:var(--ink-mid)">Trip Selesai</div>
                    </div>
                    <div style="background:#fff;padding:10px 12px;border-radius:10px;border:1px solid var(--line)">
                        <div style="font-size:20px;font-weight:800;color:var(--ink)">{{ $visitedDestinationsCount }}</div>
                        <div style="font-size:12px;color:var(--ink-mid)">Destinasi Dikunjungi</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Rencana Mendatang & Riwayat Trip --}}
        <div>
            {{-- BAGIAN 1: Rencana Mendatang --}}
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px">
                <h3 style="margin:0;font-size:16.5px;display:flex;align-items:center;gap:6px">
                    <span class="material-icons" style="font-size:19px;color:var(--primary)">upcoming</span>
                    Rencana Trip Mendatang ({{ $upcomingTrips->count() }})
                </h3>
            </div>

            @forelse ($upcomingTrips as $trip)
                <div class="card" style="padding:18px;margin-bottom:14px;display:flex;justify-content:space-between;align-items:center;gap:14px;flex-wrap:wrap">
                    <div>
                        <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin-bottom:4px">
                            <a href="{{ route('itineraries.show', $trip) }}" style="font-size:17px;font-weight:800">
                                {{ $trip->title }}
                            </a>
                            <span style="font-size:11px;font-weight:700;padding:2px 8px;border-radius:99px;background:#FEF3C7;color:#B45309">
                                {{ $trip->trip_date ? 'Terjadwal' : 'Fleksibel' }}
                            </span>
                        </div>
                        <div class="card-meta" style="display:flex;gap:14px;flex-wrap:wrap;font-size:13px">
                            <span>📅 {{ $trip->trip_date ? $trip->trip_date->format('d M Y') : 'Tanggal fleksibel' }}</span>
                            <span>📍 {{ $trip->items->count() }} destinasi</span>
                            <span style="color:var(--primary-deep);font-weight:700">
                                💰 Est. Rp {{ number_format($trip->total_cost, 0, ',', '.') }}
                            </span>
                        </div>
                        @if ($trip->description)
                            <p style="font-size:13.5px;color:var(--ink-mid);margin-top:6px">{{ $trip->description }}</p>
                        @endif
                    </div>
                    <div style="display:flex;gap:8px;align-items:center">
                        <a href="{{ route('itineraries.show', $trip) }}" class="btn btn-primary" style="padding:8px 14px">Atur Jadwal</a>
                        <form method="POST" action="{{ route('itineraries.destroy', $trip) }}" onsubmit="return confirm('Hapus rencana trip ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-ghost" style="color:#dc2626;padding:8px" title="Hapus">
                                <span class="material-icons" style="font-size:18px">delete_outline</span>
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="empty-state" style="margin-bottom:24px">
                    <span class="material-icons" style="font-size:38px;color:var(--primary);display:block;margin-bottom:8px">event_note</span>
                    <strong>Belum ada rencana trip mendatang.</strong>
                    <p style="margin-top:6px">Mulai buat rencana liburanmu lewat formulir di samping!</p>
                </div>
            @endforelse

            {{-- BAGIAN 2: History / Riwayat Perjalanan --}}
            <div style="margin-top:28px;padding-top:20px;border-top:1px dashed var(--line)">
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px">
                    <h3 style="margin:0;font-size:16.5px;display:flex;align-items:center;gap:6px">
                        <span class="material-icons" style="font-size:19px;color:#15803D">check_circle</span>
                        Riwayat Perjalanan ({{ $historyTrips->count() }})
                    </h3>
                </div>

                @forelse ($historyTrips as $trip)
                    <div class="card" style="padding:18px;margin-bottom:14px;background:#FAFAFA;border-color:#E5E7EB;display:flex;justify-content:space-between;align-items:center;gap:14px;flex-wrap:wrap">
                        <div style="flex:1;min-width:220px">
                            <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin-bottom:4px">
                                <a href="{{ route('itineraries.show', $trip) }}" style="font-size:16.5px;font-weight:800;color:var(--ink)">
                                    {{ $trip->title }}
                                </a>
                                <span style="font-size:11px;font-weight:700;padding:2px 9px;border-radius:99px;background:#DCFCE7;color:#15803D">
                                    ✓ Selesai
                                </span>
                            </div>
                            <div class="card-meta" style="display:flex;gap:14px;flex-wrap:wrap;font-size:13px">
                                <span>📅 {{ $trip->trip_date->format('d M Y') }}</span>
                                <span>📍 {{ $trip->items->count() }} destinasi dikunjungi</span>
                                <span style="font-weight:700">
                                    💰 Total Rp {{ number_format($trip->total_cost, 0, ',', '.') }}
                                </span>
                            </div>

                            {{-- Chip daftar destinasi yang pernah dikunjungi di trip ini --}}
                            @if ($trip->items->isNotEmpty())
                                <div style="display:flex;gap:6px;flex-wrap:wrap;margin-top:8px">
                                    @foreach ($trip->items as $item)
                                        @if ($item->destination)
                                            <a href="{{ route('destinations.show', $item->destination->slug) }}"
                                               style="font-size:11.5px;background:#fff;border:1px solid var(--line);padding:3px 9px;border-radius:99px;color:var(--ink-mid);text-decoration:none">
                                                {{ $item->destination->name }}
                                            </a>
                                        @endif
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        <div style="display:flex;gap:8px;align-items:center">
                            <a href="{{ route('itineraries.show', $trip) }}" class="btn btn-ghost" style="padding:8px 12px;border:1px solid var(--line);background:#fff">
                                Lihat Detail
                            </a>
                            <form method="POST" action="{{ route('itineraries.destroy', $trip) }}" onsubmit="return confirm('Hapus riwayat perjalanan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-ghost" style="color:#dc2626;padding:8px" title="Hapus Riwayat">
                                    <span class="material-icons" style="font-size:18px">delete_outline</span>
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="surface" style="text-align:center;padding:24px;color:var(--ink-mid);font-size:13.5px">
                        Belum ada riwayat perjalanan. Trip yang tanggal berangkatnya sudah lewat akan otomatis tersimpan di sini sebagai jejak perjalananmu!
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <style>
        @media (max-width: 850px) {
            .planner-grid { grid-template-columns: 1fr !important; }
        }
    </style>
@endsection