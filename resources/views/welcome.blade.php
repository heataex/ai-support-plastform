<!DOCTYPE html>
<html lang="vi">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>AI Support Platform</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-[var(--app-canvas)] font-sans antialiased text-[var(--app-ink)]">
        <div class="mx-auto max-w-[1440px] px-4 sm:px-6 lg:px-8">
            <header class="flex items-center justify-between gap-5 py-5">
                <a href="{{ url('/') }}" class="inline-flex rounded-xl bg-[var(--app-paper)] px-3 py-2" aria-label="AI Support Platform">
                    <img src="{{ asset('images/logo-aisupport.png') }}" alt="AI Support Platform" class="h-10 w-auto">
                </a>

                <nav class="flex items-center gap-2 sm:gap-3" aria-label="Điều hướng chính">
                    @auth
                        <a href="{{ route('dashboard') }}" class="rounded-xl px-3 py-2 text-sm font-semibold text-[var(--app-ink)] transition hover:bg-white/70 sm:px-4">Vào không gian làm việc</a>
                    @else
                        <a href="{{ route('login') }}" class="rounded-xl px-3 py-2 text-sm font-semibold text-[var(--app-ink)] transition hover:bg-white/70 sm:px-4">Đăng nhập</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="rounded-xl bg-[var(--app-teal)] px-4 py-2.5 text-sm font-bold text-white transition hover:bg-[var(--app-teal-dark)] focus:outline-none focus:ring-4 focus:ring-[var(--app-teal)]/20">Tạo tài khoản</a>
                        @endif
                    @endauth
                </nav>
            </header>

            <main class="pb-10 pt-5 sm:pb-14 sm:pt-10">
                <section class="grid overflow-hidden rounded-[2rem] border border-[var(--app-line)] bg-[var(--app-paper)] shadow-[0_26px_70px_-48px_rgba(38,58,60,0.5)] lg:grid-cols-[1.05fr_0.95fr]">
                    <div class="flex flex-col items-start justify-center px-6 py-10 sm:px-10 sm:py-14 lg:px-14">
                        <span class="inline-flex items-center gap-2 rounded-full bg-[var(--app-clay-soft)] px-3.5 py-2 text-xs font-bold text-[#a9563e]">
                            <span class="h-2 w-2 rounded-full bg-[var(--app-clay)]"></span>
                            Hỗ trợ khách hàng, gần gũi hơn
                        </span>
                        <h1 class="mt-6 max-w-[16ch] text-4xl font-bold leading-[1.12] tracking-tight text-[var(--app-ink)] sm:text-5xl lg:text-[3.45rem]">
                            Chăm sóc tận tâm, trong từng cuộc trò chuyện.
                        </h1>
                        <p class="mt-5 max-w-xl text-base leading-7 text-[var(--app-muted)]">
                            Một hộp thư rõ ràng để đội ngũ theo sát yêu cầu và phản hồi khách hàng bằng sự tận tâm.
                        </p>
                        <div class="mt-8 flex flex-wrap items-center gap-3">
                            @auth
                                <a href="{{ route('dashboard.conversations.index') }}" class="app-button-primary">
                                    Mở hộp thư
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                        <path d="M5 12h14m-6-6 6 6-6 6" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </a>
                            @else
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="app-button-primary">
                                        Bắt đầu sử dụng
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                            <path d="M5 12h14m-6-6 6 6-6 6" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                    </a>
                                @endif
                                <a href="{{ route('login') }}" class="rounded-xl px-4 py-3 text-sm font-semibold text-[var(--app-ink)] transition hover:bg-[#f4f2ec]">Đăng nhập</a>
                            @endauth
                        </div>
                        <div class="mt-9 flex flex-wrap gap-x-6 gap-y-2 border-t border-[var(--app-line)] pt-5 text-xs font-medium text-[var(--app-muted)]">
                            <span class="inline-flex items-center gap-2">
                                <span class="h-2 w-2 rounded-full bg-[#63a58c]"></span>
                                Lịch sử hội thoại rõ ràng
                            </span>
                            <span class="inline-flex items-center gap-2">
                                <span class="h-2 w-2 rounded-full bg-[var(--app-gold)]"></span>
                                Phản hồi từ một hộp thư
                            </span>
                        </div>
                    </div>

                    <figure class="relative min-h-[440px] overflow-hidden bg-[#263a3c] sm:min-h-[520px] lg:min-h-[650px]">
                        <img
                            src="{{ asset('images/people/support-team.webp') }}"
                            alt="Nhân viên chăm sóc khách hàng đang làm việc cùng đồng nghiệp"
                            class="absolute inset-0 h-full w-full object-cover"
                        >
                        <div aria-hidden="true" class="absolute inset-0 bg-gradient-to-t from-[#182d2d]/95 via-[#182d2d]/25 to-[#182d2d]/5"></div>

                        <div class="absolute right-5 top-5 flex items-center gap-3 rounded-2xl border border-white/70 bg-[var(--app-paper)]/95 px-4 py-3 shadow-xl sm:right-7 sm:top-7">
                            <span class="relative flex h-11 w-11 overflow-hidden rounded-full ring-2 ring-white">
                                <img src="{{ asset('images/people/visitor-01.webp') }}" alt="" class="h-full w-full object-cover">
                                <span class="absolute bottom-0 right-0 h-3 w-3 rounded-full border-2 border-white bg-[#5b9b79]"></span>
                            </span>
                            <span>
                                <span class="block text-sm font-bold text-[var(--app-ink)]">Đội ngũ hỗ trợ</span>
                                <span class="mt-0.5 block text-xs text-[var(--app-muted)]">Đang sẵn sàng lắng nghe</span>
                            </span>
                        </div>

                        <figcaption class="absolute inset-x-0 bottom-0 p-6 text-white sm:p-8 lg:p-10">
                            <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#f0d7a6]">Tận tâm trong từng cuộc trò chuyện</p>
                            <h2 class="mt-3 max-w-lg text-2xl font-bold leading-tight sm:text-3xl">Khách hàng luôn được lắng nghe bởi người thật.</h2>
                            <div class="mt-5 flex items-center gap-3">
                                <div class="flex -space-x-3" aria-hidden="true">
                                    <img src="{{ asset('images/people/visitor-01.webp') }}" alt="" class="h-9 w-9 rounded-full border-2 border-[#263a3c] object-cover">
                                    <img src="{{ asset('images/people/visitor-02.webp') }}" alt="" class="h-9 w-9 rounded-full border-2 border-[#263a3c] object-cover">
                                    <img src="{{ asset('images/people/visitor-05.webp') }}" alt="" class="h-9 w-9 rounded-full border-2 border-[#263a3c] object-cover">
                                </div>
                                <span class="text-xs font-medium text-white/80">Một đội ngũ, cùng bạn giải quyết vấn đề.</span>
                            </div>
                        </figcaption>
                    </figure>
                </section>

                <section class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3" aria-label="Điểm nổi bật">
                    <article class="rounded-2xl border border-[var(--app-line)] bg-[var(--app-paper)] p-5">
                        <p class="text-xs font-bold uppercase tracking-[0.14em] text-[#a9563e]">01 · Tập trung</p>
                        <h2 class="mt-3 text-base font-bold text-[var(--app-ink)]">Mọi hội thoại ở một nơi</h2>
                        <p class="mt-2 text-sm leading-6 text-[var(--app-muted)]">Tìm kiếm và lọc yêu cầu để nhanh chóng đến đúng khách hàng.</p>
                    </article>
                    <article class="rounded-2xl border border-[var(--app-line)] bg-[var(--app-paper)] p-5">
                        <p class="text-xs font-bold uppercase tracking-[0.14em] text-[var(--app-teal)]">02 · Thấu hiểu</p>
                        <h2 class="mt-3 text-base font-bold text-[var(--app-ink)]">Theo dõi trọn vẹn ngữ cảnh</h2>
                        <p class="mt-2 text-sm leading-6 text-[var(--app-muted)]">Lịch sử trao đổi giúp đội ngũ tiếp nối hỗ trợ tự nhiên và chính xác.</p>
                    </article>
                    <article class="rounded-2xl border border-[var(--app-line)] bg-[var(--app-paper)] p-5">
                        <p class="text-xs font-bold uppercase tracking-[0.14em] text-[#98702e]">03 · Kết nối</p>
                        <h2 class="mt-3 text-base font-bold text-[var(--app-ink)]">Phản hồi kịp thời</h2>
                        <p class="mt-2 text-sm leading-6 text-[var(--app-muted)]">Trao đổi theo thời gian thực để khách hàng luôn biết yêu cầu đang được xử lý.</p>
                    </article>
                </section>
            </main>

            <footer class="flex flex-col justify-between gap-2 border-t border-[var(--app-line)] py-5 text-xs text-[var(--app-muted)] sm:flex-row">
                <span>© {{ date('Y') }} AI Support Platform</span>
                <span>Thấu hiểu hơn · Phục vụ tốt hơn</span>
            </footer>
        </div>
    </body>
</html>
