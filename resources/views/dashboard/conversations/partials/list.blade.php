@php
    $activeStatus = $filters['status'] ?? '';
    $statusTabs = ['' => 'Tất cả'] + $statusOptions;
    $activeConversationId = isset($conversation) ? $conversation->id : ($selectedConversation?->id);
@endphp

<aside class="flex h-full min-h-0 flex-col border-b border-[var(--app-line)] bg-[var(--app-paper)] lg:w-[420px] lg:shrink-0 lg:border-b-0 lg:border-r">
    <header class="flex items-center justify-between gap-3 border-b border-[var(--app-line)] bg-[#fbf9f4] px-5 py-5">
        <div>
            <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-[#a9563e]">HỘP THƯ HỖ TRỢ</p>
            <h2 class="mt-1.5 text-xl font-bold tracking-tight text-[var(--app-ink)]">Cuộc trò chuyện</h2>
            <p class="mt-1 text-xs text-[var(--app-muted)]">Ưu tiên những khách đang cần bạn</p>
        </div>
        <span class="inline-flex h-10 min-w-10 items-center justify-center rounded-2xl bg-[var(--app-teal-soft)] px-3 text-sm font-bold text-[var(--app-teal)] ring-1 ring-inset ring-[#24766d]/10">
            {{ number_format($statusCounts->sum()) }}
        </span>
    </header>

    @if ($errors->any())
        <div class="border-b border-[#f1d0c5] bg-[var(--app-clay-soft)] px-4 py-2.5 text-xs font-medium text-[#a9563e]" role="alert">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('dashboard.conversations.index') }}" method="GET" class="flex gap-2 border-b border-[var(--app-line)] p-4">
        <input type="hidden" name="status" value="{{ $activeStatus }}">
        <label class="relative block min-w-0 flex-1">
            <span class="sr-only">Tìm hội thoại</span>
            <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                <circle cx="11" cy="11" r="7" stroke-width="1.8" />
                <path d="m16 16 4 4" stroke-width="1.8" stroke-linecap="round" />
            </svg>
            <input
                type="search"
                name="q"
                value="{{ $filters['q'] ?? '' }}"
                placeholder="Tìm khách hàng, email, nội dung..."
                class="app-control w-full bg-[#f7f5ef] py-2.5 pl-9 pr-3 text-sm transition placeholder:text-slate-400 focus:bg-white"
            >
        </label>
        <button type="submit" aria-label="Tìm kiếm" class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[var(--app-teal)] text-white shadow-sm transition hover:bg-[var(--app-teal-dark)] focus:outline-none focus:ring-2 focus:ring-[var(--app-teal)] focus:ring-offset-2">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                <circle cx="11" cy="11" r="7" stroke-width="1.8" />
                <path d="m16 16 4 4" stroke-width="1.8" stroke-linecap="round" />
            </svg>
        </button>
    </form>

    <nav class="grid grid-cols-2 gap-2 border-b border-[var(--app-line)] px-4 py-3" aria-label="Lọc trạng thái">
        @foreach ($statusTabs as $value => $label)
            @php
                $tabCount = match ($value) {
                    '' => $statusCounts->sum(),
                    'archived' => $archivedCount,
                    default => $statusCounts->get($value, 0),
                };
                $tabUrl = route('dashboard.conversations.index', [
                    'q' => $filters['q'] ?? null,
                    'status' => $value !== '' ? $value : null,
                ]);
            @endphp
            <a
                href="{{ $tabUrl }}"
                @if ($activeStatus === $value) aria-current="page" @endif
                class="inline-flex min-w-0 items-center justify-between gap-2 rounded-xl border px-3 py-2.5 text-xs font-semibold transition {{ $activeStatus === $value ? 'border-[var(--app-teal)] bg-[var(--app-teal)] text-white shadow-sm' : 'border-[var(--app-line)] bg-[#fbf9f4] text-slate-600 hover:border-[#b8d5ca] hover:bg-[var(--app-teal-soft)] hover:text-[var(--app-teal-dark)]' }} {{ $value === '' ? 'col-span-2' : '' }}"
            >
                <span class="truncate">{{ $label }}</span>
                <span class="inline-flex min-w-6 items-center justify-center rounded-full px-1.5 py-0.5 text-[10px] font-bold {{ $activeStatus === $value ? 'bg-white/15 text-white' : 'bg-white text-slate-500' }}">{{ number_format($tabCount) }}</span>
            </a>
        @endforeach
    </nav>

    <div class="flex min-h-0 flex-1 flex-col">
        <div class="flex items-center justify-between gap-2 px-5 py-3.5">
            <div>
                <h3 class="text-sm font-bold text-slate-800">
                    {{ $activeStatus !== '' ? $statusOptions[$activeStatus] : 'Tất cả cuộc trò chuyện' }}
                </h3>
                <p class="mt-0.5 text-xs text-slate-400">Sắp xếp theo hoạt động mới nhất</p>
            </div>
            <span class="rounded-full bg-[#f4f2ec] px-2.5 py-1 text-xs font-semibold text-slate-600">{{ number_format($conversations->total()) }} kết quả</span>
        </div>

        <div class="conversation-scrollbar min-h-0 flex-1 overflow-y-auto">
            @forelse ($conversations as $conversationItem)
                @php
                    $contactName = $conversationItem->visitor?->name
                        ?: ($conversationItem->customer?->name ?? 'Khách ẩn danh');
                    $statusLabel = $conversationItem->trashed()
                        ? 'Đã lưu trữ'
                        : ($statusOptions[$conversationItem->status] ?? ucfirst($conversationItem->status));
                    $statusTone = match ($conversationItem->status) {
                        'open' => 'bg-[#e8f3ef] text-[#27695f]',
                        'pending' => 'bg-[#fff1dc] text-[#985d1d]',
                        'resolved' => 'bg-[#eaf0fb] text-[#4c6484]',
                        'closed' => 'bg-slate-100 text-slate-600',
                        default => 'bg-slate-100 text-slate-600',
                    };
                    $avatarImages = ['visitor-01.webp', 'visitor-02.webp', 'visitor-05.webp', 'visitor-06.webp'];
                    $avatarImage = $avatarImages[$conversationItem->id % count($avatarImages)];
                    $conversationUrl = route('dashboard.conversations.show', [
                        'conversation' => $conversationItem,
                        'q' => $filters['q'] ?? null,
                        'status' => $activeStatus !== '' ? $activeStatus : null,
                        'list_page' => $conversations->currentPage() > 1 ? $conversations->currentPage() : null,
                    ]);
                    $isSelected = (int) $activeConversationId === (int) $conversationItem->id;
                @endphp

                <a
                    href="{{ $conversationUrl }}"
                    @if ($isSelected) aria-current="page" @endif
                    class="group flex gap-3 border-t border-[var(--app-line)] border-l-[3px] px-4 py-[17px] transition {{ $isSelected ? 'border-l-[var(--app-teal)] bg-[#edf5f1]' : 'border-l-transparent hover:bg-[#f8f6f1]' }}"
                >
                    <span class="relative h-11 w-11 shrink-0 overflow-hidden rounded-2xl shadow-sm ring-2 ring-white">
                        <img src="{{ asset('images/people/'.$avatarImage) }}" alt="" title="Ảnh chân dung minh họa" loading="lazy" class="h-full w-full object-cover">
                        @if ($conversationItem->status === 'open')
                            <span class="absolute -bottom-0.5 -right-0.5 h-3 w-3 rounded-full border-2 border-white bg-[#5b9b79]"></span>
                        @endif
                    </span>
                    <span class="min-w-0 flex-1">
                        <span class="flex items-start justify-between gap-2">
                            <span class="truncate text-sm font-bold {{ $isSelected ? 'text-[#263a3c]' : 'text-slate-900' }}">{{ $contactName }}</span>
                            <time class="shrink-0 pt-0.5 text-[11px] font-medium text-slate-400">{{ ($conversationItem->last_message_at ?? $conversationItem->updated_at)?->diffForHumans() }}</time>
                        </span>
                        <span class="mt-1.5 flex items-center gap-2">
                            <span class="inline-flex rounded-md px-2 py-0.5 text-[11px] font-bold {{ $statusTone }}">{{ $statusLabel }}</span>
                            @if (in_array($conversationItem->priority, ['urgent', 'high'], true))
                                <span class="text-[11px] font-bold text-rose-600">{{ $conversationItem->priority === 'urgent' ? 'Khẩn cấp' : 'Ưu tiên cao' }}</span>
                            @endif
                        </span>
                        @if ($conversationItem->title)
                            <span class="mt-1 block truncate text-[11px] font-semibold uppercase tracking-wide text-slate-400">{{ $conversationItem->title }}</span>
                        @endif
                        <span class="mt-1.5 block truncate text-sm leading-5 text-slate-600">{{ $conversationItem->last_message ?: 'Chưa có tin nhắn' }}</span>
                        <span class="mt-2.5 flex items-center gap-2 text-xs text-slate-400">
                            <span class="truncate">{{ $conversationItem->website?->domain ?? $conversationItem->website?->name ?? 'Chưa gắn website' }}</span>
                            <span aria-hidden="true">·</span>
                            <span class="shrink-0">{{ number_format($conversationItem->messages_count) }} tin nhắn</span>
                        </span>
                    </span>
                </a>
            @empty
                <div class="px-5 py-14 text-center">
                    <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-[var(--app-teal-soft)] text-[var(--app-teal)]">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                            <path d="M20 11.5a7.5 7.5 0 0 1-7.5 7.5H5l1.8-3.6A7.5 7.5 0 1 1 20 11.5Z" stroke-width="1.7" stroke-linejoin="round" />
                            <path d="M8.5 11.5h7" stroke-width="1.7" stroke-linecap="round" />
                        </svg>
                    </span>
                    <p class="mt-4 text-sm font-bold text-slate-800">
                        {{ ($filters['q'] ?? '') !== '' || $activeStatus !== '' ? 'Không tìm thấy hội thoại' : 'Chưa có hội thoại nào' }}
                    </p>
                    <p class="mt-1 text-xs leading-5 text-slate-500">
                        {{ ($filters['q'] ?? '') !== '' || $activeStatus !== '' ? 'Thử từ khóa khác hoặc xóa bộ lọc.' : 'Các cuộc trò chuyện mới sẽ xuất hiện tại đây.' }}
                    </p>
                    @if (($filters['q'] ?? '') !== '' || $activeStatus !== '')
                        <a href="{{ route('dashboard.conversations.index') }}" class="mt-3 inline-flex text-xs font-semibold text-[var(--app-teal)] hover:text-[var(--app-teal-dark)]">Xóa bộ lọc</a>
                    @endif
                </div>
            @endforelse
        </div>

        @if ($conversations->hasPages())
            <div class="flex items-center justify-between border-t border-slate-100 px-4 py-3">
                @if ($conversations->previousPageUrl())
                    <a href="{{ $conversations->previousPageUrl() }}" class="rounded-lg px-3 py-2 text-xs font-semibold text-slate-600 transition hover:bg-[#f4f2ec] hover:text-[var(--app-teal)]">← Trước</a>
                @else
                    <span class="px-3 py-2 text-xs font-medium text-slate-300">← Trước</span>
                @endif
                <span class="text-xs font-medium text-slate-400">Trang {{ $conversations->currentPage() }} / {{ $conversations->lastPage() }}</span>
                @if ($conversations->nextPageUrl())
                    <a href="{{ $conversations->nextPageUrl() }}" class="rounded-lg px-3 py-2 text-xs font-semibold text-slate-600 transition hover:bg-[#f4f2ec] hover:text-[var(--app-teal)]">Tiếp →</a>
                @else
                    <span class="px-3 py-2 text-xs font-medium text-slate-300">Tiếp →</span>
                @endif
            </div>
        @endif
    </div>
</aside>
