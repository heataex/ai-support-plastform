<?php

use App\Models\User;
use App\Models\Visitor;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\DB;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (string) $user->id === (string) $id;
});

Broadcast::channel('conversation.{conversationId}', function ($user, int $conversationId): bool {
    if (! $user instanceof User) {
        return false;
    }

    return DB::table('conversations')
        ->where('id', $conversationId)
        ->where(function (Builder $query) use ($user): void {
            $query->whereNull('assigned_to')
                ->orWhere('customer_id', $user->id)
                ->orWhere('assigned_to', $user->id);
        })
        ->exists();
});

Broadcast::channel('visitor-conversation.{conversationUuid}', function ($user, string $conversationUuid): bool {
    if (! $user instanceof Visitor) {
        return false;
    }

    return $user->conversations()
        ->where('uuid', $conversationUuid)
        ->exists();
});
