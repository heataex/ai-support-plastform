<?php

namespace App\Http\Controllers\Api;

use App\Events\MessageCreated;
use App\Http\Controllers\Controller;
use App\Jobs\GenerateAiReply;
use App\Models\Conversation;
use App\Models\Visitor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MessageController extends Controller
{
    public function store(Request $request, Conversation $conversation)
    {
        // 1. Validate nội dung
        $validated = $request->validate([
            'content' => ['required', 'string', 'max:5000'],
        ]);

        // 2. Xác thực Visitor Token
        $token = $request->bearerToken();

        if (! $token) {
            return response()->json([
                'success' => false,
                'message' => 'Visitor token không hợp lệ.',
            ], 401);
        }

        $visitor = Visitor::query()
            ->where('token_hash', hash('sha256', $token))
            ->first();

        if (! $visitor) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy visitor.',
            ], 401);
        }

        // 3. Kiểm tra quyền sở hữu và lưu tin nhắn
        $message = DB::transaction(function () use ($conversation, $visitor, $validated) {
            $lockedConversation = Conversation::query()
                ->lockForUpdate()
                ->findOrFail($conversation->getKey());

            abort_unless(
                (int) $lockedConversation->visitor_id === (int) $visitor->id
                && (int) $lockedConversation->website_id === (int) $visitor->website_id,
                403,
                'Bạn không có quyền truy cập cuộc hội thoại này.'
            );

            abort_if(
                $lockedConversation->status === 'closed',
                409,
                'Hội thoại đã đóng. Tin nhắn này cần được gửi trong một cuộc trò chuyện mới.'
            );

            $message = $lockedConversation->messages()->create([
                'sender_id' => null,
                'sender_type' => 'visitor',
                'message_type' => 'text',
                'content' => $validated['content'],
            ]);

            $lockedConversation->update([
                'last_message' => $validated['content'],
                'last_message_at' => now(),
            ]);

            $visitor->update([
                'last_seen_at' => now(),
            ]);

            return $message;
        });

        // 5. Phát sự kiện realtime
        broadcast(new MessageCreated($message))->toOthers();

        if ($conversation->fresh()?->ai_enabled) {
            GenerateAiReply::dispatch($message->id)->afterCommit();
        }

        // 6. Trả kết quả
        return response()->json([
            'success' => true,
            'message' => $message,
        ], 201);
    }
}
