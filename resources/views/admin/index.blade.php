<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#a9563e]">Không gian quản trị</p>
            <h1 class="mt-1 text-2xl font-bold tracking-tight text-[var(--app-ink)]">Trung tâm quản trị</h1>
        </div>
    </x-slot>

    <div class="bg-[var(--app-canvas)] py-8 sm:py-10">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            <section class="relative isolate overflow-hidden rounded-3xl bg-[#263a3c] px-6 py-7 text-white shadow-lg sm:px-9 sm:py-9">
                <img src="{{ asset('images/people/support-team.webp') }}" alt="" class="absolute inset-0 -z-20 h-full w-full object-cover opacity-25">
                <div aria-hidden="true" class="absolute inset-0 -z-10 bg-gradient-to-r from-[#182d2d]/95 via-[#182d2d]/85 to-[#182d2d]/55"></div>
                <div class="relative z-10 max-w-3xl">
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#f0d7a6]">Vận hành gọn gàng</p>
                    <h2 class="mt-2 text-2xl font-bold sm:text-3xl">Quản lý đội ngũ và kênh hỗ trợ.</h2>
                    <p class="mt-2 max-w-2xl text-sm leading-6 text-white/75">Thêm nhân viên, cấu hình website chat và sắp xếp kho câu hỏi thường gặp từ một nơi.</p>
                </div>
            </section>

            <section class="grid gap-4 sm:grid-cols-3" aria-label="Thống kê quản trị">
                <article class="rounded-2xl border border-[var(--app-line)] bg-[var(--app-paper)] p-5 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-wide text-[var(--app-muted)]">Tài khoản nhân viên</p>
                    <p class="mt-2 text-3xl font-bold text-[var(--app-ink)]">{{ number_format($staffCount) }}</p>
                    <p class="mt-1 text-xs text-[var(--app-muted)]">{{ number_format($adminCount) }} quản trị viên</p>
                </article>
                <article class="rounded-2xl border border-[var(--app-line)] bg-[var(--app-paper)] p-5 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-wide text-[var(--app-muted)]">Website chat</p>
                    <p class="mt-2 text-3xl font-bold text-[var(--app-ink)]">{{ number_format($websiteCount) }}</p>
                    <p class="mt-1 text-xs text-[var(--app-muted)]">{{ number_format($activeWebsiteCount) }} đang hoạt động</p>
                </article>
                <article class="rounded-2xl border border-[var(--app-line)] bg-[var(--app-paper)] p-5 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-wide text-[var(--app-muted)]">Câu hỏi thường gặp</p>
                    <p class="mt-2 text-3xl font-bold text-[var(--app-ink)]">{{ number_format($faqCount) }}</p>
                    <p class="mt-1 text-xs text-[var(--app-muted)]">{{ number_format($activeFaqCount) }} đang bật</p>
                </article>
            </section>

            <section class="grid gap-4 md:grid-cols-3" aria-label="Quản lý">
                <a href="{{ route('admin.staff.index') }}" class="group rounded-2xl border border-[var(--app-line)] bg-[var(--app-paper)] p-6 shadow-sm transition hover:-translate-y-0.5 hover:border-[#9ec7b8] hover:shadow-lg">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-[var(--app-teal-soft)] text-[var(--app-teal)]">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2m6-10a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm8-3v6m3-3h-6" stroke-width="1.7" stroke-linecap="round" />
                        </svg>
                    </span>
                    <h3 class="mt-4 font-bold text-[var(--app-ink)]">Nhân viên & quyền</h3>
                    <p class="mt-1 text-sm leading-6 text-[var(--app-muted)]">Tạo tài khoản, cập nhật thông tin hoặc phân quyền quản trị.</p>
                </a>
                <a href="{{ route('admin.websites.index') }}" class="group rounded-2xl border border-[var(--app-line)] bg-[var(--app-paper)] p-6 shadow-sm transition hover:-translate-y-0.5 hover:border-[#e1b09c] hover:shadow-lg">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-[var(--app-clay-soft)] text-[#a9563e]">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                            <circle cx="12" cy="12" r="9" stroke-width="1.7" />
                            <path d="M3 12h18M12 3a15 15 0 0 1 0 18m0-18a15 15 0 0 0 0 18" stroke-width="1.7" />
                        </svg>
                    </span>
                    <h3 class="mt-4 font-bold text-[var(--app-ink)]">Website chat</h3>
                    <p class="mt-1 text-sm leading-6 text-[var(--app-muted)]">Thêm tên miền, bật/tắt kênh và quản lý public key.</p>
                </a>
                <a href="{{ route('admin.faqs.index') }}" class="group rounded-2xl border border-[var(--app-line)] bg-[var(--app-paper)] p-6 shadow-sm transition hover:-translate-y-0.5 hover:border-[#d8c28c] hover:shadow-lg">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#fbf2da] text-[#94702b]">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                            <path d="M12 18h.01M9.1 9a3 3 0 1 1 5.3 1.9c-1.1 1-2.4 1.4-2.4 3.1M4 5h16v14H4z" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </span>
                    <h3 class="mt-4 font-bold text-[var(--app-ink)]">Kho FAQ</h3>
                    <p class="mt-1 text-sm leading-6 text-[var(--app-muted)]">Soạn, chỉnh sửa và bật/tắt câu hỏi thường gặp.</p>
                </a>
            </section>

            <p class="rounded-xl border border-[#eadcb8] bg-[#fff9e9] px-4 py-3 text-sm leading-6 text-[#765f2a]">
                FAQ hiện được lưu để quản trị. Ứng dụng chưa kết nối AI provider nên chưa tự động dùng các câu trả lời này trong chat.
            </p>
        </div>
    </div>
</x-app-layout>
