@extends('layouts.app')
@section('title', 'Chat dengan Tim Dolan')

@section('content')
    @php
        \Carbon\Carbon::setLocale('id');
        $isAdmin = (bool) auth()->user()?->is_admin;
    @endphp

    <div style="margin-top:6px">
        <h1 style="margin:0">Kotak Chat</h1>
        <p style="color:var(--ink-mid);font-size:13.5px;margin:5px 0 0">
            Hubungi admin atau cek balasan laporanmu di sini.
        </p>
    </div>

    <div style="display:flex;gap:20px;align-items:flex-start;margin-top:18px" class="chat-cols">

        @if ($isAdmin)
            <div style="flex:0 0 270px;min-width:0" class="chat-side">
                <div class="card" style="padding:14px 16px">
                    <div style="font-weight:800;font-size:13.5px;margin-bottom:10px;display:flex;align-items:center;gap:6px">
                        <span class="material-icons" style="font-size:17px;color:var(--primary)">forum</span>
                        Daftar Chat
                    </div>
                    @forelse ($conversations as $c)
                        @php
                            $cName = $c->displayName();
                            $cInitials = $c->user?->avatar_initials ?: (strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $cName), 0, 2)) ?: 'GS');
                        @endphp
                        <a href="{{ route('chat.index', ['c' => $c->id]) }}"
                           style="display:flex;align-items:center;gap:10px;padding:9px 10px;border-radius:10px;text-decoration:none;{{ $active && $active->id === $c->id ? 'background:var(--pink-soft)' : '' }};{{ !$loop->last ? 'margin-bottom:2px' : '' }}">
                            <span class="avatar" style="width:32px;height:32px;font-size:11px;flex-shrink:0">{{ $cInitials }}</span>
                            <span style="min-width:0;flex:1">
                                <span style="display:block;font-weight:700;font-size:13px;color:var(--ink);white-space:nowrap;overflow:hidden;text-overflow:ellipsis">
                                    {{ $cName }}
                                    @if (!$c->user)
                                        <span style="font-size:10px;font-weight:600;color:var(--ink-soft)">(Tamu)</span>
                                    @endif
                                </span>
                                <span style="display:block;font-size:11px;color:var(--ink-soft);white-space:nowrap;overflow:hidden;text-overflow:ellipsis">
                                    {{ $c->messages_count ? $c->messages_count . ' pesan' : 'belum ada pesan' }}
                                </span>
                            </span>
                            @if (($unreadCounts[$c->id] ?? 0) > 0)
                                <span style="background:#E23A4E;color:#fff;font-size:10px;font-weight:800;border-radius:99px;padding:1px 7px;flex-shrink:0">{{ $unreadCounts[$c->id] }}</span>
                            @endif
                        </a>
                    @empty
                        <div class="card-meta" style="padding:8px 0">Belum ada pesan masuk.</div>
                    @endforelse
                </div>
            </div>
        @endif

        <div style="flex:1;min-width:0">
            @if ($active)
                @php
                    $activeName = $active->displayName();
                    $activeInitials = $active->user?->avatar_initials ?: (strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $activeName), 0, 2)) ?: 'GS');
                @endphp
                <div class="card" style="padding:0;overflow:hidden">
                    <div style="display:flex;align-items:center;gap:10px;padding:14px 18px;border-bottom:1px solid var(--line);flex-wrap:wrap">
                        @if ($isAdmin)
                            <span class="avatar" style="width:34px;height:34px;font-size:12px">{{ $activeInitials }}</span>
                            <div style="min-width:0;flex:1">
                                <div style="font-weight:800;font-size:14px">
                                    {{ $activeName }}
                                    @if ($active->user)
                                        <x-admin-badge :user="$active->user" />
                                    @endif
                                </div>
                                <div class="card-meta">
                                    @if ($active->user)
                                        {{ '@' . $active->user->username }} · member sejak {{ $active->user->created_at->translatedFormat('M Y') }}
                                    @else
                                        Pengunjung (belum mendaftar)
                                    @endif
                                </div>
                            </div>
                        @else
                            <span style="display:inline-flex;width:34px;height:34px;border-radius:50%;background:#2B2432;color:#fff;align-items:center;justify-content:center;flex-shrink:0">
                                <span class="material-icons" style="font-size:18px">support_agent</span>
                            </span>
                            <div style="min-width:0;flex:1">
                                <div style="font-weight:800;font-size:14px">Tim Dolan Semarang</div>
                                <div class="card-meta">Balasan biasanya dalam 1×24 jam</div>
                            </div>
                        @endif
                        <span class="tag" style="background:var(--pink-soft)">{{ $active->messages->count() }} pesan</span>
                    </div>

                    <div style="max-height:420px;overflow-y:auto;padding:18px;display:flex;flex-direction:column;gap:12px;background:#FAFAFB" class="chat-scroll">
                        @forelse ($active->messages as $m)
                            @php
                                $isMine = auth()->check() ? ($m->sender_id === auth()->id()) : ($m->sender_id === null);
                                $senderName = $m->sender?->name ?? $activeName;
                                $senderInitials = $m->sender?->avatar_initials ?: $activeInitials;
                            @endphp
                            @if ($m->is_warning)
                                <div style="align-self:{{ $isMine ? 'flex-end' : 'flex-start' }};max-width:88%;background:#FDECEF;border:1.5px solid #F4C2CC;border-radius:14px;padding:12px 14px">
                                    <div style="display:flex;align-items:center;gap:6px;font-size:11px;font-weight:800;color:#B3213B;letter-spacing:.4px;margin-bottom:6px">
                                        <span class="material-icons" style="font-size:14px">gpp_maybe</span>
                                        PERINGATAN RESMI DARI ADMIN
                                    </div>
                                    <div style="font-size:13.5px;color:#7A1E30;line-height:1.6;white-space:pre-line">{{ $m->body }}</div>
                                    <div style="font-size:10.5px;color:#C77A8A;margin-top:6px">{{ $m->created_at->translatedFormat('d M Y, H.i') }}</div>
                                </div>
                            @else
                                <div style="align-self:{{ $isMine ? 'flex-end' : 'flex-start' }};max-width:88%;display:flex;flex-direction:column;gap:3px">
                                    @if (!$isMine)
                                        <div style="font-size:11px;color:var(--ink-soft);display:flex;align-items:center;gap:5px">
                                            <span class="avatar" style="width:20px;height:20px;font-size:8px;padding:0">{{ $senderInitials }}</span>
                                            <b style="color:var(--ink-mid)">{{ $senderName }}</b>
                                            @if ($m->sender)
                                                <x-admin-badge :user="$m->sender" />
                                            @endif
                                        </div>
                                    @endif
                                    <div style="background:{{ $isMine ? 'var(--primary)' : '#FFFFFF' }};color:{{ $isMine ? '#fff' : 'var(--ink)' }};border:1px solid {{ $isMine ? 'var(--primary)' : 'var(--line)' }};border-radius:14px;padding:10px 14px;font-size:14px;line-height:1.6;white-space:pre-line">{{ $m->body }}</div>
                                    <div style="font-size:10.5px;color:var(--ink-soft);text-align:{{ $isMine ? 'right' : 'left' }}">{{ $m->created_at->translatedFormat('d M, H.i') }}{{ $m->read_at ? ' · dibaca' : '' }}</div>
                                </div>
                            @endif
                        @empty
                            <div style="text-align:center;color:var(--ink-soft);font-size:13.5px;padding:34px 0">
                                <span class="material-icons" style="font-size:34px">chat_bubble_outline</span>
                                <p style="margin:8px 0 0">Belum ada pesan. Tulis pertanyaanmu di bawah.</p>
                            </div>
                        @endforelse
                    </div>

                    <form method="POST" action="{{ route('chat.send', $active) }}" style="border-top:1px solid var(--line);padding:14px 18px">
                        @csrf

                        @guest
                            <div style="margin-bottom:10px">
                                <input type="text" name="guest_name" class="input" style="margin:0;padding:8px 12px;font-size:13px"
                                       placeholder="Namamu (opsional)" value="{{ old('guest_name', $active->guest_name) }}" maxlength="60">
                            </div>
                        @endguest

                        @if (!$isAdmin)
                            <div style="display:flex;gap:6px;flex-wrap:wrap;margin-bottom:10px">
                                <button type="button" class="quick-topic" data-text="Halo Admin, saya mau tanya rekomendasi tempat di Semarang: ">Tanya Rekomendasi</button>
                                <button type="button" class="quick-topic" data-text="Halo Admin, saya mau lapor info tempat yang perlu diperbarui: ">Lapor Info Tempat</button>
                                <button type="button" class="quick-topic" data-text="Halo Admin, saya mengalami kendala / ingin menyampaikan pengaduan: ">Kendala / Pengaduan</button>
                            </div>
                        @endif

                        <textarea id="chat-body" name="body" rows="2" class="input" style="margin:0" placeholder="Tulis pesan..." required>{{ old('body') }}</textarea>
                        @error('body')
                            <div class="field-error">{{ $message }}</div>
                        @enderror

                        <div style="display:flex;align-items:center;gap:12px;margin-top:10px;flex-wrap:wrap">
                            @if ($isAdmin)
                                <label style="display:flex;align-items:center;gap:7px;font-size:12.5px;color:#B3213B;font-weight:700;cursor:pointer">
                                    <input type="checkbox" name="is_warning" value="1" style="accent-color:#E23A4E">
                                    <span class="material-icons" style="font-size:16px">gpp_maybe</span>
                                    Kirim sebagai peringatan resmi
                                </label>
                            @endif
                            <button type="submit" class="btn btn-primary" style="margin-left:auto;padding:9px 22px">Kirim</button>
                        </div>
                    </form>
                </div>
            @else
                <div class="card empty-state">
                    <span class="material-icons" style="font-size:40px;color:var(--ink-soft)">forum</span>
                    <p style="margin-top:8px">Pilih chat di samping untuk mulai membalas.</p>
                </div>
            @endif
        </div>
    </div>

    <style>
        .quick-topic {
            border: 1px solid var(--line);
            background: #fff;
            color: var(--ink-mid);
            font-family: inherit;
            font-size: 12px;
            font-weight: 600;
            padding: 5px 11px;
            border-radius: 99px;
            cursor: pointer;
            transition: all .15s ease;
        }
        .quick-topic:hover {
            border-color: var(--primary);
            color: var(--primary);
            background: var(--pink-soft);
        }
        @media (max-width: 900px) {
            .chat-cols { flex-direction: column !important; }
            .chat-side { flex: 1 1 auto !important; width: 100%; }
            .chat-scroll { max-height: 320px !important; }
        }
    </style>

    <script>
        window.addEventListener('DOMContentLoaded', function () {
            var box = document.querySelector('.chat-scroll');
            if (box) box.scrollTop = box.scrollHeight;

            var textarea = document.getElementById('chat-body');
            document.querySelectorAll('.quick-topic').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    if (!textarea) return;
                    textarea.value = btn.dataset.text;
                    textarea.focus();
                });
            });
        });
    </script>
@endsection