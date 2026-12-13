
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'AI Support Platform')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>
<body class="min-h-screen bg-[var(--app-canvas)] font-sans antialiased text-[var(--app-ink)]">
    @if (request()->routeIs('login', 'register'))
        {{ $slot }}
    @else
        <main class="flex min-h-screen items-center justify-center px-4 py-6 sm:px-6 lg:px-8">
            <section class="grid w-full max-w-[1040px] overflow-hidden rounded-[2rem] border border-[var(--app-line)] bg-[var(--app-paper)] shadow-[0_28px_70px_-45px_rgba(38,58,60,0.5)] md:grid-cols-[0.9fr_1.1fr]">
                <aside class="relative hidden min-h-[520px] overflow-hidden bg-[#263a3c] text-white md:flex md:flex-col md:justify-between">
                    <img src="{{ asset('images/people/support-team-02.webp') }}" alt="Đội ngũ hỗ trợ khách hàng đang phối hợp" class="absolute inset-0 h-full w-full object-cover">
                    <div aria-hidden="true" class="absolute inset-0 bg-gradient-to-t from-[#182d2d]/95 via-[#182d2d]/60 to-[#182d2d]/25"></div>
                    <a href="{{ url('/') }}" class="relative z-10 m-8 inline-flex w-fit rounded-xl bg-[#fffefa] px-3 py-2">
                        <img src="{{ asset('images/logo-aisupport.png') }}" alt="AI Support Platform" class="h-9 w-auto">
                    </a>
                    <div class="relative z-10 p-8">
                        <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#f0d7a6]">Luôn có người đồng hành</p>
                        <h1 class="mt-3 text-3xl font-bold leading-tight">Hỗ trợ gần gũi, bắt đầu từ sự lắng nghe.</h1>
                    </div>
                </aside>

                <section class="flex flex-col justify-center px-6 py-8 sm:px-10 sm:py-12">
                    <div class="relative mb-6 h-32 overflow-hidden rounded-2xl md:hidden">
                        <img src="{{ asset('images/people/support-team.webp') }}" alt="Nhân viên chăm sóc khách hàng đang làm việc cùng đồng nghiệp" class="absolute inset-0 h-full w-full object-cover">
                        <div aria-hidden="true" class="absolute inset-0 bg-gradient-to-r from-[#182d2d]/80 to-transparent"></div>
                        <p class="absolute bottom-3 left-4 text-sm font-bold text-white">Đội ngũ luôn sẵn sàng hỗ trợ.</p>
                    </div>
                    <div class="mb-6 flex justify-center md:hidden">
                        <img src="{{ asset('images/logo-aisupport.png') }}" alt="AI Support Platform" class="h-12 w-auto">
                    </div>
                    <div class="mx-auto w-full max-w-[440px]">
                        {{ $slot }}
                    </div>
                </section>
            </section>
        </main>
    @endif

    @stack('scripts')
</body>
</html>
