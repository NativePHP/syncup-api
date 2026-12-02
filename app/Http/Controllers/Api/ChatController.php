<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Chat;
use App\Models\Message;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function index(Request $request): array
    {
        $user = $request->user();

        $chats = $user->chats()
            ->with(['latestMessage.user', 'participants'])
            ->get()
            ->sortByDesc(fn (Chat $chat) => $chat->latestMessage?->created_at)
            ->values();

        return [
            'data' => $chats->map(fn (Chat $chat) => [
                'id' => $chat->id,
                'name' => $chat->displayNameFor($user),
                'is_group' => $chat->isGroup(),
                'has_unread' => $chat->hasUnreadFor($user),
                'last_message' => $chat->latestMessage
                    ? $this->message($chat->latestMessage, withSender: true)
                    : null,
            ])->all(),
            'meta' => [
                'current_user_id' => $user->id,
            ],
        ];
    }

    public function show(Request $request, Chat $chat): array
    {
        abort_unless($chat->participants->contains($request->user()), 403);

        $chat->load([
            'messages' => fn ($query) => $query->oldest(),
            'participants',
        ]);

        return [
            'data' => [
                'id' => $chat->id,
                'name' => $chat->displayNameFor($request->user()),
                'is_group' => $chat->isGroup(),
                'messages' => $chat->messages
                    ->map(fn (Message $message) => $this->message($message))
                    ->all(),
            ],
            'meta' => [
                'current_user_id' => $request->user()->id,
            ],
        ];
    }

    private function message(Message $message, bool $withSender = false): array
    {
        $payload = [
            'id' => $message->id,
            'chat_id' => $message->chat_id,
            'user_id' => $message->user_id,
            'body' => $message->body,
            'created_at' => $message->created_at->toIso8601String(),
        ];

        if ($withSender) {
            $payload['sender_name'] = $message->user->name;
        }

        return $payload;
    }
}
