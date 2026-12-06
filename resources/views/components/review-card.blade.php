@php
    $isHelpful = in_array($review->id, session('helpful_reviews', []), true);
    $mediaItems = is_array($review->media) ? $review->media : [];
@endphp

<div class="card" style="padding:16px;margin-bottom:14px">
    <div style="display:flex;align-items:center;gap:10px;margin-bottom:8px;flex-wrap:wrap">
        <a href="{{ route('profiles.show', $review->user->username) }}" class="avatar" style="width:34px;height:34px;font-size:12px" title="{{ $review->user->name }}">
            {{ $review->user->avatar_initials }}
        </a>
        <div>
            <div style="font-weight:700;font-size:13.5px">
                <a href="{{ route('profiles.show', $review->user->username) }}" style="color:var(--ink);text-decoration:none">{{ $review->user->name }}</a>
                <x-admin-badge :user="$review->user" />
            </div>
        </div>
        <div style="margin-left:auto;display:flex;align-items:center;gap:8px">
            <span class="stars">@for ($i = 1; $i <= 5; $i++)@if ($i <= round($review->score))★@else<span class="off">★</span>@endif @endfor</span>
            <span class="card-meta">{{ $review->visited_at?->translatedFormat('M Y') ?? $review->created_at->translatedFormat('M Y') }}</span>
        </div>
    </div>

    @if ($review->parking_info || $review->access_info)
        <div style="display:flex;flex-wrap:wrap;gap:12px;margin-bottom:8px;font-size:12px;color:var(--ink-soft)">
            @if ($review->parking_info)
                <span style="display:inline-flex;align-items:center;gap:4px">
                    <span class="material-icons" style="font-size:14px;color:var(--ink-mid)">local_parking</span>
                    {{ $review->parking_info }}
                </span>
            @endif
            @if ($review->access_info)
                <span style="display:inline-flex;align-items:center;gap:4px">
                    <span class="material-icons" style="font-size:14px;color:var(--ink-mid)">directions</span>
                    {{ $review->access_info }}
                </span>
            @endif
        </div>
    @endif

    <p style="font-size:14px;color:var(--ink-mid);margin:0 0 12px;line-height:1.6">{{ $review->body }}</p>

    @if (count($mediaItems) > 0)
        <div style="display:flex;flex-wrap:wrap;gap:8px;margin-bottom:12px">
            @foreach ($mediaItems as $item)
                @if (($item['type'] ?? 'image') === 'video')
                    <video controls preload="metadata" style="width:160px;height:110px;object-fit:cover;border-radius:8px;border:1px solid var(--line);background:#000">
                        <source src="{{ asset($item['path']) }}">
                    </video>
                @else
                    <a href="{{ asset($item['path']) }}" target="_blank" rel="noopener" title="Lihat foto penuh">
                        <img src="{{ asset($item['path']) }}" alt="Foto dari {{ $review->user->name }}" loading="lazy" style="width:104px;height:104px;object-fit:cover;border-radius:8px;border:1px solid var(--line);display:block">
                    </a>
                @endif
            @endforeach
        </div>
    @endif

    <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;padding-top:10px;border-top:1px solid var(--line)">
        <button type="button"
                class="helpful-btn {{ $isHelpful ? 'active' : '' }}"
                data-url="{{ route('reviews.helpful', $review) }}"
                data-csrf="{{ csrf_token() }}">
            <span class="material-icons" style="font-size:14px">{{ $isHelpful ? 'thumb_up' : 'thumb_up_off_alt' }}</span>
            <span class="helpful-count">{{ $review->helpful_count }}</span>
            <span>Membantu</span>
        </button>

        @if (count($mediaItems) > 0)
            <span class="card-meta">{{ count($mediaItems) }} media</span>
        @endif

        <span style="margin-left:auto">
            <x-report-button :model="$review" />
        </span>
    </div>
</div>

@once
    <style>
        .helpful-btn {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 5px 11px;
            border-radius: 99px;
            border: 1px solid var(--line);
            background: #fff;
            color: var(--ink-mid);
            font-family: inherit;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all .15s ease;
        }
        .helpful-btn:hover {
            border-color: var(--primary);
            color: var(--primary);
        }
        .helpful-btn.active {
            background: var(--pink-soft);
            border-color: var(--primary);
            color: var(--primary);
        }
    </style>

    <script>
        document.addEventListener('click', async function (e) {
            const btn = e.target.closest('.helpful-btn');
            if (!btn || btn.disabled) return;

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
                btn.querySelector('.helpful-count').textContent = data.helpful_count;
                btn.querySelector('.material-icons').textContent = data.active ? 'thumb_up' : 'thumb_up_off_alt';
            } finally {
                btn.disabled = false;
            }
        });
    </script>
@endonce