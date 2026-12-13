<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ConversationController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $this->validatedFilters($request);
        $conversations = $this->conversationList($filters);
        $selectedConversation = $conversations->first();
        $messages = $selectedConversation ? $this->conversationMessages($selectedConversation) : null;

        return view('dashboard.conversations.index', [
            'conversations' => $conversations,
            'selectedConversation' => $selectedConversation,
            'messages' => $messages,
            'filters' => $filters,
            'statusCounts' => $this->statusCounts(),
            'archivedCount' => $this->archivedCount(),
            'statusOptions' => Conversation::STATUSES + ['archived' => 'Đã lưu trữ'],
            'availableStaff' => $this->availableStaff($request, $selectedConversation),
        ]);
    }

    public function show(Request $request, Conversation $conversation): View
    {
        $filters = $this->validatedFilters($request);
        $conversations = $this->conversationList($filters);

        $conversation->load(['visitor', 'customer', 'website', 'assignedStaff'])
            ->loadCount('messages');

        return view('dashboard.conversations.show', [
            'conversation' => $conversation,
            'conversations' => $conversations,
            'filters' => $filters,
            'messages' => $this->conversationMessages($conversation),
            'statusCounts' => $this->statusCounts(),
            'archivedCount' => $this->archivedCount(),
            'statusOptions' => Conversation::STATUSES + ['archived' => 'Đã lưu trữ'],
            'availableStaff' => $this->availableStaff($request, $conversation),
        ]);
    }

    /**
     * @return array{q?: string|null, status?: string|null}
     */
    private function validatedFilters(Request $request): array
    {
        return $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(array_merge(array_keys(Conversation::STATUSES), ['archived']))],
        ], [
            'q.max' => 'Từ khóa tìm kiếm không được vượt quá 100 ký tự.',
            'status.in' => 'Trạng thái hội thoại không hợp lệ.',
        ]);
    }

    /**
     * @param  array{q?: string|null, status?: string|null}  $filters
     */
    private function conversationQuery(array $filters): Builder
    {
        $query = Conversation::query()
            ->with(['visitor', 'customer', 'website', 'assignedStaff'])
            ->withCount('messages')
            ->orderByDesc('last_message_at')
            ->orderByDesc('created_at');

        if (($filters['status'] ?? null) === 'archived') {
            $query->withTrashed()->whereNotNull('archived_at');
        } elseif (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        $search = trim($filters['q'] ?? '');

        if ($search !== '') {
            $query->where(function (Builder $query) use ($search): void {
                $searchTerm = '%'.$search.'%';

                $query->where('title', 'like', $searchTerm)
                    ->orWhere('last_message', 'like', $searchTerm)
                    ->orWhereHas('visitor', function (Builder $visitorQuery) use ($searchTerm): void {
                        $visitorQuery->where('name', 'like', $searchTerm)
                            ->orWhere('email', 'like', $searchTerm);
                    })
                    ->orWhereHas('customer', function (Builder $customerQuery) use ($searchTerm): void {
                        $customerQuery->where('name', 'like', $searchTerm)
                            ->orWhere('email', 'like', $searchTerm);
                    })
                    ->orWhereHas('website', function (Builder $websiteQuery) use ($searchTerm): void {
                        $websiteQuery->where('name', 'like', $searchTerm)
                            ->orWhere('domain', 'like', $searchTerm);
                    });
            });
        }

        return $query;
    }

    /**
     * @param  array{q?: string|null, status?: string|null}  $filters
     */
    private function conversationList(array $filters): LengthAwarePaginator
    {
        return $this->conversationQuery($filters)
            ->paginate(15, ['*'], 'list_page')
            ->withQueryString();
    }

    private function conversationMessages(Conversation $conversation): LengthAwarePaginator
    {
        $messages = $conversation->messages()
            ->with('sender')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(40)
            ->withQueryString();

        $messages->setCollection($messages->getCollection()->reverse()->values());

        return $messages;
    }

    private function statusCounts(): Collection
    {
        return Conversation::query()
            ->select('status')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');
    }

    private function archivedCount(): int
    {
        return Conversation::onlyTrashed()->count();
    }

    /**
     * @return EloquentCollection<int, User>
     */
    private function availableStaff(Request $request, ?Conversation $conversation): EloquentCollection
    {
        if (! $request->user()->isAdmin() || $conversation === null) {
            return new EloquentCollection;
        }

        return User::query()
            ->where('role', 'staff')
            ->where('website_id', $conversation->website_id)
            ->orderBy('name')
            ->get();
    }
}
