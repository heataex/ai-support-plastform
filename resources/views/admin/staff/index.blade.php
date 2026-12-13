<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#a9563e]">Quản trị tài khoản</p>
                <h1 class="mt-1 text-2xl font-bold tracking-tight text-[var(--app-ink)]">Nhân viên & quyền</h1>
            </div>
            <a href="{{ route('admin.staff.create') }}" class="app-button-primary">Thêm tài khoản</a>
        </div>
    </x-slot>

    <div class="bg-[var(--app-canvas)] py-8">
        <div class="mx-auto max-w-7xl space-y-4 px-4 sm:px-6 lg:px-8">
            @include('admin.partials.feedback')

            <section class="overflow-hidden rounded-2xl border border-[var(--app-line)] bg-[var(--app-paper)] shadow-sm">
                <div class="flex items-center justify-between gap-3 border-b border-[var(--app-line)] px-5 py-4">
                    <div>
                        <h2 class="font-bold text-[var(--app-ink)]">Tài khoản hệ thống</h2>
                        <p class="mt-1 text-xs text-[var(--app-muted)]">Quản trị viên có thể truy cập toàn bộ màn hình quản trị.</p>
                    </div>
                    <span class="rounded-full bg-[#f4f2ec] px-3 py-1 text-xs font-semibold text-slate-600">{{ number_format($staffMembers->total()) }} tài khoản</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[720px] text-left text-sm">
                        <thead class="bg-[#fbf9f4] text-xs uppercase tracking-wide text-slate-500">
                            <tr>
                                <th class="px-5 py-3 font-semibold">Nhân viên</th>
                                <th class="px-5 py-3 font-semibold">Vai trò</th>
                                <th class="px-5 py-3 font-semibold">Ngày tạo</th>
                                <th class="px-5 py-3 text-right font-semibold">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[var(--app-line)]">
                            @forelse ($staffMembers as $staff)
                                <tr>
                                    <td class="px-5 py-4">
                                        <p class="font-semibold text-[var(--app-ink)]">{{ $staff->name }}</p>
                                        <p class="mt-1 text-xs text-[var(--app-muted)]">{{ $staff->email }}</p>
                                    </td>
                                    <td class="px-5 py-4">
                                        <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $staff->isAdmin() ? 'bg-[#fbf2da] text-[#806323]' : 'bg-[var(--app-teal-soft)] text-[var(--app-teal)]' }}">
                                            {{ $roles[$staff->role] ?? 'Không xác định' }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-4 text-xs text-[var(--app-muted)]">{{ $staff->created_at?->format('d/m/Y') }}</td>
                                    <td class="px-5 py-4">
                                        <div class="flex justify-end gap-2">
                                            <a href="{{ route('admin.staff.edit', $staff) }}" class="rounded-lg border border-[var(--app-line)] px-3 py-2 text-xs font-semibold text-slate-600 transition hover:border-[#b8d5ca] hover:text-[var(--app-teal)]">Chỉnh sửa</a>
                                            @if (Auth::id() !== $staff->id)
                                                <form method="POST" action="{{ route('admin.staff.destroy', $staff) }}" onsubmit="return confirm('Bạn có chắc muốn xóa tài khoản này?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="rounded-lg border border-[#f1d0c5] px-3 py-2 text-xs font-semibold text-[#a9563e] transition hover:bg-[#fbede7]">Xóa</button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="px-5 py-12 text-center text-sm text-[var(--app-muted)]">Chưa có tài khoản nào.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if ($staffMembers->hasPages())
                    <div class="border-t border-[var(--app-line)] px-5 py-3">{{ $staffMembers->links() }}</div>
                @endif
            </section>
        </div>
    </div>
</x-app-layout>
