@extends('layouts.app')
@section('title', 'Tulis Panduan - Dolan Semarang')

@section('content')
    <div class="crumb">
        <a href="{{ route('home') }}">Home</a> /
        <a href="{{ route('articles.index') }}">Panduan</a> /
        Tulis
    </div>

    <div style="max-width:760px">
        <h1 style="margin:0">Tulis Panduan</h1>
        <p style="color:var(--ink-mid);font-size:14px;margin:6px 0 0">
            Bagikan itinerary, tips, atau cerita perjalananmu di Semarang.
        </p>

        @if (session('success'))
            <div class="alert-success" style="margin-top:14px">{{ session('success') }}</div>
        @endif

        <form method="POST" action="{{ route('articles.store') }}" enctype="multipart/form-data" class="card" style="padding:20px 22px;margin-top:14px">
            @csrf

            <label class="label" for="title" style="margin-top:0">Judul *</label>
            <input id="title" type="text" name="title" class="input" value="{{ old('title') }}" placeholder="Contoh: Rute 1 Hari di Semarang" required maxlength="200">
            @error('title')
                <div class="field-error">{{ $message }}</div>
            @enderror

            <label class="label" for="tag">Tag *</label>
            <select id="tag" name="tag" class="select" required>
                <option value="" disabled @selected(!old('tag'))>Pilih tag</option>
                @foreach (['ITINERARY', 'TIPS', 'SEJARAH', 'KULINER', 'KELUARGA', 'NONGKRONG'] as $t)
                    <option value="{{ $t }}" @selected(old('tag') === $t)>{{ $t }}</option>
                @endforeach
            </select>
            @error('tag')
                <div class="field-error">{{ $message }}</div>
            @enderror

            <label class="label" for="excerpt">Ringkasan *</label>
            <textarea id="excerpt" name="excerpt" rows="4" class="input" placeholder="Ringkas panduanmu dalam 1-2 paragraf (minimal 20 karakter)..." required>{{ old('excerpt') }}</textarea>
            @error('excerpt')
                <div class="field-error">{{ $message }}</div>
            @enderror

            <label class="label" for="read_minutes">Estimasi Menit Baca</label>
            <input id="read_minutes" type="number" name="read_minutes" class="input" value="{{ old('read_minutes', 5) }}" min="1" max="120" placeholder="5">
            @error('read_minutes')
                <div class="field-error">{{ $message }}</div>
            @enderror

            <label class="label" for="cover">Cover (opsional)</label>
            <input id="cover" type="file" name="cover" class="input" accept="image/jpeg,image/png,image/webp">
            <div style="font-size:12px;color:var(--ink-soft);margin-top:4px">JPG, PNG, atau WebP — maks. 5 MB. Tanpa cover, artikel memakai gambar bawaan.</div>
            @error('cover')
                <div class="field-error">{{ $message }}</div>
            @enderror

            <div style="display:flex;gap:10px;margin-top:20px;flex-wrap:wrap">
                <button type="submit" class="btn btn-primary">Terbitkan Artikel</button>
                <a href="{{ route('articles.index') }}" class="btn btn-ghost">Batal</a>
            </div>
        </form>
    </div>
@endsection
