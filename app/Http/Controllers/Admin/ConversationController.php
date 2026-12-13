<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ConversationController extends Controller
{
    public function updateStatus(Request $request, Conversation $conversation): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(array_keys(Conversation::STATUSES))],
        ], [], [
            'status' => 'trạng thái',
        ]);

        DB::transaction(function () use ($conversation, $validated): void {
            $lockedConversation = Conversation::query()
                ->lockForUpdate()
                ->findOrFail($conversation->getKey());

            $lockedConversation->update([
                'status' => $validated['status'],
            ]);
        });

        return back()->with('status', 'Đã cập nhật trạng thái hội thoại.');
    }

    public function assign(Request $request, Conversation $conversation): RedirectResponse
    {
        $validated = $request->validate([
            'assigned_to' => [
                'present',
                'nullable',
                'integer',
                Rule::exists('users', 'id')->where(function (Builder $query) use ($conversation): void {
                    $query->where('role', 'staff')
                        ->where('website_id', $conversation->website_id);
                }),
            ],
        ], [], [
            'assigned_to' => 'nhân viên',
        ]);

        DB::transaction(function () use ($conversation, $validated): void {
            $lockedConversation = Conversation::query()
                ->lockForUpdate()
                ->findOrFail($conversation->getKey());

            $lockedConversation->update([
                'assigned_to' => $validated['assigned_to'],
                'ai_enabled' => $validated['assigned_to'] === null
                    ? $lockedConversation->ai_enabled
                    : false,
            ]);
        });

        return back()->with('status', 'Đã cập nhật nhân viên phụ trách.');
    }

    public function updateAi(Request $request, Conversation $conversation): RedirectResponse
    {
        $validated = $request->validate([
            'ai_enabled' => ['required', 'boolean'],
        ], [], [
            'ai_enabled' => 'trạng thái AI',
        ]);

        $enabled = (bool) $validated['ai_enabled'];
        $updated = DB::transaction(function () use ($conversation, $enabled): bool {
            $lockedConversation = Conversation::query()
                ->lockForUpdate()
                ->findOrFail($conversation->getKey());

            if ($enabled && $lockedConversation->assigned_to !== null) {
                return false;
            }

            $lockedConversation->update(['ai_enabled' => $enabled]);

            return true;
        });

        if (! $updated) {
            return back()->withErrors([
                'ai_enabled' => 'Hãy bỏ phân công nhân viên trước khi bật AI.',
            ]);
        }

        return back()->with('status', $enabled ? 'Đã bật AI cho hội thoại.' : 'Đã tắt AI cho hội thoại.');
    }

    public function archive(Conversation $conversation): RedirectResponse
    {
        DB::transaction(function () use ($conversation): void {
            $lockedConversation = Conversation::query()
                ->lockForUpdate()
                ->findOrFail($conversation->getKey());

            $lockedConversation->update([
                'status' => 'closed',
            ]);
            $lockedConversation->delete();
        });

        return redirect()
            ->route('dashboard.conversations.index', ['status' => 'archived'])
            ->with('status', 'Đã lưu trữ hội thoại.');
    }

    public function restore(Conversation $conversation): RedirectResponse
    {
        abort_unless($conversation->trashed(), 404);

        DB::transaction(function () use ($conversation): void {
            $lockedConversation = Conversation::withTrashed()
                ->lockForUpdate()
                ->findOrFail($conversation->getKey());

            $lockedConversation->restore();
        });

        return redirect()
            ->route('dashboard.conversations.index')
            ->with('status', 'Đã khôi phục hội thoại.');
    }
}
