<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#a9563e]">Nội dung hỗ trợ</p>
                <h1 class="mt-1 text-2xl font-bold tracking-tight text-[var(--app-ink)]">Câu hỏi thường gặp</h1>
            </div>
            <a href="{{ route('admin.faqs.create') }}" class="app-button-primary">Thêm FAQ</a>
        </div>
    </x-slot>

    <div class="bg-[var(--app-canvas)] py-8">
        <div class="mx-auto max-w-7xl space-y-4 px-4 sm:px-6 lg:px-8">
            @include('admin.partials.feedback')

            <p class="rounded-xl border border-[#eadcb8] bg-[#fff9e9] px-4 py-3 text-sm leading-6 text-[#765f2a]">
                FAQ đang được lưu và quản lý tại đây. Ứng dụng chưa kết nối AI provider nên chưa tự động dùng nội dung này để trả lời khách.
            </p>

            <section class="overflow-hidden rounded-2xl border border-[var(--app-line)] bg-[var(--app-paper)] shadow-sm">
                <div class="flex items-center justify-between gap-3 border-b border-[var(--app-line)] px-5 py-4">
                    <div>
                        <h2 class="font-bold text-[var(--app-ink)]">Kho câu hỏi và câu trả lời</h2>
                        <p class="mt-1 text-xs text-[var(--app-muted)]">Có thể áp dụng cho một website hoặc dùng chung.</p>
                    </div>
                    <span class="rounded-full bg-[#f4f2ec] px-3 py-1 text-xs font-semibold text-slate-600">{{ number_format($faqs->total()) }} mục</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[820px] text-left text-sm">
                        <thead class="bg-[#fbf9f4] text-xs uppercase tracking-wide text-slate-500">
                            <tr>
                                <th class="px-5 py-3 font-semibold">Câu hỏi</th>
                                <th class="px-5 py-3 font-semibold">Website</th>
                                <th class="px-5 py-3 font-semibold">Trạng thái</th>
                                <th class="px-5 py-3 text-right font-semibold">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[var(--app-line)]">
                            @forelse ($faqs as $faq)
                                <tr>
                                    <td class="max-w-[440px] px-5 py-4">
                                        <p class="font-semibold text-[var(--app-ink)]">{{ $faq->question }}</p>
                                        <p class="mt-1 text-xs leading-5 text-[var(--app-muted)]">{{ \Illuminate\Support\Str::limit($faq->answer, 150) }}</p>
                                        @if ($faq->keywords)
                                            <p class="mt-1 text-[11px] text-slate-400">Từ khóa: {{ $faq->keywords }}</p>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4 text-xs text-[var(--app-muted)]">{{ $faq->website?->name ?? 'Dùng chung' }}</td>
                                    <td class="px-5 py-4">
                                        <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $faq->is_active ? 'bg-[var(--app-teal-soft)] text-[var(--app-teal)]' : 'bg-slate-100 text-slate-500' }}">
                                            {{ $faq->is_active ? 'Đang bật' : 'Đã tắt' }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-4">
                                        <div class="flex justify-end gap-2">
                                            <a href="{{ route('admin.faqs.edit', $faq) }}" class="rounded-lg border border-[var(--app-line)] px-3 py-2 text-xs font-semibold text-slate-600 transition hover:border-[#b8d5ca] hover:text-[var(--app-teal)]">Chỉnh sửa</a>
                                            <form method="POST" action="{{ route('admin.faqs.destroy', $faq) }}" onsubmit="return confirm('Xóa câu hỏi thường gặp này?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="rounded-lg border border-[#f1d0c5] px-3 py-2 text-xs font-semibold text-[#a9563e] transition hover:bg-[#fbede7]">Xóa</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="px-5 py-12 text-center text-sm text-[var(--app-muted)]">Chưa có FAQ. Hãy thêm câu hỏi và câu trả lời đầu tiên.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if ($faqs->hasPages())
                    <div class="border-t border-[var(--app-line)] px-5 py-3">{{ $faqs->links() }}</div>
                @endif
            </section>
        </div>
    </div>
</x-app-layout>
