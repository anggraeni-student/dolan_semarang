@extends('layouts.app')
@section('title', 'Pilih Minat')

@section('bare')
    <div class="onboarding-wrap">
        <div class="card" style="width:100%;max-width:540px;padding:36px;border-radius:20px">

            <div style="text-align:center;margin-bottom:14px">
                <a href="{{ route('home') }}" class="logo" style="justify-content:center">
                    <span class="logo-mark"><span class="material-icons" style="font-size:17px">explore</span></span>
                    Dolan Semarang
                </a>
            </div>

            <h2 style="text-align:center;margin:0 0 6px;font-size:24px">Pilih minatmu</h2>
            <p style="text-align:center;font-size:13.5px;color:var(--ink-mid);margin:0 0 18px">
                Pilih 3 kategori untuk menyesuaikan rekomendasi tempat.
            </p>

            <form method="POST" action="{{ route('onboarding.store') }}">
                @csrf

                <div class="interest-grid">
                    @foreach ($interests as $interest)
                        @php($isSelected = in_array($interest->id, old('interests', [])))
                        <div class="interest-tile {{ $isSelected ? 'selected' : '' }}" data-id="{{ $interest->id }}">
                            <input type="checkbox" name="interests[]" value="{{ $interest->id }}" {{ $isSelected ? 'checked' : '' }} style="display:none">
                            <span class="material-icons">{{ $interest->icon }}</span>
                            <span>{{ $interest->name }}</span>
                        </div>
                    @endforeach
                </div>

                @error('interests')
                    <div class="field-error" style="text-align:center;margin-top:10px">{{ $message }}</div>
                @enderror

                <button type="submit" class="btn btn-primary" style="width:100%;margin-top:20px">Lanjut</button>
            </form>

            <p style="text-align:center;margin:12px 0 0">
                <a href="{{ route('home') }}" style="font-size:13px;font-weight:600;color:var(--ink-mid)">Lewati</a>
            </p>
        </div>
    </div>

    <script>
        document.querySelectorAll('.interest-tile').forEach(function (tile) {
            tile.addEventListener('click', function () {
                var checkbox = tile.querySelector('input[type="checkbox"]');
                checkbox.checked = !checkbox.checked;
                tile.classList.toggle('selected', checkbox.checked);
            });
        });
    </script>
@endsection

@section('content')
    @yield('bare')
@endsection