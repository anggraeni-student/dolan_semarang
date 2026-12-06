@extends('layouts.app')
@section('title', 'Komunitas - Dolan Semarang')

@section('content')
    @php \Carbon\Carbon::setLocale('id'); @endphp

    @auth
        <div class="card" style="padding:0;margin-bottom:20px;overflow:visible">
            <button type="button" onclick="var f=document.getElementById('new-thread-form');f.style.display=f.style.display==='none'?'block':'none';this.querySelector('.toggle-icon').textContent=f.style.display==='none'?'expand_more':'expand_less'"
                    style="width:100%;display:flex;align-items:center;gap:10px;padding:15px 20px;background:none;border:none;cursor:pointer;font-family:var(--font-heading);font-weight:800;font-size:15px;color:var(--ink)">
                <span class="material-icons" style="font-size:20px;color:var(--primary)">add_circle</span>
                Buat Diskusi Baru
                <span class="material-icons toggle-icon" style="margin-left:auto">expand_more</span>
            </button>
            <div id="new-thread-form" style="display:none;padding:0 20px 20px">
                <form method="POST" action="{{ route('community.store') }}">
                    @csrf
                    <label class="label" for="type" style="margin-top:0">Kategori</label>
                    <select id="type" name="type" class="select">
                        <option value="tanya" @selected(old('type') === 'tanya')>Tanya Tempat</option>
                        <option value="cerita" @selected(old('type') === 'cerita')>Cerita</option>
                    </select>

                    <label class="label" for="title">Judul</label>
                    <input id="title" type="text" name="title" class="input" value="{{ old('title') }}" placeholder="Tulis judul pertanyaan atau cerita...">
                    @error('title')
                        <div class="field-error">{{ $message }}</div>
                    @enderror

                    <label class="label" for="body">Isi</label>
                    <textarea id="body" name="body" rows="3" class="input" placeholder="Tulis detailnya di sini...">{{ old('body') }}</textarea>
                    @error('body')
                        <div class="field-error">{{ $message }}</div>
                    @enderror

                    <button type="submit" class="btn btn-primary" style="margin-top:14px">Kirim</button>
                </form>
            </div>
        </div>
    @endauth

    <div style="display:flex;gap:24px;align-items:flex-start" class="community-cols">
        <div style="flex:0 0 65%;min-width:0" id="threads-list">
            <div style="margin-bottom:16px">
                <h1 style="margin-bottom:6px">Komunitas</h1>
                <p style="color:var(--ink-mid);margin:0">Tanya atau berbagi cerita seputar tempat di Semarang.</p>
            </div>

            @if ($threads->isEmpty())
                <div class="empty-state">Belum ada diskusi.</div>
            @endif

            @foreach ($threads as $thread)
                <div class="card thread-item" style="padding:16px;margin-bottom:14px;{{ $loop->index >= 3 ? 'display:none;' : '' }}">
                    <a href="{{ route('community.show', $thread) }}" style="display:block;text-decoration:none;color:inherit">
                        <div>
                            <span class="tag" style="font-size:10px;letter-spacing:.6px">
                                {{ $thread->type === 'tanya' ? 'TANYA TEMPAT' : 'CERITA' }}
                            </span>
                        </div>
                        <h3 style="font-weight:800;font-size:16.5px;line-height:1.35;margin:8px 0 6px;color:var(--ink)">{{ $thread->title }}</h3>
                        @if ($thread->body)
                            <p style="font-size:13.5px;color:var(--ink-mid);margin:0 0 12px;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;line-height:1.55">{{ $thread->body }}</p>
                        @endif
                    </a>

                    <div style="display:flex;align-items:center;gap:8px;font-size:12.5px;color:var(--ink-soft);flex-wrap:wrap;margin-bottom:12px">
                        <a href="{{ route('profiles.show', $thread->user->username) }}" class="avatar" style="width:26px;height:26px;font-size:10px;text-decoration:none">
                            {{ $thread->user->avatar_initials }}
                        </a>
                        <a href="{{ route('profiles.show', $thread->user->username) }}" style="font-weight:700;color:var(--ink-mid);text-decoration:none">
                            {{ $thread->user->name }}
                        </a>
                        <x-admin-badge :user="$thread->user" />
                        <span>· {{ $thread->replies_count }} balasan · {{ $thread->last_activity_at->diffForHumans() }}</span>
                    </div>

                    <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;padding-top:10px;border-top:1px solid var(--line)">
                        <a href="{{ route('community.show', $thread) }}" class="reply-chip">
                            <span class="material-icons" style="font-size:14px">chat_bubble_outline</span>
                            Balas
                        </a>
                        @auth
                            <span style="margin-left:auto">
                                <x-report-button :model="$thread" />
                            </span>
                        @endauth
                    </div>
                </div>
            @endforeach

            @if ($threads->count() > 3)
                <div style="text-align:center;margin-top:16px">
                    <button type="button" id="show-all-threads-btn" class="btn btn-ghost" style="border:1px solid var(--line);padding:9px 22px;font-weight:700">
                        Lihat semua diskusi ({{ $threads->count() - 3 }} lainnya)
                    </button>
                </div>
            @endif
        </div>

        <div style="flex:1;min-width:0;display:flex;flex-direction:column;gap:16px">
            <div class="surface" style="padding:18px 20px">
                <div style="display:flex;align-items:center;gap:6px;font-weight:800;font-size:14px;margin-bottom:12px">
                    <span class="material-icons" style="font-size:17px;color:var(--primary)">local_fire_department</span>
                    Kontributor Aktif
                </div>
                @foreach ($topUsers as $i => $u)
                    <div style="display:flex;align-items:center;gap:10px;padding:10px 0;{{ $i < count($topUsers) - 1 ? 'border-bottom:1px solid var(--pink-line)' : '' }}">
                        <a href="{{ route('profiles.show', $u->username) }}" class="avatar" style="width:36px;height:36px;font-size:11px;text-decoration:none" title="{{ $u->name }}">
                            {{ $u->avatar_initials }}
                        </a>
                        <div style="min-width:0;flex:1">
                            <a href="{{ route('profiles.show', $u->username) }}" style="font-weight:700;color:var(--ink);font-size:13px;text-decoration:none">{{ $u->name }}</a>
                        </div>
                        <span style="font-size:13px;font-weight:700">{{ $u->reviews_count }} review</span>
                    </div>
                @endforeach
            </div>

            <div class="card" style="padding:18px 20px">
                <div style="display:flex;align-items:center;gap:6px;font-weight:800;font-size:14px;margin-bottom:12px">
                    <span class="material-icons" style="font-size:17px;color:var(--primary)">military_tech</span>
                    Lencana
                </div>
                @php
                    $badges = [
                        ['name' => 'Pemula', 'desc' => '1 review pertama', 'bg' => 'var(--pink-soft)', 'color' => 'var(--primary)'],
                        ['name' => 'Aktif', 'desc' => '5+ review', 'bg' => 'var(--pink-soft)', 'color' => 'var(--primary)'],
                        ['name' => 'Kontributor Utama', 'desc' => '25+ review', 'bg' => 'var(--lime)', 'color' => '#1F2A12'],
                    ];
                @endphp
                @foreach ($badges as $i => $b)
                    <div style="display:flex;align-items:center;gap:10px;{{ $i < count($badges) - 1 ? 'padding:0 0 11px;margin-bottom:11px;border-bottom:1px solid var(--line)' : '' }}">
                        <span style="width:32px;height:32px;border-radius:8px;background:{{ $b['bg'] }};display:inline-flex;align-items:center;justify-content:center;flex-shrink:0">
                            <span class="material-icons" style="font-size:16px;color:{{ $b['color'] }}">workspace_premium</span>
                        </span>
                        <div style="min-width:0">
                            <div style="font-size:13px;font-weight:700">{{ $b['name'] }}</div>
                            <div style="font-size:11.5px;color:var(--ink-soft)">{{ $b['desc'] }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    @guest
        <div class="surface" style="margin-top:20px;display:flex;align-items:center;gap:16px;flex-wrap:wrap">
            <span class="material-icons" style="font-size:34px;color:var(--primary)">forum</span>
            <div style="flex:1;min-width:200px">
                <b>Masuk dulu untuk ikut diskusi.</b>
                <div style="font-size:13.5px;color:var(--ink-mid)">Buat pertanyaan atau balas cerita pengguna lain di sini.</div>
            </div>
            <div style="display:flex;gap:10px;flex-wrap:wrap">
                <a href="{{ route('login') }}" class="btn btn-primary">Masuk</a>
                <a href="{{ route('register') }}" class="btn btn-outline">Daftar</a>
            </div>
        </div>
    @endguest

    <style>
        .reply-chip {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 5px 12px;
            border-radius: 99px;
            border: 1px solid var(--line);
            background: #fff;
            color: var(--ink-mid);
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            transition: all .15s ease;
        }
        .reply-chip:hover {
            border-color: var(--primary);
            color: var(--primary);
            background: var(--pink-soft);
        }
        @media (max-width: 900px) {
            .community-cols { flex-direction: column !important; }
            .community-cols > div:first-child { flex: 1 1 auto !important; width: 100%; }
        }
    </style>

    <script>
        document.getElementById('show-all-threads-btn')?.addEventListener('click', function () {
            document.querySelectorAll('#threads-list .thread-item').forEach(function (el) {
                el.style.display = 'block';
            });
            this.remove();
        });
    </script>
@endsection