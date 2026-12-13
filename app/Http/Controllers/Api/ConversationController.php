<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Visitor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ConversationController extends Controller
{
    public function start(Request $request)
    {
        // 1. Lấy Visitor Token
        $token = $request->bearerToken();

        if (! $token) {
            return response()->json([
                'success' => false,
                'message' => 'Visitor token không hợp lệ.',
            ], 401);
        }

        // 2. Xác thực Visitor
        $visitor = Visitor::query()
            ->with('website')
            ->where('token_hash', hash('sha256', $token))
            ->first();

        if (! $visitor || ! $visitor->website?->is_active) {
            return response()->json([
                'success' => false,
                'message' => 'Visitor không hợp lệ.',
            ], 401);
        }

        $visitor->update([
            'last_seen_at' => now(),
        ]);

        // 3. Tìm cuộc hội thoại đang mở
        $conversation = Conversation::query()
            ->where('visitor_id', $visitor->id)
            ->where('website_id', $visitor->website_id)
            ->whereIn('status', ['open', 'pending'])
            ->latest('id')
            ->first();

        // 4. Nếu chưa có thì tạo mới
        if (! $conversation) {
            $conversation = DB::transaction(function () use ($visitor) {
                return Conversation::create([
                    'uuid' => (string) Str::uuid(),
                    'website_id' => $visitor->website_id,
                    'visitor_id' => $visitor->id,
                    'customer_id' => null,
                    'assigned_to' => null,
                    'title' => null,
                    'status' => 'open',
                    'priority' => 'normal',
                    'ai_enabled' => true,
                ]);
            });
        }

        // 5. Trả dữ liệu về Widget
        return response()->json([
            'success' => true,
            'conversation' => [
                'id' => $conversation->id,
                'uuid' => $conversation->uuid,
                'status' => $conversation->status,
            ],
        ]);
    }
}
