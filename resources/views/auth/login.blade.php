@extends('layouts.app')
@section('title', 'Masuk')

@section('bare')
<div class="onboarding-wrap">
    <div class="card" style="width:100%;max-width:420px;padding:32px;border-radius:20px">
        <div style="text-align:center;margin-bottom:20px">
            <a href="{{ route('home') }}" class="logo" style="justify-content:center">
                <span class="logo-mark"><span class="material-icons" style="font-size:17px">explore</span></span>
                Dolan Semarang
            </a>
            <p style="color:var(--ink-soft);font-size:13.5px;margin:8px 0 0">Selamat datang kembali, pengunjung!</p>
        </div>

        @if (session('success'))
            <div class="flash" style="background:#ECFDF5;border:1.5px solid #10B981;color:#065F46;font-weight:600">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="flash" style="background:#FEE2E2;border:1.5px solid #DC2626;color:#991B1B;font-weight:600">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.attempt') }}">
            @csrf
            <label class="label" for="email">Email</label>
            <input
                id="email"
                type="email"
                name="email"
                class="input"
                value="{{ old('email') }}"
                style="{{ $errors->has('email') ? 'border:1.5px solid #DC2626;background:#FEF2F2' : '' }}"
                required
                autofocus
            >

            <label class="label" for="password">Password</label>
            <input
                id="password"
                type="password"
                name="password"
                class="input"
                style="{{ $errors->has('password') ? 'border:1.5px solid #DC2626;background:#FEF2F2' : '' }}"
                required
            >

            <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;margin:14px 0;flex-wrap:wrap">
                <label style="display:flex;align-items:center;gap:8px;font-size:13.5px;color:var(--ink-mid)">
                    <input type="checkbox" name="remember" value="1" style="accent-color:var(--primary)"> Ingat saya
                </label>
                <a href="{{ route('password.request') }}" style="font-size:13px;font-weight:700;color:var(--primary)">Lupa password?</a>
            </div>

            <button type="submit" class="btn btn-primary" style="width:100%">Masuk</button>
        </form>

        <p style="text-align:center;font-size:13.5px;margin:18px 0 0;color:var(--ink-mid)">
            Belum punya akun? <a href="{{ route('register') }}" style="font-weight:700">Daftar</a>
        </p>
    </div>
</div>
@endsection