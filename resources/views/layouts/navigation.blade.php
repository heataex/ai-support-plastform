<nav x-data="{ menuOpen: false, accountOpen: false }" class="sticky top-0 z-40 border-b border-[#364c4e] bg-[#263a3c] shadow-[0_8px_24px_-18px_rgba(24,44,45,0.7)]">
    <div class="mx-auto flex h-[72px] w-full items-center gap-8 px-4 sm:px-6 lg:px-8">
        <a href="{{ route('dashboard') }}" class="flex shrink-0 items-center rounded-xl bg-[#fffefa] px-3 py-1.5 focus:outline-none focus:ring-4 focus:ring-[#f0d7a6]/30" aria-label="AI Support - Trang tổng quan">
            <img src="{{ asset('images/logo-aisupport.png') }}" alt="AI Support Platform" class="h-9 w-auto object-contain">
        </a>

        <div class="hidden h-full items-center gap-1 sm:flex">
            <a
                href="{{ route('dashboard') }}"
                @if (request()->routeIs('dashboard')) aria-current="page" @endif
                class="inline-flex h-11 items-center gap-2 rounded-xl px-4 text-sm font-semibold transition {{ request()->routeIs('dashboard') ? 'bg-[#f0d7a6] text-[#263a3c]' : 'text-white/75 hover:bg-white/10 hover:text-white' }}"
            >
                <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                    <rect x="3.5" y="3.5" width="7" height="7" rx="1.5" stroke-width="1.7" />
                    <rect x="13.5" y="3.5" width="7" height="7" rx="1.5" stroke-width="1.7" />
                    <rect x="3.5" y="13.5" width="7" height="7" rx="1.5" stroke-width="1.7" />
                    <rect x="13.5" y="13.5" width="7" height="7" rx="1.5" stroke-width="1.7" />
                </svg>
                Tổng quan
            </a>
            <a
                href="{{ route('dashboard.conversations.index') }}"
                @if (request()->routeIs('dashboard.conversations.*')) aria-current="page" @endif
                class="inline-flex h-11 items-center gap-2 rounded-xl px-4 text-sm font-semibold transition {{ request()->routeIs('dashboard.conversations.*') ? 'bg-[#f0d7a6] text-[#263a3c]' : 'text-white/75 hover:bg-white/10 hover:text-white' }}"
            >
                <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                    <path d="M20 11.5a7.5 7.5 0 0 1-7.5 7.5H5l1.8-3.6A7.5 7.5 0 1 1 20 11.5Z" stroke-width="1.7" stroke-linejoin="round" />
                    <path d="M8.5 11.5h7" stroke-width="1.7" stroke-linecap="round" />
                </svg>
                Hộp thư
            </a>
            @if (Auth::user()->isAdmin())
                <a
                    href="{{ route('admin.index') }}"
                    @if (request()->routeIs('admin.*')) aria-current="page" @endif
                    class="inline-flex h-11 items-center gap-2 rounded-xl px-4 text-sm font-semibold transition {{ request()->routeIs('admin.*') ? 'bg-[#f0d7a6] text-[#263a3c]' : 'text-white/75 hover:bg-white/10 hover:text-white' }}"
                >
                    <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                        <path d="M12 3 4.5 6v5.5c0 4.5 3.2 7.8 7.5 9.5 4.3-1.7 7.5-5 7.5-9.5V6L12 3Z" stroke-width="1.7" stroke-linejoin="round" />
                        <path d="m9 12 2 2 4-4" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    Quản trị
                </a>
            @endif
        </div>

        <div class="ml-auto flex items-center gap-2">
            <div class="relative hidden sm:block" @click.outside="accountOpen = false">
                <button
                    type="button"
                    @click="accountOpen = ! accountOpen"
                    :aria-expanded="accountOpen.toString()"
                    aria-haspopup="menu"
                    class="flex items-center gap-3 rounded-xl border border-transparent py-1.5 pl-2 pr-3 text-left transition hover:border-white/15 hover:bg-white/10 focus:outline-none focus:ring-4 focus:ring-[#f0d7a6]/20"
                >
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#c96e52] text-sm font-bold text-white shadow-sm">
                        {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(Auth::user()->name, 0, 1)) }}
                    </span>
                    <span class="hidden min-w-0 lg:block">
                        <span class="block max-w-40 truncate text-sm font-semibold text-white">{{ Auth::user()->name }}</span>
                        <span class="block text-[11px] text-white/55">Tài khoản của bạn</span>
                    </span>
                    <svg class="h-4 w-4 text-white/55 transition" :class="{ 'rotate-180': accountOpen }" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                        <path d="m7 10 5 5 5-5" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </button>

                <div
                    x-cloak
                    x-show="accountOpen"
                    x-transition:enter="transition ease-out duration-150"
                    x-transition:enter-start="translate-y-1 scale-95 opacity-0"
                    x-transition:enter-end="translate-y-0 scale-100 opacity-100"
                    x-transition:leave="transition ease-in duration-100"
                    x-transition:leave-start="translate-y-0 scale-100 opacity-100"
                    x-transition:leave-end="translate-y-1 scale-95 opacity-0"
                    class="absolute right-0 top-full z-50 mt-2 w-64 origin-top-right rounded-2xl border border-[var(--app-line)] bg-[var(--app-paper)] p-2 shadow-xl shadow-slate-900/10"
                    role="menu"
                >
                    <div class="border-b border-[var(--app-line)] px-3 py-3">
                        <p class="truncate text-sm font-semibold text-slate-900">{{ Auth::user()->name }}</p>
                        <p class="truncate text-xs text-slate-500">{{ Auth::user()->email }}</p>
                    </div>
                    <a href="{{ route('profile.edit') }}" role="menuitem" class="mt-1 flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-600 transition hover:bg-[#f3f0e9] hover:text-[#24766d]">
                        <svg class="h-4 w-4 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                            <circle cx="12" cy="8" r="4" stroke-width="1.7" />
                            <path d="M5 21v-2a7 7 0 0 1 14 0v2" stroke-width="1.7" stroke-linecap="round" />
                        </svg>
                        Hồ sơ cá nhân
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" role="menuitem" class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-left text-sm font-medium text-rose-600 transition hover:bg-rose-50">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                <path d="M10 17l5-5-5-5m5 5H3m9-9h6a3 3 0 0 1 3 3v12a3 3 0 0 1-3 3h-6" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            Đăng xuất
                        </button>
                    </form>
                </div>
            </div>

            <button
                type="button"
                @click="menuOpen = ! menuOpen"
                :aria-expanded="menuOpen.toString()"
                aria-label="Mở menu điều hướng"
                class="flex h-10 w-10 items-center justify-center rounded-xl border border-white/15 text-white/80 transition hover:bg-white/10 focus:outline-none focus:ring-4 focus:ring-[#f0d7a6]/20 sm:hidden"
            >
                <svg x-show="!menuOpen" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                    <path d="M4 7h16M4 12h16M4 17h16" stroke-width="1.8" stroke-linecap="round" />
                </svg>
                <svg x-show="menuOpen" x-cloak class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                    <path d="m6 6 12 12M18 6 6 18" stroke-width="1.8" stroke-linecap="round" />
                </svg>
            </button>
        </div>
    </div>

    <div x-cloak x-show="menuOpen" x-transition class="border-t border-white/10 bg-[#263a3c] px-4 py-3 sm:hidden">
        <div class="mx-auto grid w-full gap-1">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-semibold {{ request()->routeIs('dashboard') ? 'bg-[#f0d7a6] text-[#263a3c]' : 'text-white/75 hover:bg-white/10 hover:text-white' }}">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                    <rect x="3.5" y="3.5" width="7" height="7" rx="1.5" stroke-width="1.7" />
                    <rect x="13.5" y="3.5" width="7" height="7" rx="1.5" stroke-width="1.7" />
                    <rect x="3.5" y="13.5" width="7" height="7" rx="1.5" stroke-width="1.7" />
                    <rect x="13.5" y="13.5" width="7" height="7" rx="1.5" stroke-width="1.7" />
                </svg>
                Tổng quan
            </a>
            <a href="{{ route('dashboard.conversations.index') }}" class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-semibold {{ request()->routeIs('dashboard.conversations.*') ? 'bg-[#f0d7a6] text-[#263a3c]' : 'text-white/75 hover:bg-white/10 hover:text-white' }}">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                    <path d="M20 11.5a7.5 7.5 0 0 1-7.5 7.5H5l1.8-3.6A7.5 7.5 0 1 1 20 11.5Z" stroke-width="1.7" stroke-linejoin="round" />
                    <path d="M8.5 11.5h7" stroke-width="1.7" stroke-linecap="round" />
                </svg>
                Hộp thư
            </a>
            @if (Auth::user()->isAdmin())
                <a href="{{ route('admin.index') }}" class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-semibold {{ request()->routeIs('admin.*') ? 'bg-[#f0d7a6] text-[#263a3c]' : 'text-white/75 hover:bg-white/10 hover:text-white' }}">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                        <path d="M12 3 4.5 6v5.5c0 4.5 3.2 7.8 7.5 9.5 4.3-1.7 7.5-5 7.5-9.5V6L12 3Z" stroke-width="1.7" stroke-linejoin="round" />
                        <path d="m9 12 2 2 4-4" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    Quản trị
                </a>
            @endif

            <div class="mt-2 flex items-center gap-3 border-t border-white/10 px-3 py-4">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#c96e52] text-sm font-bold text-white">
                    {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(Auth::user()->name, 0, 1)) }}
                </span>
                <span class="min-w-0 flex-1">
                    <span class="block truncate text-sm font-semibold text-white">{{ Auth::user()->name }}</span>
                    <span class="block truncate text-xs text-white/60">{{ Auth::user()->email }}</span>
                </span>
                <a href="{{ route('profile.edit') }}" class="rounded-lg px-2.5 py-2 text-xs font-semibold text-[#f0d7a6] hover:bg-white/10">Hồ sơ</a>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex w-full items-center gap-3 rounded-xl px-3 py-3 text-left text-sm font-semibold text-rose-600 transition hover:bg-rose-50">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                        <path d="M10 17l5-5-5-5m5 5H3m9-9h6a3 3 0 0 1 3 3v12a3 3 0 0 1-3 3h-6" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    Đăng xuất
                </button>
            </form>
        </div>
    </div>
</nav>
