<x-guest-layout>
    <main class="flex min-h-screen items-center justify-center bg-[var(--app-canvas)] px-4 py-6 sm:px-6 lg:px-8">
        <div class="grid w-full max-w-[1180px] overflow-hidden rounded-[2rem] border border-[var(--app-line)] bg-[var(--app-paper)] shadow-[0_28px_70px_-45px_rgba(38,58,60,0.5)] lg:min-h-[740px] lg:grid-cols-[1.05fr_0.95fr]">
            {{-- BRAND PANEL --}}
            <section class="relative hidden flex-col justify-between overflow-hidden bg-[#263a3c] p-10 text-white sm:p-12 lg:flex xl:p-14">
                <div aria-hidden="true" class="absolute inset-y-0 right-0 w-2 bg-[#d3a54f]"></div>

                <div class="relative z-10 flex items-center">
                                        <div class="rounded-2xl bg-[#fffefa] px-4 py-2">
                                            <img src="{{ asset('images/logo-aisupport.png') }}" alt="AI Support Platform" class="h-12 w-auto" />
                                        </div>
                </div>

                <div class="relative z-10 my-12 max-w-xl">
                    <div class="mb-6 inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3.5 py-2 text-xs font-medium text-[#f3d996]">
                        <span class="h-2 w-2 rounded-full bg-[#d3a54f]"></span>
                        Luôn sẵn sàng đồng hành
                    </div>

                    <h1 class="text-4xl font-semibold leading-[1.15] tracking-tight xl:text-[3.35rem]">
                        Chăm sóc khách hàng
                        <span class="mt-1 block text-[#f0d7a6]">theo cách thông minh hơn.</span>
                    </h1>
                    <p class="mt-5 max-w-md text-sm leading-7 text-slate-300/80 sm:text-base">
                        Kết hợp công nghệ hỗ trợ với sự tận tâm của con người, để mỗi cuộc trò chuyện đều hữu ích.
                    </p>

                    <figure class="relative mt-8 h-56 max-w-md overflow-hidden rounded-3xl border border-white/15">
                        <img
                            src="{{ asset('images/people/support-team-02.webp') }}"
                            alt="Đồng nghiệp cùng phối hợp hỗ trợ khách hàng"
                            class="absolute inset-0 h-full w-full object-cover"
                        >
                        <div aria-hidden="true" class="absolute inset-0 bg-gradient-to-t from-[#182d2d]/95 via-[#182d2d]/20 to-transparent"></div>
                        <figcaption class="absolute inset-x-0 bottom-0 p-5 text-white">
                            <span class="inline-flex items-center gap-2 rounded-full bg-white/15 px-3 py-1.5 text-[11px] font-semibold text-[#f0d7a6] backdrop-blur-sm">
                                <span class="h-1.5 w-1.5 rounded-full bg-[#d3a54f]"></span>
                                Đồng hành bằng sự tận tâm
                            </span>
                            <p class="mt-3 text-lg font-bold">Mỗi khách hàng đều xứng đáng được lắng nghe.</p>
                        </figcaption>
                    </figure>
                </div>

                <div class="relative z-10 flex items-center justify-between gap-4 text-[11px] text-slate-400">
                    <span>© {{ date('Y') }} AI SUPPORT PLATFORM</span>
                    <span class="text-right">Thấu hiểu hơn · Phục vụ tốt hơn</span>
                </div>
            </section>

            {{-- LOGIN PANEL --}}
            <section class="flex flex-col justify-center px-6 py-10 sm:px-12 sm:py-14 lg:px-12 xl:px-[4.5rem]">
                <div class="mx-auto w-full max-w-[410px]">
                    <div class="relative mb-6 h-28 overflow-hidden rounded-2xl lg:hidden">
                        <img src="{{ asset('images/people/support-team.webp') }}" alt="Nhân viên chăm sóc khách hàng đang làm việc cùng đồng nghiệp" class="absolute inset-0 h-full w-full object-cover">
                        <div aria-hidden="true" class="absolute inset-0 bg-gradient-to-r from-[#182d2d]/80 to-transparent"></div>
                        <p class="absolute bottom-3 left-4 text-sm font-bold text-white">Lắng nghe. Thấu hiểu. Hỗ trợ.</p>
                    </div>
                    <div class="mb-10 flex justify-center lg:hidden">
                        <img src="{{ asset('images/logo-aisupport.png') }}" alt="AI Support Platform" class="h-14 w-auto" />
                    </div>

                    <div class="mb-8">
                        <p class="mb-3 text-xs font-bold uppercase tracking-[0.2em] text-[#a9563e]">Chào mừng trở lại</p>
                        <h2 class="text-3xl font-semibold tracking-tight text-slate-900 sm:text-[2rem]">Đăng nhập tài khoản</h2>
                        <p class="mt-3 text-sm leading-6 text-slate-500">
                            Tiếp tục quản lý và mang đến trải nghiệm tốt hơn cho khách hàng của bạn.
                        </p>
                    </div>

                    <x-auth-session-status class="mb-5" :status="session('status')" />

                    <form method="POST" action="{{ route('login') }}" class="space-y-5">
                        @csrf

                        <div>
                            <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">Địa chỉ email</label>
                            <div class="relative">
                                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                                    <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m3 7 9 6 9-6M5 5h14a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2Z"/>
                                    </svg>
                                </div>
                                <input
                                    id="email"
                                    type="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    required
                                    autofocus
                                    autocomplete="username"
                                    placeholder="ban@example.com"
                                    class="app-control h-[52px] bg-[#f7f5ef] pl-12 pr-4 text-sm transition placeholder:text-slate-400 hover:border-slate-300 focus:bg-white @error('email') border-red-400 focus:border-red-400 focus:ring-red-500/10 @enderror"
                                />
                            </div>
                            @error('email')
                                <p class="mt-2 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <div class="mb-2 flex items-center justify-between gap-3">
                                <label for="password" class="text-sm font-semibold text-slate-700">Mật khẩu</label>
                                @if (Route::has('password.request'))
                                    <a href="{{ route('password.request') }}" class="text-xs font-semibold text-[var(--app-teal)] transition hover:text-[var(--app-teal-dark)]">
                                        Quên mật khẩu?
                                    </a>
                                @endif
                            </div>
                            <div class="relative">
                                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                                    <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                                        <rect x="4" y="10" width="16" height="11" rx="2"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 10V7a4 4 0 1 1 8 0v3"/>
                                    </svg>
                                </div>
                                <input
                                    id="password"
                                    type="password"
                                    name="password"
                                    required
                                    autocomplete="current-password"
                                    placeholder="Nhập mật khẩu của bạn"
                                    class="app-control h-[52px] bg-[#f7f5ef] pl-12 pr-4 text-sm transition placeholder:text-slate-400 hover:border-slate-300 focus:bg-white @error('password') border-red-400 focus:border-red-400 focus:ring-red-500/10 @enderror"
                                />
                            </div>
                            @error('password')
                                <p class="mt-2 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <label for="remember_me" class="flex w-fit cursor-pointer items-center gap-2.5 py-1 text-sm text-slate-600">
                            <input
                                id="remember_me"
                                type="checkbox"
                                name="remember"
                                @checked(old('remember'))
                                class="h-4 w-4 rounded border-slate-300 text-[var(--app-teal)] focus:ring-[var(--app-teal)]"
                            />
                            Ghi nhớ đăng nhập
                        </label>

                        <button
                            type="submit"
                            class="app-button-primary group h-[52px] w-full"
                        >
                            Đăng nhập
                            <svg aria-hidden="true" class="h-4 w-4 transition-transform group-hover:translate-x-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/>
                            </svg>
                        </button>
                    </form>

                    @if (Route::has('register'))
                        <p class="mt-7 text-center text-sm text-slate-500">
                            Chưa có tài khoản?
                            <a href="{{ route('register') }}" class="font-semibold text-[var(--app-teal)] transition hover:text-[var(--app-teal-dark)]">Đăng ký ngay</a>
                        </p>
                    @endif

                    <div class="mt-10 border-t border-slate-100 pt-5 text-center">
                        <p class="text-[11px] leading-5 text-slate-400">
                            Đăng nhập an toàn vào nền tảng<br class="sm:hidden">
                            <span class="font-medium text-slate-500">AI Support Platform</span>
                        </p>
                    </div>
                </div>
            </section>
        </div>
    </main>
</x-guest-layout>
