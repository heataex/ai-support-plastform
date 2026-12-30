<x-app-layout> .
    <div class="min-h-[calc(100vh-4.5rem)] bg-[var(--app-canvas)]">
        <div class="mx-auto max-w-[1480px] px-4 py-8 sm:px-6 sm:py-11 lg:px-8">
            <header class="mb-8 flex flex-col justify-between gap-5 sm:flex-row sm:items-end">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#a9563e]">Không gian làm việc</p>
                    <h1 class="mt-2 text-3xl font-bold tracking-tight text-[var(--app-ink)] sm:text-4xl">Chào {{ Auth::user()->name }}</h1>
                    <p class="mt-2 max-w-2xl text-sm leading-6 text-[var(--app-muted)] sm:text-base">
                        Mỗi cuộc trò chuyện là một cơ hội để khách hàng cảm thấy được lắng nghe.
                    </p>
                </div>
                <a href="{{ route('dashboard.conversations.index') }}" class="app-button-primary">
                    Mở hộp thư
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                        <path d="M5 12h14m-6-6 6 6-6 6" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </a>
            </header>

            <section class="relative overflow-hidden rounded-[2rem] bg-[#263a3c] px-6 py-8 text-white shadow-[0_28px_65px_-42px_rgba(38,58,60,0.7)] sm:px-10 sm:py-11 lg:px-14">
                <div aria-hidden="true" class="absolute inset-y-0 right-0 hidden w-2 bg-[#d3a54f] lg:block"></div>
                <div class="grid items-center gap-10 lg:grid-cols-[minmax(0,1fr)_340px]">
                    <div class="max-w-2xl">
                        <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3 py-1.5 text-xs font-semibold text-[#f3d996]">
                            <span class="h-2 w-2 rounded-full bg-[#d3a54f]"></span>
                            Chăm sóc khách hàng
                        </span>
                        <h2 class="mt-6 text-3xl font-bold leading-tight tracking-tight sm:text-4xl">
                            Lắng nghe kỹ hơn.<br>
                            <span class="text-[#f0d7a6]">Phản hồi bằng sự thấu hiểu.</span>
                        </h2>
                        <p class="mt-4 max-w-xl text-sm leading-7 text-white/70 sm:text-base">
                            Theo dõi lịch sử trao đổi, nắm bắt tình trạng từng yêu cầu và tiếp tục hỗ trợ khách hàng ngay trong hộp thư.
                        </p>
                        <a href="{{ route('dashboard.conversations.index') }}" class="mt-7 inline-flex items-center gap-2 rounded-xl bg-[#f0d7a6] px-4 py-3 text-sm font-bold text-[#263a3c] transition hover:bg-[#f7e5bb] focus:outline-none focus:ring-4 focus:ring-[#f0d7a6]/25">
                            Đi đến hội thoại
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                <path d="M5 12h14m-6-6 6 6-6 6" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </a>
                    </div>

                    <figure class="relative mx-auto min-h-[330px] w-full max-w-[380px] overflow-hidden rounded-[1.75rem] border border-white/15 shadow-2xl sm:min-h-[380px]">
                        <img
                            src="{{ asset('images/people/support-team-02.webp') }}"
                            alt="Hai thành viên trong đội ngũ phối hợp làm việc"
                            class="absolute inset-0 h-full w-full object-cover"
                        >
                        <div aria-hidden="true" class="absolute inset-0 bg-gradient-to-t from-[#182d2d]/90 via-transparent to-[#182d2d]/10"></div>
                        <figcaption class="absolute inset-x-0 bottom-0 p-5 text-white sm:p-6">
                            <span class="inline-flex items-center gap-2 rounded-full bg-white/15 px-3 py-1.5 text-xs font-semibold backdrop-blur-sm">
                                <span class="h-2 w-2 rounded-full bg-[#d3a54f]"></span>
                                Một đội ngũ, cùng một mục tiêu
                            </span>
                            <p class="mt-3 text-xl font-bold">Khách hàng luôn ở trung tâm.</p>
                            <div class="mt-4 flex items-center gap-3">
                                <div class="flex -space-x-2.5" aria-hidden="true">
                                    <img src="{{ asset('images/people/visitor-01.webp') }}" alt="" class="h-8 w-8 rounded-full border-2 border-[#263a3c] object-cover">
                                    <img src="{{ asset('images/people/visitor-02.webp') }}" alt="" class="h-8 w-8 rounded-full border-2 border-[#263a3c] object-cover">
                                    <img src="{{ asset('images/people/visitor-06.webp') }}" alt="" class="h-8 w-8 rounded-full border-2 border-[#263a3c] object-cover">
                                </div>
                                <span class="text-xs text-white/75">Hỗ trợ gần gũi, phản hồi kịp thời</span>
                            </div>
                        </figcaption>
                    </figure>
                </div>
            </section>

            <section class="mt-7 grid gap-5 md:grid-cols-2" aria-label="Lối tắt">
                <a href="{{ route('dashboard.conversations.index') }}" class="group rounded-3xl border border-[var(--app-line)] bg-[var(--app-paper)] p-6 shadow-sm transition duration-200 hover:-translate-y-1 hover:border-[#9ec7b8] hover:shadow-xl hover:shadow-[#263a3c]/[0.07] sm:p-8">
                    <div class="flex items-start justify-between gap-4">
                        <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[var(--app-teal-soft)] text-[var(--app-teal)] transition group-hover:bg-[var(--app-teal)] group-hover:text-white">
                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                <path d="M20 11.5a7.5 7.5 0 0 1-7.5 7.5H5l1.8-3.6A7.5 7.5 0 1 1 20 11.5Z" stroke-width="1.7" stroke-linejoin="round" />
                                <path d="M8.5 11.5h7" stroke-width="1.7" stroke-linecap="round" />
                            </svg>
                        </span>
                        <svg class="h-5 w-5 text-slate-300 transition group-hover:translate-x-1 group-hover:text-[var(--app-teal)]" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                            <path d="M5 12h14m-6-6 6 6-6 6" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </div>
                    <h3 class="mt-5 text-lg font-bold text-[var(--app-ink)]">Quản lý hội thoại</h3>
                    <p class="mt-2 max-w-md text-sm leading-6 text-[var(--app-muted)]">Tìm kiếm, lọc trạng thái và tiếp tục xử lý các yêu cầu hỗ trợ trong hộp thư.</p>
                </a>

                <a href="{{ route('profile.edit') }}" class="group rounded-3xl border border-[var(--app-line)] bg-[var(--app-paper)] p-6 shadow-sm transition duration-200 hover:-translate-y-1 hover:border-[#e1b09c] hover:shadow-xl hover:shadow-[#263a3c]/[0.07] sm:p-8">
                    <div class="flex items-start justify-between gap-4">
                        <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[var(--app-clay-soft)] text-[#a9563e] transition group-hover:bg-[var(--app-clay)] group-hover:text-white">
                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                <circle cx="12" cy="8" r="4" stroke-width="1.7" />
                                <path d="M5 21v-2a7 7 0 0 1 14 0v2" stroke-width="1.7" stroke-linecap="round" />
                            </svg>
                        </span>
                        <svg class="h-5 w-5 text-slate-300 transition group-hover:translate-x-1 group-hover:text-[#a9563e]" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                            <path d="M5 12h14m-6-6 6 6-6 6" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </div>
                    <h3 class="mt-5 text-lg font-bold text-[var(--app-ink)]">Thông tin cá nhân</h3>
                    <p class="mt-2 max-w-md text-sm leading-6 text-[var(--app-muted)]">Cập nhật tên hiển thị và thông tin tài khoản của bạn.</p>
                </a>
            </section>
        </div>
    </div>
</x-app-layout>
