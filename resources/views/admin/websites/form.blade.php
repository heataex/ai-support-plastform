<x-app-layout>
    <x-slot name="header">
        <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#a9563e]">Kênh hỗ trợ</p>
        <h1 class="mt-1 text-2xl font-bold tracking-tight text-[var(--app-ink)]">{{ $isEditing ? 'Chỉnh sửa website' : 'Thêm website chat' }}</h1>
    </x-slot>

    <div class="bg-[var(--app-canvas)] py-8">
        <div class="mx-auto max-w-3xl space-y-4 px-4 sm:px-6 lg:px-8">
            @include('admin.partials.feedback')

            <form method="POST" action="{{ $isEditing ? route('admin.websites.update', $website) : route('admin.websites.store') }}" class="space-y-6 rounded-2xl border border-[var(--app-line)] bg-[var(--app-paper)] p-5 shadow-sm sm:p-8">
                @csrf
                @if ($isEditing)
                    @method('PUT')
                @endif

                <div class="grid gap-5">
                    <label class="block">
                        <span class="text-sm font-semibold text-slate-700">Tên hiển thị</span>
                        <input name="name" value="{{ old('name', $website->name) }}" required maxlength="255" placeholder="Ví dụ: Cửa hàng ABC" class="app-control mt-2 w-full" />
                        @error('name') <span class="mt-1 block text-xs text-rose-600">{{ $message }}</span> @enderror
                    </label>
                    <label class="block">
                        <span class="text-sm font-semibold text-slate-700">Tên miền</span>
                        <input name="domain" value="{{ old('domain', $website->domain) }}" required maxlength="255" placeholder="example.com" class="app-control mt-2 w-full" />
                        <span class="mt-1 block text-xs text-[var(--app-muted)]">Nhập tên miền, không cần thêm đường dẫn trang.</span>
                        @error('domain') <span class="mt-1 block text-xs text-rose-600">{{ $message }}</span> @enderror
                    </label>
                    <label class="block">
                        <span class="text-sm font-semibold text-slate-700">Trạng thái widget</span>
                        <select name="is_active" required class="app-control mt-2 w-full">
                            <option value="1" @selected((string) old('is_active', $website->exists ? (int) $website->is_active : 1) === '1')>Đang bật</option>
                            <option value="0" @selected((string) old('is_active', $website->exists ? (int) $website->is_active : 1) === '0')>Đã tắt</option>
                        </select>
                        @error('is_active') <span class="mt-1 block text-xs text-rose-600">{{ $message }}</span> @enderror
                    </label>
                </div>

                @if ($isEditing)
                    <div class="rounded-xl border border-[var(--app-line)] bg-[#f7f5ef] p-4">
                        <p class="text-xs font-bold uppercase tracking-wide text-slate-500">Public key</p>
                        <code class="mt-2 block break-all text-sm text-[var(--app-ink)]">{{ $website->public_key }}</code>
                        <p class="mt-2 text-xs leading-5 text-[var(--app-muted)]">Khóa này dùng để khởi tạo widget cho website. Không đưa khóa bí mật của hệ thống vào trình duyệt.</p>
                    </div>
                @else
                    <p class="rounded-xl bg-[#f7f5ef] p-4 text-sm leading-6 text-[var(--app-muted)]">Public key sẽ được tạo tự động sau khi lưu website.</p>
                @endif

                <div class="flex flex-wrap justify-end gap-3 border-t border-[var(--app-line)] pt-5">
                    <a href="{{ route('admin.websites.index') }}" class="app-button-secondary">Hủy</a>
                    <button type="submit" class="app-button-primary">{{ $isEditing ? 'Lưu thay đổi' : 'Tạo website' }}</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
