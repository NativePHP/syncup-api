<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Chat;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function store(Request $request, Chat $chat): array
    {
        abort_unless($chat->participants->contains($request->user()), 403);

        $validated = $request->validate([
            'body' => ['required', 'string', 'max:2000'],
        ]);

        $message = $chat->messages()->create([
            'user_id' => $request->user()->id,
            'body' => $validated['body'],
        ]);

        return [
            'data' => [
                'id' => $message->id,
                'chat_id' => $message->chat_id,
                'user_id' => $message->user_id,
                'body' => $message->body,
                'created_at' => $message->created_at->toIso8601String(),
            ],
        ];
    }
}
