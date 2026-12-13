@php
    $contactName = $conversation->visitor?->name
        ?: ($conversation->customer?->name ?? 'Khách ẩn danh');
    $contactEmail = $conversation->visitor?->email
        ?: $conversation->customer?->email;
    $statusLabel = $conversation->trashed()
        ? 'Đã lưu trữ'
        : ($statusOptions[$conversation->status] ?? ucfirst($conversation->status));
    $statusTone = match ($conversation->status) {
        'open' => 'bg-[#e8f3ef] text-[#27695f] ring-[#24766d]/10',
        'pending' => 'bg-[#fff1dc] text-[#985d1d] ring-[#d3a54f]/20',
        'resolved' => 'bg-[#eaf0fb] text-[#4c6484] ring-[#557895]/10',
        'closed' => 'bg-slate-100 text-slate-600 ring-slate-500/10',
        default => 'bg-slate-100 text-slate-600 ring-slate-500/10',
    };
    [$priorityLabel, $priorityTone] = match ($conversation->priority) {
        'urgent' => ['Khẩn cấp', 'bg-rose-50 text-rose-700 ring-rose-600/10'],
        'high' => ['Ưu tiên cao', 'bg-orange-50 text-orange-700 ring-orange-600/10'],
        'low' => ['Thấp', 'bg-slate-100 text-slate-600 ring-slate-500/10'],
        default => ['Bình thường', 'bg-[#edf2ef] text-[#45615d] ring-[#24766d]/10'],
    };
    $avatarImages = ['visitor-01.webp', 'visitor-02.webp', 'visitor-05.webp', 'visitor-06.webp'];
    $avatarImage = $avatarImages[$conversation->id % count($avatarImages)];
@endphp

