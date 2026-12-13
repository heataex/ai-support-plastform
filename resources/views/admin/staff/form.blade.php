<x-app-layout>
    <x-slot name="header">
        <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#a9563e]">Quản trị tài khoản</p>
        <h1 class="mt-1 text-2xl font-bold tracking-tight text-[var(--app-ink)]">{{ $isEditing ? 'Chỉnh sửa tài khoản' : 'Thêm nhân viên' }}</h1>
    </x-slot>

    <div class="bg-[var(--app-canvas)] py-8">
        <div class="mx-auto max-w-4xl space-y-4 px-4 sm:px-6 lg:px-8">
            @include('admin.partials.feedback')

            <form method="POST" action="{{ $isEditing ? route('admin.staff.update', $staff) : route('admin.staff.store') }}" class="space-y-6 rounded-2xl border border-[var(--app-line)] bg-[var(--app-paper)] p-5 shadow-sm sm:p-8">
                @csrf
                @if ($isEditing)
                    @method('PUT')
                @endif

                <div class="grid gap-5 sm:grid-cols-2">
                    <label class="block">
                        <span class="text-sm font-semibold text-slate-700">Họ tên</span>
                        <input name="name" value="{{ old('name', $staff->name) }}" required maxlength="255" autocomplete="name" class="app-control mt-2 w-full" />
                        @error('name') <span class="mt-1 block text-xs text-rose-600">{{ $message }}</span> @enderror
                    </label>
                    <label class="block">
                        <span class="text-sm font-semibold text-slate-700">Địa chỉ email</span>
                        <input name="email" type="email" value="{{ old('email', $staff->email) }}" required maxlength="255" autocomplete="email" class="app-control mt-2 w-full" />
                        @error('email') <span class="mt-1 block text-xs text-rose-600">{{ $message }}</span> @enderror
                    </label>
                    <label class="block">
                        <span class="text-sm font-semibold text-slate-700">Website</span>
                        <select name="website_id" class="app-control mt-2 w-full">
                            <option value="">Chọn website</option>
                            @foreach ($websites as $website)
                                <option value="{{ $website->id }}" @selected(old('website_id', $staff->website_id) === $website->id)>{{ $website->name }}</option>
                            @endforeach
                        </select>
                        @error('website_id') <span class="mt-1 block text-xs text-rose-600">{{ $message }}</span> @enderror
                    </label>
                    <label class="block">
                        <span class="text-sm font-semibold text-slate-700">Vai trò</span>
                        <select name="role" required class="app-control mt-2 w-full">
                            @foreach ($roles as $value => $label)
                                <option value="{{ $value }}" @selected(old('role', $staff->role ?: 'staff') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('role') <span class="mt-1 block text-xs text-rose-600">{{ $message }}</span> @enderror
                    </label>
                    <div class="rounded-xl bg-[#f7f5ef] p-4 text-xs leading-5 text-[var(--app-muted)]">
                        {{ $isEditing ? 'Để trống mật khẩu nếu không muốn thay đổi.' : 'Tài khoản được xác minh để nhân viên có thể đăng nhập ngay sau khi tạo.' }}
                    </div>
                    <label class="block">
                        <span class="text-sm font-semibold text-slate-700">Mật khẩu {{ $isEditing ? '(không bắt buộc)' : '' }}</span>
                        <input name="password" type="password" minlength="8" {{ $isEditing ? '' : 'required' }} autocomplete="new-password" class="app-control mt-2 w-full" />
                        @error('password') <span class="mt-1 block text-xs text-rose-600">{{ $message }}</span> @enderror
                    </label>
                    <label class="block">
                        <span class="text-sm font-semibold text-slate-700">Xác nhận mật khẩu</span>
                        <input name="password_confirmation" type="password" minlength="8" {{ $isEditing ? '' : 'required' }} autocomplete="new-password" class="app-control mt-2 w-full" />
                    </label>
                </div>

                <div class="flex flex-wrap justify-end gap-3 border-t border-[var(--app-line)] pt-5">
                    <a href="{{ route('admin.staff.index') }}" class="app-button-secondary">Hủy</a>
                    <button type="submit" class="app-button-primary">{{ $isEditing ? 'Lưu thay đổi' : 'Tạo tài khoản' }}</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
