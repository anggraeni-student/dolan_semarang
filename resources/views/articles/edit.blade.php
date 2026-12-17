@extends('layouts.app')
@section('title', 'Edit Panduan - ' . $article->title)

@section('content')
    <div class="crumb">
        <a href="{{ route('home') }}">Home</a> /
        <a href="{{ route('articles.index') }}">Panduan</a> /
        <a href="{{ route('articles.show', $article->slug) }}">{{ \Illuminate\Support\Str::limit($article->title, 30) }}</a> /
        Edit
    </div>

    <div style="max-width:760px">
        <h1 style="margin:0">Edit Panduan</h1>
        <p style="color:var(--ink-mid);font-size:14px;margin:6px 0 0">
            Perbarui isi artikel "{{ $article->title }}".
        </p>

        <form method="POST" action="{{ route('articles.update', $article->slug) }}" enctype="multipart/form-data" class="card" style="padding:20px 22px;margin-top:14px">
            @csrf
            @method('PUT')

            <label class="label" for="title" style="margin-top:0">Judul *</label>
            <input id="title" type="text" name="title" class="input" value="{{ old('title', $article->title) }}" required maxlength="200">
            @error('title')
                <div class="field-error">{{ $message }}</div>
            @enderror

            <label class="label" for="tag">Tag *</label>
            <select id="tag" name="tag" class="select" required>
                @foreach (['ITINERARY', 'TIPS', 'SEJARAH', 'KULINER', 'KELUARGA', 'NONGKRONG'] as $t)
                    <option value="{{ $t }}" @selected(old('tag', $article->tag) === $t)>{{ $t }}</option>
                @endforeach
            </select>
            @error('tag')
                <div class="field-error">{{ $message }}</div>
            @enderror

            <label class="label" for="excerpt">Ringkasan *</label>
            <textarea id="excerpt" name="excerpt" rows="4" class="input" required>{{ old('excerpt', $article->excerpt) }}</textarea>
            @error('excerpt')
                <div class="field-error">{{ $message }}</div>
            @enderror

            <label class="label" for="read_minutes">Estimasi Menit Baca</label>
            <input id="read_minutes" type="number" name="read_minutes" class="input" value="{{ old('read_minutes', $article->read_minutes) }}" min="1" max="120">
            @error('read_minutes')
                <div class="field-error">{{ $message }}</div>
            @enderror

            <label class="label" for="cover">Ganti Cover (opsional)</label>
            <input id="cover" type="file" name="cover" class="input" accept="image/jpeg,image/png,image/webp">
            <div style="font-size:12px;color:var(--ink-soft);margin-top:4px">
                Cover saat ini:
                <img src="{{ asset($article->cover_image) }}" alt="Cover saat ini" style="width:90px;height:56px;object-fit:cover;border-radius:8px;vertical-align:middle;margin-left:6px">
                — kosongkan jika tidak ingin mengganti.
            </div>
            @error('cover')
                <div class="field-error">{{ $message }}</div>
            @enderror

            <div style="display:flex;gap:10px;margin-top:20px;flex-wrap:wrap">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('articles.show', $article->slug) }}" class="btn btn-ghost">Batal</a>
            </div>
        </form>

        {{-- Hapus — dengan konfirmasi, hanya pemilik/admin (route sudah memfilter auth) --}}
        <form method="POST" action="{{ route('articles.destroy', $article->slug) }}" style="margin-top:14px" onsubmit="return confirm('Yakin hapus artikel ini? Tindakan tidak bisa dibatalkan.')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-ghost" style="color:#DC2626">Hapus Artikel Ini</button>
        </form>
    </div>
@endsection
