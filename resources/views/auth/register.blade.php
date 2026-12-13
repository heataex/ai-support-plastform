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
                        Bắt đầu hành trình của bạn
                    </div>

                    <h1 class="text-4xl font-semibold leading-[1.15] tracking-tight xl:text-[3.35rem]">
                        Mọi cuộc trò chuyện
                        <span class="mt-1 block text-[#f0d7a6]">đều mở ra cơ hội mới.</span>
                    </h1>
                    <p class="mt-5 max-w-md text-sm leading-7 text-slate-300/80 sm:text-base">
                        Tạo tài khoản để đội ngũ của bạn kết nối, thấu hiểu và chăm sóc khách hàng tốt hơn mỗi ngày.
                    </p>

                    <figure class="relative mt-8 h-56 max-w-md overflow-hidden rounded-3xl border border-white/15">
                        <img
                            src="{{ asset('images/people/support-team.webp') }}"
                            alt="Nhân viên hỗ trợ đang lắng nghe khách hàng"
                            class="absolute inset-0 h-full w-full object-cover"
                        >
                        <div aria-hidden="true" class="absolute inset-0 bg-gradient-to-t from-[#182d2d]/95 via-[#182d2d]/20 to-transparent"></div>
                        <figcaption class="absolute inset-x-0 bottom-0 p-5 text-white">
                            <span class="inline-flex items-center gap-2 rounded-full bg-white/15 px-3 py-1.5 text-[11px] font-semibold text-[#f0d7a6] backdrop-blur-sm">
                                <span class="h-1.5 w-1.5 rounded-full bg-[#d3a54f]"></span>
                                Cùng nhau tạo trải nghiệm tốt hơn
                            </span>
                            <p class="mt-3 text-lg font-bold">Một đội ngũ vững vàng bắt đầu từ sự kết nối.</p>
                        </figcaption>
                    </figure>
                </div>

                <div class="relative z-10 flex items-center justify-between gap-4 text-[11px] text-slate-400">
                    <span>© {{ date('Y') }} AI SUPPORT PLATFORM</span>
                    <span class="text-right">Thấu hiểu hơn · Phục vụ tốt hơn</span>
                </div>
            </section>

            {{-- REGISTER PANEL --}}
            <section class="flex flex-col justify-center px-6 py-9 sm:px-12 sm:py-12 lg:px-12 xl:px-[4.5rem]">
                <div class="mx-auto w-full max-w-[410px]">
                    <div class="relative mb-6 h-28 overflow-hidden rounded-2xl lg:hidden">
                        <img src="{{ asset('images/people/support-team-02.webp') }}" alt="Đồng nghiệp cùng phối hợp hỗ trợ khách hàng" class="absolute inset-0 h-full w-full object-cover">
                        <div aria-hidden="true" class="absolute inset-0 bg-gradient-to-r from-[#182d2d]/80 to-transparent"></div>
                        <p class="absolute bottom-3 left-4 text-sm font-bold text-white">Cùng nhau chăm sóc khách hàng tốt hơn.</p>
                    </div>
                    <div class="mb-8 flex justify-center lg:hidden">
                        <img src="{{ asset('images/logo-aisupport.png') }}" alt="AI Support Platform" class="h-14 w-auto" />
                    </div>

                    <div class="mb-6">
                        <p class="mb-2.5 text-xs font-bold uppercase tracking-[0.2em] text-[#a9563e]">Tạo tài khoản mới</p>
                        <h2 class="text-3xl font-semibold tracking-tight text-slate-900 sm:text-[2rem]">Bắt đầu ngay hôm nay</h2>
                        <p class="mt-2.5 text-sm leading-6 text-slate-500">
                            Điền thông tin bên dưới để tham gia AI Support.
                        </p>
                    </div>

                    <form method="POST" action="{{ route('register') }}" class="space-y-4">
                        @csrf

                        <div>
                            <label for="name" class="mb-1.5 block text-sm font-semibold text-slate-700">Họ và tên</label>
                            <div class="relative">
                                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                                    <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                                        <circle cx="12" cy="8" r="4"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 21v-2a7 7 0 0 1 14 0v2"/>
                                    </svg>
                                </div>
                                <input
                                    id="name"
                                    type="text"
                                    name="name"
                                    value="{{ old('name') }}"
                                    required
                                    autofocus
                                    autocomplete="name"
                                    placeholder="Nguyễn Văn An"
                                    class="app-control h-12 bg-[#f7f5ef] pl-12 pr-4 text-sm transition placeholder:text-slate-400 hover:border-slate-300 focus:bg-white @error('name') border-red-400 focus:border-red-400 focus:ring-red-500/10 @enderror"
                                />
                            </div>
                            @error('name')
                                <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="email" class="mb-1.5 block text-sm font-semibold text-slate-700">Địa chỉ email</label>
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
                                    autocomplete="username"
                                    placeholder="ban@example.com"
                                    class="app-control h-12 bg-[#f7f5ef] pl-12 pr-4 text-sm transition placeholder:text-slate-400 hover:border-slate-300 focus:bg-white @error('email') border-red-400 focus:border-red-400 focus:ring-red-500/10 @enderror"
                                />
                            </div>
                            @error('email')
                                <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password" class="mb-1.5 block text-sm font-semibold text-slate-700">Mật khẩu</label>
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
                                    autocomplete="new-password"
                                    placeholder="Tạo mật khẩu"
                                    class="app-control h-12 bg-[#f7f5ef] pl-12 pr-4 text-sm transition placeholder:text-slate-400 hover:border-slate-300 focus:bg-white @error('password') border-red-400 focus:border-red-400 focus:ring-red-500/10 @enderror"
                                />
                            </div>
                            @error('password')
                                <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password_confirmation" class="mb-1.5 block text-sm font-semibold text-slate-700">Xác nhận mật khẩu</label>
                            <div class="relative">
                                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                                    <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                                        <rect x="4" y="10" width="16" height="11" rx="2"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 10V7a4 4 0 1 1 8 0v3"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m9 15 2 2 4-4"/>
                                    </svg>
                                </div>
                                <input
                                    id="password_confirmation"
                                    type="password"
                                    name="password_confirmation"
                                    required
                                    autocomplete="new-password"
                                    placeholder="Nhập lại mật khẩu"
                                    class="app-control h-12 bg-[#f7f5ef] pl-12 pr-4 text-sm transition placeholder:text-slate-400 hover:border-slate-300 focus:bg-white @error('password_confirmation') border-red-400 focus:border-red-400 focus:ring-red-500/10 @enderror"
                                />
                            </div>
                            @error('password_confirmation')
                                <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <button
                            type="submit"
                            class="app-button-primary group h-12 w-full"
                        >
                            Tạo tài khoản
                            <svg aria-hidden="true" class="h-4 w-4 transition-transform group-hover:translate-x-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/>
                            </svg>
                        </button>
                    </form>

                    <p class="mt-6 text-center text-sm text-slate-500">
                        Đã có tài khoản?
                        <a href="{{ route('login') }}" class="font-semibold text-[var(--app-teal)] transition hover:text-[var(--app-teal-dark)]">Đăng nhập</a>
                    </p>

                    <div class="mt-8 border-t border-slate-100 pt-4 text-center">
                        <p class="text-[11px] leading-5 text-slate-400">
                            Tạo tài khoản miễn phí trên<br class="sm:hidden">
                            <span class="font-medium text-slate-500">AI Support Platform</span>
                        </p>
                    </div>
                </div>
            </section>
        </div>
    </main>
</x-guest-layout>
