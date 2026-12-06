@extends('layouts.app')
@section('title', 'Trip Planner - Dolan Semarang')

@section('content')
    <div class="section-title" style="margin-bottom:20px">
        <div>
            <h1 style="font-size:1.8rem;margin:0 0 4px">Trip Planner</h1>
            <p style="color:var(--ink-mid);font-size:14px;margin:0">Susun jadwal perjalanan dan simpan riwayat kunjunganmu.</p>
        </div>
    </div>

    <div style="display:grid;grid-template-columns:1fr 1.6fr;gap:24px" class="planner-grid">
        <div style="display:flex;flex-direction:column;gap:16px;align-self:start">
            <div class="surface">
                <h3 style="margin:0 0 12px">Buat Rencana Trip</h3>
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
                            Trip dengan tanggal yang sudah lewat otomatis masuk ke Riwayat Perjalanan.
                        </small>
                    </div>
                    <div>
                        <label style="display:block;font-size:13px;font-weight:700;margin-bottom:4px">Catatan Singkat</label>
                        <textarea name="description" rows="3" placeholder="Contoh: Berangkat bareng teman naik motor"
                                  style="width:100%;padding:10px 12px;border:1px solid var(--line);border-radius:10px;font-family:inherit"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width:100%">+ Buat Jadwal Trip</button>
                </form>
            </div>

            <div class="surface" style="background:linear-gradient(135deg,#FFF5F7 0%,#FFFFFF 100%);border-color:#F4C2CC">
                <div style="display:flex;align-items:center;gap:8px;margin-bottom:10px">
                    <span class="material-icons" style="color:var(--primary);font-size:20px">history</span>
                    <h4 style="margin:0;font-size:15px">Ringkasan Perjalanan</h4>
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

        <div>
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px">
                <h3 style="margin:0;font-size:16.5px;display:flex;align-items:center;gap:6px">
                    <span class="material-icons" style="font-size:19px;color:var(--primary)">upcoming</span>
                    Rencana Trip Mendatang ({{ $upcomingTrips->count() }})
                </h3>
            </div>

            @forelse ($upcomingTrips as $trip)
                <div class="card" style="padding:18px;margin-bottom:14px;display:flex;justify-content:space-between;align-items:center;gap:14px;flex-wrap:wrap">
                    <div style="flex:1;min-width:220px">
                        <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin-bottom:4px">
                            <a href="{{ route('itineraries.show', $trip) }}" style="font-size:17px;font-weight:800;color:var(--ink);text-decoration:none">
                                {{ $trip->title }}
                            </a>
                            <span style="font-size:11px;font-weight:700;padding:2px 8px;border-radius:99px;background:#FEF3C7;color:#B45309">
                                {{ $trip->trip_date ? 'Terjadwal' : 'Fleksibel' }}
                            </span>
                        </div>
                        <div class="card-meta" style="display:flex;gap:14px;flex-wrap:wrap;font-size:13px">
                            <span>{{ $trip->trip_date ? $trip->trip_date->format('d M Y') : 'Tanggal fleksibel' }}</span>
                            <span>· {{ $trip->items->count() }} destinasi</span>
                            <span style="color:var(--primary-deep);font-weight:700">
                                · Est. Rp {{ number_format($trip->total_cost, 0, ',', '.') }}
                            </span>
                        </div>
                        @if ($trip->description)
                            <p style="font-size:13.5px;color:var(--ink-mid);margin:6px 0 0">{{ $trip->description }}</p>
                        @endif
                    </div>
                    <div style="display:flex;gap:6px;align-items:center">
                        <a href="{{ route('itineraries.show', $trip) }}" class="btn btn-primary" style="padding:8px 14px">Atur Jadwal</a>
                        <button type="button"
                                class="btn btn-ghost edit-trip-btn"
                                style="padding:8px;color:var(--ink-mid)"
                                title="Edit Trip"
                                data-url="{{ route('itineraries.update', $trip) }}"
                                data-title="{{ $trip->title }}"
                                data-date="{{ $trip->trip_date ? $trip->trip_date->format('Y-m-d') : '' }}"
                                data-description="{{ $trip->description ?? '' }}">
                            <span class="material-icons" style="font-size:18px">edit</span>
                        </button>
                        <form method="POST" action="{{ route('itineraries.destroy', $trip) }}" onsubmit="return confirm('Hapus rencana trip ini?')" style="margin:0">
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
                    <p style="margin-top:6px">Buat rencana perjalanan lewat formulir di samping.</p>
                </div>
            @endforelse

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
                                <a href="{{ route('itineraries.show', $trip) }}" style="font-size:16.5px;font-weight:800;color:var(--ink);text-decoration:none">
                                    {{ $trip->title }}
                                </a>
                                <span style="font-size:11px;font-weight:700;padding:2px 9px;border-radius:99px;background:#DCFCE7;color:#15803D">
                                    Selesai
                                </span>
                            </div>
                            <div class="card-meta" style="display:flex;gap:14px;flex-wrap:wrap;font-size:13px">
                                <span>{{ $trip->trip_date->format('d M Y') }}</span>
                                <span>· {{ $trip->items->count() }} destinasi</span>
                                <span style="font-weight:700">
                                    · Total Rp {{ number_format($trip->total_cost, 0, ',', '.') }}
                                </span>
                            </div>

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

                        <div style="display:flex;gap:6px;align-items:center">
                            <a href="{{ route('itineraries.show', $trip) }}" class="btn btn-ghost" style="padding:8px 12px;border:1px solid var(--line);background:#fff">
                                Lihat Detail
                            </a>
                            <button type="button"
                                    class="btn btn-ghost edit-trip-btn"
                                    style="padding:8px;color:var(--ink-mid)"
                                    title="Edit Trip"
                                    data-url="{{ route('itineraries.update', $trip) }}"
                                    data-title="{{ $trip->title }}"
                                    data-date="{{ $trip->trip_date ? $trip->trip_date->format('Y-m-d') : '' }}"
                                    data-description="{{ $trip->description ?? '' }}">
                                <span class="material-icons" style="font-size:18px">edit</span>
                            </button>
                            <form method="POST" action="{{ route('itineraries.destroy', $trip) }}" onsubmit="return confirm('Hapus riwayat perjalanan ini?')" style="margin:0">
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
                        Belum ada riwayat perjalanan.
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Modal Edit Trip --}}
    <div id="edit-trip-modal" class="edit-modal-backdrop" aria-hidden="true" role="dialog" aria-modal="true">
        <div class="edit-modal-card">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px">
                <h3 style="margin:0;font-size:17px">Edit Rencana Trip</h3>
                <button type="button" id="close-edit-trip" class="btn btn-ghost" style="padding:4px 8px;font-size:20px;line-height:1">&times;</button>
            </div>
            <form id="edit-trip-form" method="POST" action="" style="display:flex;flex-direction:column;gap:12px">
                @csrf
                @method('PUT')
                <div>
                    <label style="display:block;font-size:13px;font-weight:700;margin-bottom:4px">Nama Rencana Trip *</label>
                    <input type="text" name="title" id="edit-trip-title" required maxlength="150"
                           style="width:100%;padding:10px 12px;border:1px solid var(--line);border-radius:10px;font-family:inherit">
                </div>
                <div>
                    <label style="display:block;font-size:13px;font-weight:700;margin-bottom:4px">Tanggal Berangkat</label>
                    <input type="date" name="trip_date" id="edit-trip-date"
                           style="width:100%;padding:10px 12px;border:1px solid var(--line);border-radius:10px;font-family:inherit">
                </div>
                <div>
                    <label style="display:block;font-size:13px;font-weight:700;margin-bottom:4px">Catatan Singkat</label>
                    <textarea name="description" id="edit-trip-description" rows="3" maxlength="500"
                              style="width:100%;padding:10px 12px;border:1px solid var(--line);border-radius:10px;font-family:inherit"></textarea>
                </div>
                <div style="display:flex;gap:8px;justify-content:flex-end;margin-top:6px">
                    <button type="button" id="cancel-edit-trip" class="btn btn-ghost">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <style>
        .edit-modal-backdrop {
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
        .edit-modal-backdrop.open {
            display: flex;
        }
        .edit-modal-card {
            width: 100%;
            max-width: 440px;
            background: #fff;
            border-radius: 18px;
            padding: 22px 24px;
            box-shadow: 0 24px 60px rgba(0, 0, 0, .24);
        }
        @media (max-width: 850px) {
            .planner-grid { grid-template-columns: 1fr !important; }
        }
    </style>

    <script>
        (function () {
            const modal = document.getElementById('edit-trip-modal');
            const form = document.getElementById('edit-trip-form');
            const titleInput = document.getElementById('edit-trip-title');
            const dateInput = document.getElementById('edit-trip-date');
            const descInput = document.getElementById('edit-trip-description');

            function closeModal() {
                modal.classList.remove('open');
                modal.setAttribute('aria-hidden', 'true');
            }

            document.querySelectorAll('.edit-trip-btn').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    form.action = this.dataset.url;
                    titleInput.value = this.dataset.title;
                    dateInput.value = this.dataset.date;
                    descInput.value = this.dataset.description;
                    modal.classList.add('open');
                    modal.setAttribute('aria-hidden', 'false');
                });
            });

            document.getElementById('close-edit-trip')?.addEventListener('click', closeModal);
            document.getElementById('cancel-edit-trip')?.addEventListener('click', closeModal);
            modal?.addEventListener('click', function (e) {
                if (e.target === modal) closeModal();
            });
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') closeModal();
            });
        })();
    </script>
@endsection