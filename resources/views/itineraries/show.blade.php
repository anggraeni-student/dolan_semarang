@extends('layouts.app')
@section('title', $itinerary->title . ' - Trip Planner')

@section('content')
    <div style="margin-bottom:14px;display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap">
        <a href="{{ route('itineraries.index') }}" class="btn btn-ghost" style="padding:7px 12px;border:1px solid var(--line);display:inline-flex;align-items:center;gap:6px;font-size:13px;font-weight:700">
            <span class="material-icons" style="font-size:16px">arrow_back</span>
            Kembali ke Daftar Trip
        </a>
        <span style="font-size:12.5px;color:var(--ink-soft);display:inline-flex;align-items:center;gap:5px">
            <span class="material-icons" style="font-size:15px;color:#16a34a">check_circle</span>
            Perubahan tersimpan otomatis
        </span>
    </div>

    <div class="surface" style="margin-bottom:24px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:14px">
        <div>
            <h1 style="font-size:1.75rem;margin:0 0 6px">{{ $itinerary->title }}</h1>
            <div class="card-meta" style="display:flex;gap:16px;flex-wrap:wrap;align-items:center">
                <span style="display:inline-flex;align-items:center;gap:5px">
                    <span class="material-icons" style="font-size:15px;color:var(--primary)">calendar_today</span>
                    {{ $itinerary->trip_date ? $itinerary->trip_date->format('d M Y') : 'Tanggal fleksibel' }}
                </span>
                <span style="display:inline-flex;align-items:center;gap:5px">
                    <span class="material-icons" style="font-size:15px;color:var(--primary)">place</span>
                    {{ $itinerary->items->count() }} Destinasi
                </span>
            </div>
            @if ($itinerary->description)
                <p style="color:var(--ink-mid);font-size:14px;margin:8px 0 0">{{ $itinerary->description }}</p>
            @endif
        </div>
        <div style="background:#fff;padding:14px 18px;border-radius:14px;border:1px solid var(--line);text-align:right">
            <div style="font-size:11.5px;color:var(--ink-soft);font-weight:700;letter-spacing:.4px">TOTAL ESTIMASI BIAYA</div>
            <div style="font-size:1.45rem;font-weight:800;color:var(--primary)">
                Rp {{ number_format($itinerary->total_cost, 0, ',', '.') }}
            </div>
        </div>
    </div>

    <div style="display:grid;grid-template-columns:1fr 1.6fr;gap:24px" class="trip-detail-grid">
        <div class="card" style="padding:18px 20px;align-self:start">
            <h3 style="margin:0 0 14px;font-size:16px">Tambah Destinasi ke Jadwal</h3>
            <form method="POST" action="{{ route('itineraries.items.store', $itinerary) }}" style="display:flex;flex-direction:column;gap:12px">
                @csrf
                <div>
                    <label style="display:block;font-size:13px;font-weight:700;margin-bottom:4px">Pilih Destinasi *</label>
                    <select name="destination_id" required style="width:100%;padding:10px;border:1px solid var(--line);border-radius:10px;font-family:inherit;background:#fff">
                        <option value="">Pilih tempat...</option>
                        @if ($wishlistedDestinations->isNotEmpty())
                            <optgroup label="Dari Wishlist">
                                @foreach ($wishlistedDestinations as $dest)
                                    <option value="{{ $dest->id }}">{{ $dest->name }} (HTM: Rp {{ number_format($dest->htm, 0, ',', '.') }})</option>
                                @endforeach
                            </optgroup>
                        @endif
                        <optgroup label="Semua Destinasi">
                            @foreach ($allDestinations as $dest)
                                <option value="{{ $dest->id }}">{{ $dest->name }} (HTM: Rp {{ number_format($dest->htm, 0, ',', '.') }})</option>
                            @endforeach
                        </optgroup>
                    </select>
                </div>
                <div>
                    <label style="display:block;font-size:13px;font-weight:700;margin-bottom:4px">Jam Kunjungan</label>
                    <input type="time" name="visit_time"
                           style="width:100%;padding:10px;border:1px solid var(--line);border-radius:10px;font-family:inherit">
                </div>
                <div>
                    <label style="display:block;font-size:13px;font-weight:700;margin-bottom:4px">Estimasi Biaya Tambahan (Rp)</label>
                    <input type="number" name="estimated_cost" min="0" step="1000" placeholder="0 (makan, parkir, dll.)"
                           style="width:100%;padding:10px;border:1px solid var(--line);border-radius:10px;font-family:inherit">
                </div>
                <div>
                    <label style="display:block;font-size:13px;font-weight:700;margin-bottom:4px">Catatan</label>
                    <input type="text" name="notes" placeholder="Contoh: Makan siang di sekitar sini"
                           style="width:100%;padding:10px;border:1px solid var(--line);border-radius:10px;font-family:inherit">
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%;margin-top:4px">Masukkan ke Rundown</button>
            </form>
        </div>

        <div>
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;gap:10px">
                <h3 style="margin:0;font-size:16px">Rundown Perjalanan</h3>
                @if ($itinerary->items->isNotEmpty())
                    <a href="{{ route('itineraries.index') }}" class="btn btn-primary" style="padding:7px 14px;font-size:12.5px">
                        Selesai
                    </a>
                @endif
            </div>

            @forelse ($itinerary->items as $item)
                <div class="card" style="padding:16px;margin-bottom:12px;display:flex;justify-content:space-between;align-items:flex-start;gap:12px">
                    <div style="display:flex;gap:14px;align-items:flex-start">
                        <div style="background:var(--primary);color:#fff;font-weight:800;font-size:13px;padding:6px 10px;border-radius:8px;min-width:64px;text-align:center">
                            {{ $item->visit_time ? \Carbon\Carbon::parse($item->visit_time)->format('H:i') : 'Bebas' }}
                        </div>
                        <div>
                            <a href="{{ route('destinations.show', $item->destination->slug) }}" style="font-weight:800;font-size:15.5px;color:var(--ink);text-decoration:none">
                                {{ $item->destination->name }}
                            </a>
                            <div class="card-meta" style="font-size:13px;margin-top:3px">
                                {{ $item->destination->location }} ·
                                HTM: <strong>{{ $item->destination->htm > 0 ? 'Rp ' . number_format($item->destination->htm, 0, ',', '.') : 'Gratis' }}</strong>
                                @if ($item->estimated_cost > 0)
                                    + Biaya lain: <strong>Rp {{ number_format($item->estimated_cost, 0, ',', '.') }}</strong>
                                @endif
                            </div>
                            @if ($item->notes)
                                <div style="margin-top:6px;font-size:13px;background:var(--surface);padding:6px 10px;border-radius:8px;color:var(--ink-mid)">
                                    {{ $item->notes }}
                                </div>
                            @endif
                        </div>
                    </div>
                    <form method="POST" action="{{ route('itineraries.items.destroy', [$itinerary, $item]) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-ghost" style="color:#dc2626;padding:6px" title="Hapus dari rundown">
                            <span class="material-icons" style="font-size:18px">close</span>
                        </button>
                    </form>
                </div>
            @empty
                <div class="empty-state">
                    <strong>Rundown masih kosong.</strong>
                    <p style="margin-top:6px">Pilih destinasi di sebelah kiri untuk mulai menyusun jadwal.</p>
                </div>
            @endforelse
        </div>
    </div>

    <style>
        @media (max-width: 850px) {
            .trip-detail-grid { grid-template-columns: 1fr !important; }
        }
    </style>
@endsection