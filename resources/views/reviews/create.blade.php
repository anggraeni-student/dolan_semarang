@extends('layouts.app')
@section('title', 'Tulis Review - ' . $destination->name)

@section('content')
    <div class="crumb">
        <a href="{{ route('home') }}">Home</a> /
        <a href="{{ route('destinations.index') }}">Tempat</a> /
        <a href="{{ route('destinations.show', $destination->slug) }}">{{ $destination->name }}</a> /
        Tulis Review
    </div>

    @php
        $aspects = [
            ['field' => 'score_view', 'label' => 'Pemandangan', 'default' => 5],
            ['field' => 'score_access', 'label' => 'Akses', 'default' => 3],
            ['field' => 'score_cleanliness', 'label' => 'Kebersihan', 'default' => 4],
            ['field' => 'score_facility', 'label' => 'Fasilitas', 'default' => 4],
        ];
        $parkingOptions = [
            'Parkir luas (mobil & motor)',
            'Terbatas / khusus motor',
            'Parkir pinggir jalan',
            'Susah cari parkir',
        ];
        $accessOptions = [
            'Mudah diakses',
            'Masuk gang / agak sempit',
            'Jalan menanjak / berbatu',
            'Ramah pejalan kaki',
        ];
    @endphp

    <div style="max-width:680px;margin-top:8px">
        <h1 style="font-size:1.6rem;margin:0">Tulis Review: {{ $destination->name }}</h1>

        <form method="POST" action="{{ route('reviews.store', $destination->slug) }}" enctype="multipart/form-data" class="card" style="padding:20px;margin-top:14px">
            @csrf

            {{-- Penilaian --}}
            <div>
                <div style="font-weight:700;font-size:14px;margin-bottom:10px">Penilaian</div>
                <div style="display:flex;flex-direction:column;gap:10px">
                    @foreach ($aspects as $aspect)
                        <div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap">
                            <span style="width:110px;font-size:13px;color:var(--ink-mid);font-weight:600">{{ $aspect['label'] }}</span>
                            <div class="star-input" data-field="{{ $aspect['field'] }}">
                                @for ($i = 1; $i <= 5; $i++)
                                    <button type="button" data-value="{{ $i }}" class="{{ $i <= old($aspect['field'], $aspect['default']) ? 'on' : '' }}" aria-label="{{ $aspect['label'] }} {{ $i }} bintang">★</button>
                                @endfor
                            </div>
                            <input type="hidden" name="{{ $aspect['field'] }}" value="{{ old($aspect['field'], $aspect['default']) }}">
                            @error($aspect['field'])
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Ulasan --}}
            <div style="margin-top:16px">
                <label class="label" for="body" style="margin-top:0">Ulasan</label>
                <textarea id="body" name="body" class="input" rows="4" placeholder="Tulis pengalamanmu di sini...">{{ old('body') }}</textarea>
                @error('body')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            {{-- Info Praktis --}}
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-top:16px">
                <div>
                    <label class="label" for="parking_info" style="margin-top:0">Parkir</label>
                    <select id="parking_info" name="parking_info" class="input">
                        <option value="">Pilih kondisi parkir</option>
                        @foreach ($parkingOptions as $opt)
                            <option value="{{ $opt }}" @selected(old('parking_info') === $opt)>{{ $opt }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="label" for="access_info" style="margin-top:0">Akses Jalan</label>
                    <select id="access_info" name="access_info" class="input">
                        <option value="">Pilih akses jalan</option>
                        @foreach ($accessOptions as $opt)
                            <option value="{{ $opt }}" @selected(old('access_info') === $opt)>{{ $opt }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Upload Foto & Video --}}
            <div style="margin-top:16px">
                <label class="label" for="media" style="margin:0 0 7px">Foto / Video (maks 5 file)</label>
                <label for="media" style="display:block;border:1.5px dashed var(--line);border-radius:10px;padding:18px;text-align:center;color:var(--ink-soft);cursor:pointer;background:#FAFAFA;">
                    <span class="material-icons" style="font-size:22px;color:var(--ink-mid)">add_photo_alternate</span>
                    <div style="font-size:13px;margin-top:4px;color:var(--ink-mid);font-weight:600">Pilih foto atau video</div>
                    <div style="font-size:11.5px;margin-top:2px">JPG, PNG, WEBP, MP4, MOV (maks 20 MB)</div>
                    <input id="media" type="file" name="media[]" multiple accept="image/*,video/mp4,video/quicktime,video/webm" style="display:none">
                </label>
                @error('media')
                    <div class="field-error">{{ $message }}</div>
                @enderror
                @error('media.*')
                    <div class="field-error">{{ $message }}</div>
                @enderror
                <div id="media-preview" style="display:flex;flex-wrap:wrap;gap:8px;margin-top:10px"></div>
            </div>

            {{-- Tombol --}}
            <div style="display:flex;align-items:center;gap:10px;margin-top:18px">
                <button type="submit" class="btn btn-primary">Kirim</button>
                <a href="{{ route('destinations.show', $destination->slug) }}" class="btn btn-ghost">Batal</a>
            </div>
        </form>
    </div>

    <script>
        document.querySelectorAll('.star-input').forEach(function (input) {
            input.querySelectorAll('button').forEach(function (button) {
                button.addEventListener('click', function () {
                    var value = parseInt(button.dataset.value, 10);
                    input.parentElement.querySelector('input[type="hidden"]').value = value;
                    input.querySelectorAll('button').forEach(function (star) {
                        star.classList.toggle('on', parseInt(star.dataset.value, 10) <= value);
                    });
                });
            });
        });

        document.getElementById('media')?.addEventListener('change', function (e) {
            var preview = document.getElementById('media-preview');
            preview.innerHTML = '';
            Array.from(e.target.files).slice(0, 5).forEach(function (file) {
                var url = URL.createObjectURL(file);
                var el;
                if (file.type.startsWith('video/')) {
                    el = document.createElement('video');
                    el.src = url;
                    el.muted = true;
                } else {
                    el = document.createElement('img');
                    el.src = url;
                }
                el.style.cssText = 'width:76px;height:76px;object-fit:cover;border-radius:8px;border:1px solid #E5E7EB;';
                preview.appendChild(el);
            });
        });
    </script>
@endsection