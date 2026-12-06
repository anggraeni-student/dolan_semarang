<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ChatConversation extends Model
{
    protected $fillable = ['user_id', 'guest_token', 'guest_name', 'last_message_at'];

    protected $casts = ['last_message_at' => 'datetime'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function messages(): HasMany
    {
        return $this->hasMany(ChatMessage::class, 'conversation_id');
    }

    public function latestMessage(): HasMany
    {
        return $this->hasMany(ChatMessage::class, 'conversation_id')->latestOfMany();
    }

    public function displayName(): string
    {
        return $this->user?->name ?? ($this->guest_name ?: 'Pengunjung');
    }

    public function unreadCountFor(?User $viewer): int
    {
        $query = $this->messages()->whereNull('read_at');

        if (!$viewer) {
            return (int) $query->whereNotNull('sender_id')->count();
        }

        if ($viewer->is_admin) {
            return (int) $query->where(function ($q) {
                $q->whereNull('sender_id')
                  ->orWhere('sender_id', $this->user_id);
            })->count();
        }

        return (int) $query->where(function ($q) use ($viewer) {
            $q->whereNull('sender_id')
              ->orWhere('sender_id', '!=', $viewer->id);
        })->count();
    }

    public function markReadFor(?User $viewer): void
    {
        $query = $this->messages()->whereNull('read_at');

        if (!$viewer) {
            $query->whereNotNull('sender_id')->update(['read_at' => now()]);
            return;
        }

        if ($viewer->is_admin) {
            $query->where(function ($q) {
                $q->whereNull('sender_id')
                  ->orWhere('sender_id', $this->user_id);
            })->update(['read_at' => now()]);
            return;
        }

        $query->where('sender_id', '!=', $viewer->id)->update(['read_at' => now()]);
    }

    public static function mergeGuestHistory(User $user, ?string $guestToken): void
    {
        if (!$guestToken) {
            return;
        }

        $guestConv = self::where('guest_token', $guestToken)->first();
        if (!$guestConv) {
            return;
        }

        $userConv = self::where('user_id', $user->id)->first();

        if ($userConv) {
            $guestConv->messages()->whereNull('sender_id')->update(['sender_id' => $user->id]);
            $guestConv->messages()->update(['conversation_id' => $userConv->id]);

            if ($guestConv->last_message_at && (!$userConv->last_message_at || $guestConv->last_message_at->gt($userConv->last_message_at))) {
                $userConv->update(['last_message_at' => $guestConv->last_message_at]);
            }

            $guestConv->delete();
        } else {
            $guestConv->messages()->whereNull('sender_id')->update(['sender_id' => $user->id]);
            $guestConv->update([
                'user_id' => $user->id,
                'guest_token' => null,
                'guest_name' => null,
            ]);
        }
    }
}