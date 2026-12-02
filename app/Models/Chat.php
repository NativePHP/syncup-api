<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Chat extends Model
{
    protected $fillable = ['name'];

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class);
    }

    public function latestMessage(): HasOne
    {
        return $this->hasOne(Message::class)->latestOfMany();
    }

    public function participants(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'chat_participants')
            ->withPivot(['joined_at', 'last_read_at']);
    }

    // A named chat is a group. An unnamed one is 1:1, so it shows the other person.
    public function isGroup(): bool
    {
        return $this->name !== null;
    }

    public function displayNameFor(User $user): string
    {
        return $this->name
            ?? $this->participants->firstWhere('id', '!=', $user->id)?->name
            ?? 'Unknown';
    }

    public function hasUnreadFor(User $user): bool
    {
        $latest = $this->latestMessage;

        if (! $latest || $latest->user_id === $user->id) {
            return false;
        }

        $lastRead = $this->participants->firstWhere('id', $user->id)?->pivot->last_read_at;

        return ! $lastRead || $latest->created_at->gt($lastRead);
    }
}
