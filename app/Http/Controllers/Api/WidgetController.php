<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Visitor;
use App\Models\Website;
use App\Services\VisitorService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Broadcast;

class WidgetController extends Controller
{
    public function authorizeBroadcast(Request $request): array|JsonResponse
    {
        $token = $request->bearerToken();

        abort_unless($token, 401, 'Visitor token không hợp lệ.');

        $visitor = Visitor::query()
            ->where('token_hash', hash('sha256', $token))
            ->first();

        abort_unless($visitor, 401, 'Không tìm thấy visitor.');

        $request->setUserResolver(static fn (): Visitor => $visitor);

        return Broadcast::auth($request);
    }

    public function initialize(
        Request $request,
        VisitorService $visitorService
    ) {
        $validated = $request->validate([
            'website_key' => ['required', 'string'],
        ]);

        $website = Website::query()
            ->where('public_key', $validated['website_key'])
            ->where('is_active', true)
            ->firstOrFail();

        // Tạo visitor và cấp token
        $result = $visitorService->create($website);

        return response()->json([
            'success' => true,
            'visitor_token' => $result['token'],
            'visitor_id' => $result['visitor']->id,
        ]);
    }
}