<section class="flex h-full min-h-0 min-w-0 flex-1 flex-col bg-[var(--app-paper)]">
    <header class="z-10 shrink-0 border-b border-[var(--app-line)] bg-[var(--app-paper)] px-4 py-4 sm:px-7">
        <div class="flex min-w-0 items-center gap-3">
            <a href="{{ route('dashboard.conversations.index', ['q' => $filters['q'] ?? null, 'status' => $filters['status'] ?? null, 'list_page' => request('list_page')]) }}" class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-[var(--app-line)] text-slate-500 transition hover:border-[#b8d5ca] hover:bg-[var(--app-teal-soft)] hover:text-[var(--app-teal)] lg:hidden" aria-label="Quay lại danh sách hội thoại">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                    <path d="m15 18-6-6 6-6" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </a>
            <span class="h-12 w-12 shrink-0 overflow-hidden rounded-2xl shadow-sm ring-4 ring-[#f5f2eb]">
                <img src="{{ asset('images/people/'.$avatarImage) }}" alt="" title="Ảnh chân dung minh họa" class="h-full w-full object-cover">
            </span>
            <div class="min-w-0 flex-1">
                <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
                    <h2 class="truncate text-xl font-bold tracking-tight text-[var(--app-ink)]">{{ $contactName }}</h2>
                    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-bold ring-1 ring-inset {{ $statusTone }}">
                        <span class="h-1.5 w-1.5 rounded-full {{ $conversation->status === 'open' ? 'bg-[#24766d]' : ($conversation->status === 'pending' ? 'bg-[#d3a54f]' : ($conversation->status === 'resolved' ? 'bg-[#557895]' : 'bg-slate-400')) }}"></span>
                        {{ $statusLabel }}
                    </span>
                    <span class="inline-flex items-center rounded-full px-2.5 py-1 text-[11px] font-bold ring-1 ring-inset {{ $priorityTone }}">{{ $priorityLabel }}</span>
                </div>
                <p class="mt-1 truncate text-[13px] text-slate-500">
                    {{ $contactEmail ?: 'Khách chưa cung cấp email' }}
                    <span class="mx-1 text-slate-300">·</span>
                    {{ $conversation->website?->domain ?? $conversation->website?->name ?? 'Chưa gắn website' }}
                </p>
                @if ($conversation->title)
                    <p class="mt-1 truncate text-xs font-medium text-slate-600">Chủ đề: {{ $conversation->title }}</p>
                @endif
            </div>
            <div class="hidden shrink-0 rounded-xl bg-[#f5f2eb] px-3 py-2 text-right sm:block">
                <p id="conversation-message-count" data-count="{{ $conversation->messages_count }}" class="text-base font-bold leading-tight text-slate-800">{{ number_format($conversation->messages_count) }}</p>
                <p class="mt-0.5 text-[10px] font-medium uppercase tracking-wide text-slate-400">tin nhắn</p>
            </div>
        </div>
        <div class="mt-3 flex flex-wrap items-center gap-x-5 gap-y-2 border-t border-[var(--app-line)] pt-3 text-xs text-slate-500">
            <span class="inline-flex items-center gap-1.5">
                <span id="assigned-staff-avatar" class="flex h-6 w-6 items-center justify-center rounded-full bg-[var(--app-teal-soft)] text-[10px] font-bold text-[var(--app-teal)] ring-1 ring-inset ring-[#24766d]/15">
                    {{ $conversation->assignedStaff ? \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($conversation->assignedStaff->name, 0, 1)) : '?' }}
                </span>
                <span>Phụ trách:</span>
                <span id="assigned-staff-name" class="font-semibold text-slate-700">{{ $conversation->assignedStaff?->name ?? 'Chưa phân công' }}</span>
            </span>
            <span class="hidden text-slate-400 sm:inline">Tạo lúc {{ $conversation->created_at?->format('d/m/Y, H:i') }}</span>
            <span class="ml-auto inline-flex items-center gap-2 rounded-full bg-[#fff4df] px-2.5 py-1 text-[11px]">
                <span id="conversation-realtime-indicator" class="h-2 w-2 rounded-full bg-[#d3a54f]"></span>
                <span id="conversation-realtime-status" class="font-semibold text-[#985d1d]" role="status">Đang kết nối...</span>
            </span>
        </div>
    </header>

    @if (auth()->user()->isAdmin())
        @if ($conversation->trashed())
            <div class="flex shrink-0 flex-wrap items-center justify-between gap-3 border-b border-[var(--app-line)] bg-[#fbf9f4] px-5 py-3 sm:px-7">
                <p class="text-sm font-semibold text-slate-600">Hội thoại đã lưu trữ; lịch sử tin nhắn vẫn được giữ lại.</p>
                <form method="POST" action="{{ route('admin.conversations.restore', $conversation) }}">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="app-button-primary">Khôi phục hội thoại</button>
                </form>
            </div>
        @else
            <div class="shrink-0 space-y-3 border-b border-[var(--app-line)] bg-[#fbf9f4] px-5 py-4 sm:px-7">
                @include('admin.partials.feedback')

                <div class="grid gap-3 md:grid-cols-2">
                    <form method="POST" action="{{ route('admin.conversations.status', $conversation) }}" class="flex min-w-0 items-end gap-2">
                        @csrf
                        @method('PATCH')
                        <label class="min-w-0 flex-1">
                            <span class="mb-1 block text-xs font-bold text-slate-600">Trạng thái</span>
                            <select name="status" class="app-control w-full text-sm">
                                @foreach ($statusOptions as $value => $label)
                                    @if ($value !== 'archived')
                                        <option value="{{ $value }}" @selected($conversation->status === $value)>{{ $label }}</option>
                                    @endif
                                @endforeach
                            </select>
                            @error('status') <span class="mt-1 block text-xs text-rose-600">{{ $message }}</span> @enderror
                        </label>
                        <button type="submit" class="app-button-secondary shrink-0">Lưu</button>
                    </form>

                    <form method="POST" action="{{ route('admin.conversations.assignment', $conversation) }}" class="flex min-w-0 items-end gap-2">
                        @csrf
                        @method('PATCH')
                        <label class="min-w-0 flex-1">
                            <span class="mb-1 block text-xs font-bold text-slate-600">Nhân viên phụ trách</span>
                            <select name="assigned_to" class="app-control w-full text-sm">
                                <option value="" @selected(old('assigned_to', $conversation->assigned_to) === null)>Chưa phân công</option>
                                @foreach ($availableStaff as $staffOption)
                                    <option value="{{ $staffOption->id }}" @selected((string) old('assigned_to', $conversation->assigned_to) === (string) $staffOption->id)>{{ $staffOption->name }}</option>
                                @endforeach
                            </select>
                            @error('assigned_to') <span class="mt-1 block text-xs text-rose-600">{{ $message }}</span> @enderror
                        </label>
                        <button type="submit" class="app-button-secondary shrink-0">Giao</button>
                    </form>
                </div>

                <form method="POST" action="{{ route('admin.conversations.ai', $conversation) }}" class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-[var(--app-line)] bg-white px-3 py-3">
                    @csrf
                    @method('PATCH')
                    <div>
                        <p class="text-sm font-bold text-slate-700">Trợ lý AI: {{ $conversation->ai_enabled ? 'Đang bật' : 'Đang tắt' }}</p>
                        <p class="mt-1 text-xs text-slate-500">
                            @if ($conversation->assigned_to !== null)
                                AI tự tắt khi đã giao nhân viên phụ trách.
                            @else
                                AI chỉ trả lời dựa trên FAQ đang hoạt động của website này.
                            @endif
                        </p>
                        @error('ai_enabled') <span class="mt-1 block text-xs text-rose-600">{{ $message }}</span> @enderror
                    </div>
                    <input type="hidden" name="ai_enabled" value="{{ $conversation->ai_enabled ? '0' : '1' }}">
                    <button type="submit" @disabled($conversation->assigned_to !== null && ! $conversation->ai_enabled) class="app-button-secondary shrink-0 disabled:cursor-not-allowed disabled:opacity-50">
                        {{ $conversation->ai_enabled ? 'Tắt AI' : 'Bật AI' }}
                    </button>
                </form>

                <form method="POST" action="{{ route('admin.conversations.archive', $conversation) }}" onsubmit="return confirm('Lưu trữ hội thoại này? Tin nhắn sẽ được giữ lại và có thể khôi phục.')">
                    @csrf
                    <button type="submit" class="rounded-lg border border-rose-200 px-3 py-2 text-xs font-semibold text-rose-700 transition hover:bg-rose-50">Lưu trữ hội thoại</button>
                </form>
            </div>
        @endif
    @endif

    <div class="flex shrink-0 items-center justify-between gap-3 border-b border-[var(--app-line)] bg-[var(--app-paper)] px-5 py-3 sm:px-7">
        <div class="flex items-center gap-3">
            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-[var(--app-clay-soft)] text-[#a9563e]">
                <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                    <path d="M20 11.5a7.5 7.5 0 0 1-7.5 7.5H5l1.8-3.6A7.5 7.5 0 1 1 20 11.5Z" stroke-width="1.7" stroke-linejoin="round" />
                    <path d="M8.5 11.5h7" stroke-width="1.7" stroke-linecap="round" />
                </svg>
            </span>
            <div>
                <h3 class="text-sm font-bold text-[var(--app-ink)]">Lịch sử trò chuyện</h3>
                <p class="mt-0.5 text-xs text-[var(--app-muted)]">Trao đổi mới sẽ xuất hiện ngay tại đây</p>
            </div>
        </div>
        @if ($messages->hasPages())
            <span class="rounded-lg bg-slate-50 px-2.5 py-1.5 text-xs font-semibold text-slate-500">Trang {{ $messages->currentPage() }} / {{ $messages->lastPage() }}</span>
        @endif
    </div>

    <div
        id="conversation-messages"
        data-conversation-id="{{ $conversation->id }}"
        class="conversation-scrollbar chat-canvas flex min-h-0 flex-1 flex-col items-center gap-5 overflow-y-auto px-5 py-6 sm:px-8 sm:py-8"
        role="log"
        aria-live="polite"
    >
        @forelse ($messages as $message)
            @php
                $isSystemMessage = $message->sender_type === 'system';
                $isStaffMessage = in_array($message->sender_type, ['staff', 'ai'], true);
                $senderLabel = match ($message->sender_type) {
                    'visitor', 'customer' => $message->sender?->name ?? 'Khách hàng',
                    'staff' => $message->sender?->name ?? 'Nhân viên hỗ trợ',
                    'ai' => 'Trợ lý AI',
                    'system' => 'Thông báo hệ thống',
                    default => $message->sender?->name ?? 'Người gửi',
                };
            @endphp

            @if ($isSystemMessage)
                <div class="mx-auto w-full max-w-xl rounded-2xl border border-slate-200/80 bg-white px-5 py-4 text-center text-sm text-slate-500 shadow-sm shadow-slate-900/5">
                    <span class="font-semibold text-slate-700">{{ $senderLabel }}</span>
                    @if ($message->content)
                        <span class="mx-1">·</span>{{ $message->content }}
                    @endif
                    <time class="mt-1 block text-xs text-slate-400">{{ $message->created_at?->format('d/m/Y H:i') }}</time>
                </div>
            @else
                <article data-message-id="{{ $message->id }}" class="flex w-full max-w-[1100px] {{ $isStaffMessage ? 'justify-end' : 'justify-start' }}">
                    <div class="w-full max-w-[760px]">
                        <div class="mb-2 flex flex-wrap items-center gap-2 px-1 {{ $isStaffMessage ? 'justify-end' : 'justify-start' }}">
                            <span class="text-xs font-bold text-slate-600">{{ $senderLabel }}</span>
                            <time class="text-[11px] text-slate-400">{{ $message->created_at?->format('H:i') }}</time>
                        </div>
                        <div class="flex {{ $isStaffMessage ? 'justify-end' : 'justify-start' }}">
                            <div class="inline-block max-w-full rounded-2xl px-5 py-3.5 shadow-sm {{ $isStaffMessage ? 'rounded-br-md bg-[#24766d] text-white shadow-[#195e57]/10' : 'rounded-bl-md border border-[var(--app-line)] bg-[var(--app-paper)] text-slate-800 shadow-slate-900/5' }}">
                                @if ($message->content)
                                    <p class="whitespace-pre-wrap break-words text-[14px] leading-6">{{ $message->content }}</p>
                                @elseif ($message->attachments)
                                    <p class="text-sm">{{ $message->message_type === 'image' ? 'Hình ảnh đính kèm' : 'Tệp đính kèm' }}</p>
                                @else
                                    <p class="text-sm italic opacity-75">Tin nhắn không có nội dung</p>
                                @endif

                                @if (is_array($message->attachments) && count($message->attachments) > 0)
                                    <p class="mt-2 border-t border-current/15 pt-2 text-xs opacity-80">{{ count($message->attachments) }} tệp đính kèm</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </article>
            @endif
        @empty
            <div class="m-auto flex max-w-sm flex-col items-center px-6 py-10 text-center">
                <div class="flex h-16 w-16 items-center justify-center rounded-2xl border border-[var(--app-line)] bg-[var(--app-paper)] text-[var(--app-teal)] shadow-sm">
                    <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                        <path d="M20 11.5a7.5 7.5 0 0 1-7.5 7.5H5l1.8-3.6A7.5 7.5 0 1 1 20 11.5Z" stroke-width="1.7" stroke-linejoin="round" />
                        <path d="M8.5 11.5h7" stroke-width="1.7" stroke-linecap="round" />
                    </svg>
                </div>
                <h3 class="mt-4 font-semibold text-[var(--app-ink)]">Chưa có tin nhắn</h3>
                <p class="mt-1 text-sm text-slate-500">Lịch sử tin nhắn sẽ xuất hiện tại đây.</p>
            </div>
        @endforelse
    </div>

    @if ($messages->hasPages())
        <div class="flex shrink-0 items-center justify-between border-t border-[var(--app-line)] bg-[var(--app-paper)] px-5 py-2.5 sm:px-7">
            @if ($messages->previousPageUrl())
                <a href="{{ $messages->previousPageUrl() }}" class="rounded-lg px-3 py-2 text-xs font-semibold text-slate-600 transition hover:bg-[#f4f2ec] hover:text-[var(--app-teal)]">← Tin cũ hơn</a>
            @else
                <span class="px-3 py-2 text-xs font-medium text-slate-300">← Tin cũ hơn</span>
            @endif
            <span class="text-xs font-medium text-slate-400">{{ $messages->firstItem() }}–{{ $messages->lastItem() }} / {{ $messages->total() }}</span>
            @if ($messages->nextPageUrl())
                <a href="{{ $messages->nextPageUrl() }}" class="rounded-lg px-3 py-2 text-xs font-semibold text-slate-600 transition hover:bg-[#f4f2ec] hover:text-[var(--app-teal)]">Tin mới hơn →</a>
            @else
                <span class="px-3 py-2 text-xs font-medium text-slate-300">Tin mới hơn →</span>
            @endif
        </div>
    @endif

    @if ($conversation->status === 'closed' || $conversation->trashed())
        <div class="shrink-0 border-t border-[var(--app-line)] bg-[#fbf9f4] px-5 py-4 text-sm font-medium text-slate-500 sm:px-7">
            {{ $conversation->trashed() ? 'Hội thoại đã lưu trữ.' : 'Hội thoại đã đóng.' }} Không thể gửi thêm phản hồi.
        </div>
    @else
        <form
            id="conversation-reply-form"
            data-url="{{ route('dashboard.conversations.messages.store', $conversation) }}"
            class="shrink-0 border-t border-[var(--app-line)] bg-[var(--app-paper)] px-4 py-4 sm:px-7 sm:py-5"
        >
            @csrf
            <label for="conversation-reply-content" class="mb-2.5 flex items-center gap-2 text-xs font-bold uppercase tracking-wide text-slate-600">
                <svg class="h-4 w-4 text-[var(--app-teal)]" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                    <path d="M21 11.5a8.4 8.4 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.4 8.4 0 0 1-3.8-.9L3 21l1.9-5.7a8.4 8.4 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.4 8.4 0 0 1 3.8-.9h.5a8.5 8.5 0 0 1 8 8v.5Z" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                Trả lời khách hàng
                <span class="ml-auto font-medium normal-case tracking-normal text-slate-400">Tối đa 5.000 ký tự</span>
            </label>
            <div class="flex items-end gap-3">
                <textarea
                    id="conversation-reply-content"
                    rows="2"
                    maxlength="5000"
                    placeholder="Viết phản hồi cho khách hàng..."
                    class="app-control min-h-[54px] flex-1 resize-none bg-[#f7f5ef] px-4 py-3 text-sm leading-6 shadow-inner shadow-slate-900/[0.02] placeholder:text-slate-400 transition focus:bg-white"
                    required
                ></textarea>
                <button
                    id="conversation-reply-send"
                    type="submit"
                    class="app-button-primary h-[54px] shrink-0 rounded-2xl px-5 disabled:cursor-not-allowed disabled:opacity-60"
                >
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                        <path d="m22 2-7 20-4-9-9-4Z" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M22 2 11 13" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    <span class="hidden sm:inline">Gửi</span>
                </button>
            </div>
            <p id="conversation-reply-error" class="mt-2 hidden text-sm text-rose-600" role="alert"></p>
        </form>
    @endif
</section>
