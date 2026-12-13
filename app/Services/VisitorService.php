<?php

namespace App\Services;


use App\Models\Visitor;
use App\Models\Website;
use Illuminate\Support\Str;


class VisitorService
{
    public function create(Website $website) : array
    {
        $token = Str::random(64);
        $tokenHash = hash('sha256', $token);

        $visitor = Visitor::create([
            'website_id' => $website->id,
            'token_hash' => $tokenHash,
            'last_seen_at' => now(),
        ]);

        return [
            'visitor' => $visitor,
            'token' => $token,
        ];
    }

    public function resolve(Website $website, string $token) : ?Visitor
    {
        $visitor = $website->visitors()->where('token_hash', hash('sha256', $token))->first();

        if (!$visitor) {
            return null;
        }

        $visitor->update(
            ['last_seen_at' => now(),
            ]
        );

        return $visitor;
    }


public function initialize(
    Request $request,
    VisitorService $visitorService
) {
    $validated = $request->validate([
        'website_key' => ['required', 'string'],
    ]);

    // 1. Xác thực Website bằng Public Key
    $website = Website::query()
        ->where('public_key', $validated['website_key'])
        ->where('is_active', true)
        ->first();

    if (!$website) {
        return response()->json([
            'success' => false,
            'message' => 'Website không hợp lệ hoặc đã bị vô hiệu hóa.',
        ], 404);
    }

    // 2. Lấy Visitor Token nếu trình duyệt đã có
    $token = $request->bearerToken();

    $visitor = null;

    // 3. Thử nhận diện Visitor cũ
    if ($token) {
        $visitor = $visitorService->resolve($website, $token);
    }

    // 4. Nếu chưa có Visitor hợp lệ thì tạo mới
    if (!$visitor) {
        $result = $visitorService->create($website);

        $visitor = $result['visitor'];
        $token = $result['token'];
    }

    // 5. Trả thông tin về Widget
    return response()->json([
        'success' => true,
        'visitor_token' => $token,
        'visitor_id' => $visitor->id,
    ]);
}

    

}
