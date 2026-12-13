<x-app-layout>
    <div class="min-h-[calc(100vh-4.5rem)] bg-[var(--app-canvas)]">
        <div class="mx-auto w-full px-4 py-5 sm:px-6 sm:py-6 lg:px-8">
            <header class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                <div>
                    <p class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-[0.18em] text-[#a9563e]">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#c96e52]"></span>
                        Trung tâm hỗ trợ
                    </p>
                    <h1 class="mt-2 text-3xl font-bold tracking-tight text-[var(--app-ink)] sm:text-[2.125rem]">Hộp thư</h1>
                    <p class="mt-1.5 text-sm text-[var(--app-muted)]">Mọi yêu cầu khách hàng, được sắp xếp để bạn xử lý dễ dàng.</p>
                </div>
                <div class="flex items-center gap-4 self-start rounded-2xl border border-[var(--app-line)] bg-[var(--app-paper)] px-4 py-3 shadow-sm sm:self-auto">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#e8f3ef] text-[#24766d]">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                            <path d="M12 8v4l2.5 2.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </span>
                    <div class="pr-4">
                        <span class="block text-[10px] font-bold uppercase tracking-[0.12em] text-[var(--app-muted)]">Đang mở</span>
                        <span class="mt-0.5 block text-lg font-bold leading-none text-[var(--app-ink)]">{{ number_format($statusCounts->get('open', 0)) }}</span>
                    </div>
                    <div class="border-l border-[var(--app-line)] pl-4">
                        <span class="block text-[10px] font-bold uppercase tracking-[0.12em] text-[var(--app-muted)]">Tổng cộng</span>
                        <span class="mt-0.5 block text-lg font-bold leading-none text-[var(--app-ink)]">{{ number_format($statusCounts->sum()) }}</span>
                    </div>
                </div>
            </header>

            <div class="grid h-[calc(100vh-13rem)] min-h-[560px] grid-cols-1 overflow-hidden rounded-[1.75rem] border border-[var(--app-line)] bg-[var(--app-paper)] shadow-[0_22px_55px_-42px_rgba(38,58,60,0.45)] lg:grid-cols-[420px_minmax(0,1fr)]">
                <div class="flex min-h-0 flex-col">
                    @include('dashboard.conversations.partials.list')
                </div>

                @if ($selectedConversation)
                    <div class="hidden min-h-0 min-w-0 flex-col lg:flex">
                        @include('dashboard.conversations.partials.detail', ['conversation' => $selectedConversation])
                    </div>
                @else
                    <section class="hidden min-h-0 flex-col items-center justify-center bg-[#f6f4ee] px-8 text-center lg:flex">
                        <div class="flex h-[72px] w-[72px] items-center justify-center rounded-[1.5rem] border border-[var(--app-line)] bg-[var(--app-paper)] text-[var(--app-teal)] shadow-sm">
                            <svg class="h-9 w-9" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                <path d="M20 11.5a7.5 7.5 0 0 1-7.5 7.5H5l1.8-3.6A7.5 7.5 0 1 1 20 11.5Z" stroke-width="1.7" stroke-linejoin="round" />
                                <path d="M8.5 11.5h7" stroke-width="1.7" stroke-linecap="round" />
                            </svg>
                        </div>
                        <h2 class="mt-5 text-xl font-bold text-[var(--app-ink)]">Hộp thư đã sẵn sàng</h2>
                        <p class="mt-2 max-w-sm text-sm leading-6 text-[var(--app-muted)]">Chọn một cuộc trò chuyện bên trái để xem toàn bộ lịch sử và gửi phản hồi cho khách hàng.</p>
                    </section>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
