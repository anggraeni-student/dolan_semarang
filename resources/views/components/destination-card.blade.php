{{-- Kartu destinasi minimalis & fungsional --}}
<a href="{{ route('destinations.show', $destination->slug) }}" class="card card-link" style="display:flex; flex-direction:column; border:1px solid #E5E7EB; box-shadow:none; background:#FFFFFF;">
    <div class="card-img" style="position:relative; overflow:hidden;">
        <img src="{{ asset($destination->hero_image) }}" alt="{{ $destination->name }}" loading="lazy" style="width:100%; height:100%; object-fit:cover; display:block;">
    </div>

    <div class="card-body" style="padding:14px 16px 16px; display:flex; flex-direction:column; gap:6px; flex:1;">
        {{-- Baris atas: Kategori & Rating --}}
        <div style="display:flex; align-items:center; justify-content:space-between; gap:8px; font-size:12px;">
            <span style="color:var(--ink-soft); font-weight:600; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                {{ $destination->category?->name ?? 'Destinasi' }}
            </span>
            <span style="display:inline-flex; align-items:center; gap:3px; font-weight:700; color:var(--ink); flex-shrink:0;">
                <span style="color:#F59E0B;">★</span>
                {{ number_format($destination->rating ?? 0, 1) }}
                <span style="font-weight:400; color:var(--ink-soft);">({{ $destination->review_count ?? 0 }})</span>
            </span>
        </div>

        {{-- Nama tempat --}}
        <h3 class="card-title" style="margin:0; font-size:15.5px; line-height:1.35; color:var(--ink);">
            {{ $destination->name }}
        </h3>

        {{-- Lokasi --}}
        <div class="card-meta" style="margin:0; font-size:13px; color:var(--ink-mid);">
            {{ $destination->area ?: $destination->location }}
        </div>

        {{-- Info praktis ringkas tanpa stiker pil/emoji --}}
        @php
            $infoParts = array_filter([
                $destination->opening_hours ?? null,
                $destination->best_time ?? null,
                $destination->budget_tier ?? null,
            ]);
        @endphp
        @if (!empty($infoParts))
            <div style="margin-top:auto; padding-top:8px; border-top:1px solid #F3F4F6; font-size:12px; color:var(--ink-soft); line-height:1.4;">
                {{ implode(' · ', $infoParts) }}
            </div>
        @endif
    </div>
</a>