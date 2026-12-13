<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold leading-tight text-[var(--app-ink)]">
            {{ __('Hồ sơ cá nhân') }}
        </h2>
    </x-slot>

    <div class="bg-[var(--app-canvas)] py-8 sm:py-10">
        <div class="mx-auto max-w-7xl space-y-5 px-4 sm:px-6 lg:px-8">
            <section class="relative isolate min-h-[220px] overflow-hidden rounded-3xl bg-[#263a3c] text-white shadow-lg">
                <img
                    src="{{ asset('images/people/support-team-02.webp') }}"
                    alt="Đội ngũ đồng nghiệp cùng phối hợp trong công việc"
                    class="absolute inset-0 h-full w-full object-cover"
                >
                <div aria-hidden="true" class="absolute inset-0 bg-gradient-to-r from-[#182d2d]/95 via-[#182d2d]/75 to-[#182d2d]/20"></div>
                <div class="relative z-10 max-w-2xl px-6 py-8 sm:px-9 sm:py-10">
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#f0d7a6]">Không gian của bạn</p>
                    <h2 class="mt-3 text-2xl font-bold tracking-tight sm:text-3xl">Thông tin cá nhân, luôn được cập nhật.</h2>
                    <p class="mt-2 max-w-xl text-sm leading-6 text-white/75">Quản lý thông tin tài khoản và bảo mật để đội ngũ có thể tập trung chăm sóc khách hàng.</p>
                </div>
            </section>

            <div class="rounded-2xl border border-[var(--app-line)] bg-[var(--app-paper)] p-5 shadow-sm sm:p-8">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="rounded-2xl border border-[var(--app-line)] bg-[var(--app-paper)] p-5 shadow-sm sm:p-8">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="rounded-2xl border border-[#efd4c9] bg-[var(--app-paper)] p-5 shadow-sm sm:p-8">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
