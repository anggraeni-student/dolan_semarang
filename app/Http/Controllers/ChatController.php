<?php

namespace App\Http\Controllers;

use App\Models\ChatConversation;
use App\Models\ChatMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ChatController extends Controller
{
    public const GUEST_COOKIE = 'ds_guest_chat_token';

    public function index(Request $request): View
    {
        $user = $request->user();

        if ($user?->is_admin) {
            $conversations = ChatConversation::with('user')
                ->withCount('messages')
                ->orderByDesc('last_message_at')
                ->get();

            $active = $conversations->firstWhere('id', (int) $request->query('c')) ?? $conversations->first();
        } elseif ($user) {
            $active = ChatConversation::firstOrCreate(
                ['user_id' => $user->id],
                ['last_message_at' => now()]
            )->load('user');

            $conversations = collect([$active]);
        } else {
            $token = $request->cookie(self::GUEST_COOKIE);
            if (!$token) {
                $token = Str::random(40);
                Cookie::queue(self::GUEST_COOKIE, $token, 60 * 24 * 30);
            }

            $active = ChatConversation::firstOrCreate(
                ['guest_token' => $token],
                ['last_message_at' => now()]
            );

            $conversations = collect([$active]);
        }

        if ($active) {
            $active->markReadFor($user);
            $active->load(['messages' => fn ($q) => $q->oldest(), 'messages.sender', 'user']);
        }

        return view('chat.index', [
            'conversations' => $conversations,
            'active' => $active,
            'unreadCounts' => $conversations
                ->mapWithKeys(fn ($c) => [$c->id => $c->unreadCountFor($user)])
                ->all(),
        ]);
    }

    public function send(Request $request, ChatConversation $conversation): RedirectResponse
    {
        $user = $request->user();
        $token = $request->cookie(self::GUEST_COOKIE);

        $canAccess = $user
            ? ($user->is_admin || $conversation->user_id === $user->id)
            : ($token && $conversation->guest_token === $token);

        abort_unless($canAccess, 403);

        $validated = $request->validate([
            'body' => 'required|string|min:1|max:2000',
            'guest_name' => 'nullable|string|max:60',
        ], [
            'body.required' => 'Tulis pesan dulu.',
            'body.max' => 'Pesan maksimal 2000 karakter.',
        ]);

        if (!$user && !empty($validated['guest_name'])) {
            $conversation->update(['guest_name' => trim($validated['guest_name'])]);
        }

        $isWarning = (bool) ($user?->is_admin && $request->boolean('is_warning'));

        ChatMessage::create([
            'conversation_id' => $conversation->id,
            'sender_id' => $user?->id,
            'body' => $validated['body'],
            'is_warning' => $isWarning,
        ]);

        $conversation->update(['last_message_at' => now()]);

        return redirect()
            ->route('chat.index', $user?->is_admin ? ['c' => $conversation->id] : [])
            ->with('success', $isWarning ? 'Peringatan resmi terkirim.' : 'Pesan terkirim.');
    }
}