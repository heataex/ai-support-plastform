<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#a9563e]">Kênh hỗ trợ</p>
                <h1 class="mt-1 text-2xl font-bold tracking-tight text-[var(--app-ink)]">Website chat</h1>
            </div>
            <a href="{{ route('admin.websites.create') }}" class="app-button-primary">Thêm website</a>
        </div>
    </x-slot>

    <div class="bg-[var(--app-canvas)] py-8">
        <div class="mx-auto max-w-7xl space-y-4 px-4 sm:px-6 lg:px-8">
            @include('admin.partials.feedback')

            <section class="overflow-hidden rounded-2xl border border-[var(--app-line)] bg-[var(--app-paper)] shadow-sm">
                <div class="flex items-center justify-between gap-3 border-b border-[var(--app-line)] px-5 py-4">
                    <div>
                        <h2 class="font-bold text-[var(--app-ink)]">Các website đã kết nối</h2>
                        <p class="mt-1 text-xs text-[var(--app-muted)]">Mỗi website có public key riêng để khởi tạo widget chat.</p>
                    </div>
                    <span class="rounded-full bg-[#f4f2ec] px-3 py-1 text-xs font-semibold text-slate-600">{{ number_format($websites->total()) }} website</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[900px] text-left text-sm">
                        <thead class="bg-[#fbf9f4] text-xs uppercase tracking-wide text-slate-500">
                            <tr>
                                <th class="px-5 py-3 font-semibold">Website</th>
                                <th class="px-5 py-3 font-semibold">Public key</th>
                                <th class="px-5 py-3 font-semibold">Hoạt động</th>
                                <th class="px-5 py-3 font-semibold">Khách / chat</th>
                                <th class="px-5 py-3 text-right font-semibold">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[var(--app-line)]">
                            @forelse ($websites as $website)
                                <tr>
                                    <td class="px-5 py-4">
                                        <p class="font-semibold text-[var(--app-ink)]">{{ $website->name }}</p>
                                        <p class="mt-1 text-xs text-[var(--app-muted)]">{{ $website->domain }}</p>
                                    </td>
                                    <td class="px-5 py-4">
                                        <code class="rounded-md bg-[#f7f5ef] px-2 py-1 text-[11px] text-slate-600">{{ $website->public_key }}</code>
                                        <a href="{{ route('widget.frame', ['key' => $website->public_key]) }}" target="_blank" rel="noopener noreferrer" class="ml-2 text-xs font-semibold text-[var(--app-teal)] hover:underline">Mở widget</a>
                                    </td>
                                    <td class="px-5 py-4">
                                        <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $website->is_active ? 'bg-[var(--app-teal-soft)] text-[var(--app-teal)]' : 'bg-slate-100 text-slate-500' }}">
                                            {{ $website->is_active ? 'Đang bật' : 'Đã tắt' }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-4 text-xs text-[var(--app-muted)]">{{ number_format($website->visitors_count) }} khách · {{ number_format($website->conversations_count) }} hội thoại</td>
                                    <td class="px-5 py-4">
                                        <div class="flex justify-end gap-2">
                                            <a href="{{ route('admin.websites.edit', $website) }}" class="rounded-lg border border-[var(--app-line)] px-3 py-2 text-xs font-semibold text-slate-600 transition hover:border-[#b8d5ca] hover:text-[var(--app-teal)]">Chỉnh sửa</a>
                                            <form method="POST" action="{{ route('admin.websites.destroy', $website) }}" onsubmit="return confirm('Xóa website này? Lịch sử chat sẽ được giữ nguyên.')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="rounded-lg border border-[#f1d0c5] px-3 py-2 text-xs font-semibold text-[#a9563e] transition hover:bg-[#fbede7]">Xóa</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="px-5 py-12 text-center text-sm text-[var(--app-muted)]">Chưa có website nào. Thêm website để cấp public key cho widget.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if ($websites->hasPages())
                    <div class="border-t border-[var(--app-line)] px-5 py-3">{{ $websites->links() }}</div>
                @endif
            </section>
        </div>
    </div>
</x-app-layout>
