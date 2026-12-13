<?php

namespace App\Http\Controllers\Dashboard;

use App\Events\MessageCreated;
use App\Http\Controllers\Controller;
use App\Models\Conversation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ConversationMessageController extends Controller
{
    public function store(Request $request, Conversation $conversation): JsonResponse
    {
        $validated = $request->validate([
            'content' => ['required', 'string', 'max:5000'],
        ], [
            'content.required' => 'Vui lòng nhập nội dung tin nhắn.',
            'content.max' => 'Tin nhắn không được vượt quá 5000 ký tự.',
        ]);

        $userId = (int) $request->user()->getAuthIdentifier();

        $message = DB::transaction(function () use ($conversation, $userId, $validated) {
            $lockedConversation = Conversation::query()
                ->lockForUpdate()
                ->findOrFail($conversation->getKey());

            abort_unless(
                $lockedConversation->assigned_to === null
                || (int) $lockedConversation->assigned_to === $userId,
                403,
                'Hội thoại này đang được nhân viên khác phụ trách.',
            );

            abort_if(
                $lockedConversation->status === 'closed',
                409,
                'Hội thoại đã đóng và không nhận thêm phản hồi.',
            );

            $lockedConversation->update([
                'assigned_to' => $userId,
                'ai_enabled' => false,
                'last_message' => $validated['content'],
                'last_message_at' => now(),
            ]);

            return $lockedConversation->messages()->create([
                'sender_id' => $userId,
                'sender_type' => 'staff',
                'message_type' => 'text',
                'content' => $validated['content'],
            ])->load('sender');
        });

        broadcast(new MessageCreated($message))->toOthers();

        return response()->json([
            'success' => true,
            'message' => [
                'id' => $message->id,
                'sender_id' => $message->sender_id,
                'sender_type' => $message->sender_type,
                'sender_name' => $message->sender?->name,
                'content' => $message->content,
                'created_at' => $message->created_at?->toISOString(),
            ],
        ], 201);
    }
}
