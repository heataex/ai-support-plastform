<x-app-layout>
    <x-slot name="header">
        <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#a9563e]">Nội dung hỗ trợ</p>
        <h1 class="mt-1 text-2xl font-bold tracking-tight text-[var(--app-ink)]">{{ $isEditing ? 'Chỉnh sửa FAQ' : 'Thêm câu hỏi thường gặp' }}</h1>
    </x-slot>

    <div class="bg-[var(--app-canvas)] py-8">
        <div class="mx-auto max-w-4xl space-y-4 px-4 sm:px-6 lg:px-8">
            @include('admin.partials.feedback')

            <form method="POST" action="{{ $isEditing ? route('admin.faqs.update', $faq) : route('admin.faqs.store') }}" class="space-y-5 rounded-2xl border border-[var(--app-line)] bg-[var(--app-paper)] p-5 shadow-sm sm:p-8">
                @csrf
                @if ($isEditing)
                    @method('PUT')
                @endif

                <label class="block">
                    <span class="text-sm font-semibold text-slate-700">Phạm vi website</span>
                    <select name="website_id" class="app-control mt-2 w-full">
                        <option value="">Dùng chung cho mọi website</option>
                        @foreach ($websites as $website)
                            <option value="{{ $website->id }}" @selected((string) old('website_id', $faq->website_id) === (string) $website->id)>{{ $website->name }} — {{ $website->domain }}</option>
                        @endforeach
                    </select>
                    @error('website_id') <span class="mt-1 block text-xs text-rose-600">{{ $message }}</span> @enderror
                </label>

                <label class="block">
                    <span class="text-sm font-semibold text-slate-700">Câu hỏi</span>
                    <input name="question" value="{{ old('question', $faq->question) }}" required maxlength="500" placeholder="Khách hàng thường hỏi điều gì?" class="app-control mt-2 w-full" />
                    @error('question') <span class="mt-1 block text-xs text-rose-600">{{ $message }}</span> @enderror
                </label>

                <label class="block">
                    <span class="text-sm font-semibold text-slate-700">Từ khóa gợi nhớ <span class="font-normal text-[var(--app-muted)]">(không bắt buộc)</span></span>
                    <input name="keywords" value="{{ old('keywords', $faq->keywords) }}" maxlength="1000" placeholder="thanh toán, hoàn tiền, giao hàng" class="app-control mt-2 w-full" />
                    <span class="mt-1 block text-xs text-[var(--app-muted)]">Dùng để phân loại nội dung và chuẩn bị cho kết nối AI sau này.</span>
                    @error('keywords') <span class="mt-1 block text-xs text-rose-600">{{ $message }}</span> @enderror
                </label>

                <label class="block">
                    <span class="text-sm font-semibold text-slate-700">Câu trả lời</span>
                    <textarea name="answer" rows="6" required maxlength="10000" placeholder="Viết câu trả lời rõ ràng, đúng chính sách của bạn..." class="app-control mt-2 w-full resize-y leading-6">{{ old('answer', $faq->answer) }}</textarea>
                    @error('answer') <span class="mt-1 block text-xs text-rose-600">{{ $message }}</span> @enderror
                </label>

                <label class="block">
                    <span class="text-sm font-semibold text-slate-700">Trạng thái</span>
                    <select name="is_active" required class="app-control mt-2 w-full">
                        <option value="1" @selected((string) old('is_active', $faq->exists ? (int) $faq->is_active : 1) === '1')>Đang bật</option>
                        <option value="0" @selected((string) old('is_active', $faq->exists ? (int) $faq->is_active : 1) === '0')>Đã tắt</option>
                    </select>
                    @error('is_active') <span class="mt-1 block text-xs text-rose-600">{{ $message }}</span> @enderror
                </label>

                <p class="rounded-xl border border-[#eadcb8] bg-[#fff9e9] px-4 py-3 text-xs leading-5 text-[#765f2a]">
                    Nội dung hiện chỉ được lưu trong kho FAQ; hệ thống chưa tự động gửi câu trả lời này trong cửa sổ chat.
                </p>

                <div class="flex flex-wrap justify-end gap-3 border-t border-[var(--app-line)] pt-5">
                    <a href="{{ route('admin.faqs.index') }}" class="app-button-secondary">Hủy</a>
                    <button type="submit" class="app-button-primary">{{ $isEditing ? 'Lưu thay đổi' : 'Thêm FAQ' }}</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
