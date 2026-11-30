{{-- Kartu review komunitas --}}
<div class="card" style="padding:16px;margin-bottom:14px">
    <div style="display:flex;align-items:center;gap:10px;margin-bottom:8px;flex-wrap:wrap">
        <a href="{{ route('profiles.show', $review->user->username) }}" class="avatar" style="width:34px;height:34px;font-size:12px" title="Lihat profil {{ $review->user->name }}">
            {{ $review->user->avatar_initials }}
        </a>
        <div>
            <div style="font-weight:700;font-size:13.5px">
                <a href="{{ route('profiles.show', $review->user->username) }}" style="color:var(--ink)">{{ $review->user->name }}</a>
                <x-admin-badge :user="$review->user" />
                @if ($review->user->badge['name'] === 'Legenda Dolan')
                    <span class="badge-lime" style="margin-left:6px">{{ $review->user->badge['name'] }}</span>
                @endif
            </div>
        </div>
        <div style="margin-left:auto;display:flex;align-items:center;gap:8px">
            <span class="stars">@for ($i = 1; $i <= 5; $i++)@if ($i <= round($review->score))★@else<span class="off">★</span>@endif @endfor</span>
            <span class="card-meta">{{ $review->visited_at?->translatedFormat('M Y') ?? $review->created_at->translatedFormat('M Y') }}</span>
        </div>
    </div>

    {{-- Info Praktis: Parkir & Akses --}}
    @if ($review->parking_info || $review->access_info)
        <div style="display:flex;flex-wrap:wrap;gap:12px;margin-bottom:8px;font-size:12px;color:var(--ink-soft);">
            @if ($review->parking_info)
                <span style="display:inline-flex;align-items:center;gap:4px;">
                    <span class="material-icons" style="font-size:14px;color:var(--ink-mid);">local_parking</span>
                    {{ $review->parking_info }}
                </span>
            @endif
            @if ($review->access_info)
                <span style="display:inline-flex;align-items:center;gap:4px;">
                    <span class="material-icons" style="font-size:14px;color:var(--ink-mid);">directions</span>
                    {{ $review->access_info }}
                </span>
            @endif
        </div>
    @endif

    <p style="font-size:14px;color:var(--ink-mid);margin:0 0 10px;line-height:1.55">{{ $review->body }}</p>

    {{-- Galeri Foto & Video Review --}}
    @if (!empty($review->media))
        <div style="display:flex;flex-wrap:wrap;gap:8px;margin-bottom:10px;">
            @foreach ($review->media as $item)
                @if (($item['type'] ?? 'image') === 'video')
                    <video controls preload="metadata" style="width:160px;height:110px;object-fit:cover;border-radius:8px;border:1px solid #E5E7EB;background:#000;">
                        <source src="{{ asset($item['path']) }}">
                    </video>
                @else
                    <a href="{{ asset($item['path']) }}" target="_blank" rel="noopener">
                        <img src="{{ asset($item['path']) }}" alt="Foto review {{ $review->user->name }}" loading="lazy" style="width:110px;height:110px;object-fit:cover;border-radius:8px;border:1px solid #E5E7EB;display:block;">
                    </a>
                @endif
            @endforeach
        </div>
    @endif

    <div class="card-meta" style="display:flex;align-items:center;gap:6px;flex-wrap:wrap">
        <span style="display:inline-flex;align-items:center;gap:5px">
            <span class="material-icons" style="font-size:13px;vertical-align:-2px;color:var(--primary)">thumb_up</span>
            <b style="color:var(--ink)">{{ $review->helpful_count }}</b> terbantu
        </span>
        @if ($review->photo_count)
            <span>· {{ $review->photo_count }} media</span>
        @endif
        <span style="margin-left:auto">
            <x-report-button :model="$review" />
        </span>
    </div>
</div>