@extends('layouts.app')
@section('title', 'Tambah Tempat - Dolan Semarang')

@section('content')
    <div style="display:grid;grid-template-columns:70fr 30fr;gap:24px;margin-top:6px" class="dest-form-cols">

        <div style="min-width:0">
            <h1 style="font-size:1.7rem;margin:0">Tambah Tempat</h1>
            <p style="color:var(--ink-mid);font-size:14px;margin:6px 0 0">
                Tambahkan tempat di Semarang yang belum ada di daftar.
            </p>

            <form method="POST" action="{{ route('destinations.store') }}" enctype="multipart/form-data" class="card" style="padding:20px 22px;margin-top:14px">
                @csrf

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px" class="two-field">
                    <div>
                        <label class="label" for="name" style="margin-top:0">Nama Tempat *</label>
                        <input id="name" type="text" name="name" class="input" value="{{ old('name') }}" placeholder="Contoh: Warung Kopi Kita" required maxlength="120">
                        @error('name')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>
                    <div>
                        <label class="label" for="category_id" style="margin-top:0">Kategori *</label>
                        <select id="category_id" name="category_id" class="select" required>
                            <option value="" disabled @selected(!old('category_id'))>Pilih kategori</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}" @selected(old('category_id') == $cat->id)>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <label class="label" for="location">Lokasi *</label>
                <input id="location" type="text" name="location" class="input" value="{{ old('location') }}" placeholder="Contoh: Semarang Tengah, Kota Semarang" required maxlength="150">
                @error('location')
                    <div class="field-error">{{ $message }}</div>
                @enderror

                <label class="label" for="description">Deskripsi *</label>
                <textarea id="description" name="description" rows="4" class="input" placeholder="Tulis info singkat soal tempat ini (minimal 20 karakter)..." required>{{ old('description') }}</textarea>
                @error('description')
                    <div class="field-error">{{ $message }}</div>
                @enderror

                <label class="label" for="photo">Foto Tempat</label>
                <div class="upload-box" id="upload-box">
                    <input id="photo" type="file" name="photo" accept="image/jpeg,image/png,image/webp" hidden>
                    <div id="upload-placeholder" class="upload-placeholder">
                        <span class="material-icons" style="font-size:28px;color:var(--primary)">add_photo_alternate</span>
                        <div style="font-weight:700;font-size:13.5px;color:var(--ink)">Pilih foto dari perangkat</div>
                        <div style="font-size:12px;color:var(--ink-soft)">JPG, PNG, atau WebP (maks. 5 MB)</div>
                    </div>
                    <div id="upload-preview" style="display:none;position:relative">
                        <img id="preview-img" src="" alt="Preview foto" style="width:100%;max-height:240px;object-fit:cover;border-radius:10px;display:block">
                        <button type="button" id="remove-photo-btn" class="remove-photo-btn" title="Hapus foto">&times;</button>
                    </div>
                </div>
                @error('photo')
                    <div class="field-error">{{ $message }}</div>
                @enderror

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-top:4px" class="two-field">
                    <div>
                        <label class="label" for="htm">Harga Tiket (Rp)</label>
                        <input id="htm" type="number" name="htm" class="input" value="{{ old('htm', 0) }}" min="0" placeholder="0 jika gratis">
                    </div>
                    <div>
                        <label class="label" for="opening_hours">Jam Buka</label>
                        <input id="opening_hours" type="text" name="opening_hours" class="input" value="{{ old('opening_hours') }}" placeholder="Contoh: 08.00–17.00" maxlength="100">
                    </div>
                </div>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px" class="two-field">
                    <div>
                        <label class="label" for="best_time">Waktu Terbaik</label>
                        <input id="best_time" type="text" name="best_time" class="input" value="{{ old('best_time') }}" placeholder="Contoh: Pagi atau sore" maxlength="100">
                    </div>
                    <div>
                        <label class="label" for="access_info">Info Akses</label>
                        <input id="access_info" type="text" name="access_info" class="input" value="{{ old('access_info') }}" placeholder="Contoh: 15 menit dari Simpang Lima" maxlength="255">
                    </div>
                </div>

                <details style="margin-top:14px;padding:10px 14px;border:1px solid var(--line);border-radius:12px;background:#FAFAFB">
                    <summary style="cursor:pointer;font-size:13px;font-weight:700;color:var(--ink-mid)">Koordinat Peta (opsional)</summary>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-top:10px" class="two-field">
                        <div>
                            <label class="label" for="lat" style="margin-top:0">Latitude</label>
                            <input id="lat" type="number" step="0.0000001" name="lat" class="input" value="{{ old('lat') }}" placeholder="-6.966667">
                        </div>
                        <div>
                            <label class="label" for="lng" style="margin-top:0">Longitude</label>
                            <input id="lng" type="number" step="0.0000001" name="lng" class="input" value="{{ old('lng') }}" placeholder="110.416667">
                        </div>
                    </div>
                </details>

                <div style="display:flex;align-items:center;gap:12px;margin-top:20px;flex-wrap:wrap">
                    <button type="submit" class="btn btn-primary">Simpan Tempat</button>
                    <a href="{{ route('destinations.index') }}" class="btn btn-ghost">Batal</a>
                </div>
            </form>
        </div>

        <div>
            <div class="card" style="padding:18px 20px">
                <div style="display:flex;align-items:center;gap:8px">
                    <span class="material-icons" style="color:var(--primary);font-size:20px">info</span>
                    <span style="font-weight:800;font-size:15px">Panduan Pengisian</span>
                </div>
                <div style="display:flex;flex-direction:column;gap:12px;margin-top:14px">
                    @php
                        $tips = [
                            'Pastikan tempat terbuka untuk umum dan bisa dikunjungi.',
                            'Isi lokasi dengan jelas supaya mudah dicari.',
                            'Sertakan perkiraan tiket masuk dan jam buka jika tahu.',
                            'Gunakan foto asli tempatnya agar lebih informatif.',
                        ];
                    @endphp
                    @foreach ($tips as $i => $tip)
                        <div style="display:flex;gap:10px;align-items:flex-start">
                            <span style="width:22px;height:22px;border-radius:50%;background:var(--pink-soft);color:var(--primary);font-size:11px;font-weight:800;display:inline-flex;align-items:center;justify-content:center;flex-shrink:0">{{ $i + 1 }}</span>
                            <div style="font-size:12.5px;color:var(--ink-mid);line-height:1.5">{{ $tip }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <style>
        .upload-box {
            border: 1.5px dashed var(--line);
            border-radius: 12px;
            padding: 16px;
            background: #FAFAFB;
            cursor: pointer;
            transition: border-color .15s ease, background .15s ease;
        }
        .upload-box:hover {
            border-color: var(--primary);
            background: var(--pink-soft);
        }
        .upload-placeholder {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 4px;
            padding: 14px 0;
            text-align: center;
        }
        .remove-photo-btn {
            position: absolute;
            top: 8px;
            right: 8px;
            width: 28px;
            height: 28px;
            border: none;
            border-radius: 50%;
            background: rgba(0, 0, 0, .65);
            color: #fff;
            font-size: 18px;
            line-height: 1;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        @media (max-width: 900px) {
            .dest-form-cols { grid-template-columns: 1fr !important; }
            .two-field { grid-template-columns: 1fr !important; }
        }
    </style>

    <script>
        (function () {
            const box = document.getElementById('upload-box');
            const input = document.getElementById('photo');
            const placeholder = document.getElementById('upload-placeholder');
            const preview = document.getElementById('upload-preview');
            const img = document.getElementById('preview-img');
            const removeBtn = document.getElementById('remove-photo-btn');

            box.addEventListener('click', function (e) {
                if (e.target === removeBtn) return;
                input.click();
            });

            input.addEventListener('change', function () {
                const file = this.files[0];
                if (!file) return;
                img.src = URL.createObjectURL(file);
                placeholder.style.display = 'none';
                preview.style.display = 'block';
            });

            removeBtn.addEventListener('click', function (e) {
                e.stopPropagation();
                input.value = '';
                img.src = '';
                preview.style.display = 'none';
                placeholder.style.display = 'flex';
            });
        })();
    </script>
@endsection