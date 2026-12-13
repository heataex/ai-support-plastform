<x-guest-layout>
    <div class="mb-4 rounded-xl border border-[var(--app-line)] bg-[#f7f5ef] p-4 text-sm leading-6 text-[var(--app-muted)]">
        {{ __('Cảm ơn bạn đã đăng ký. Hãy xác minh địa chỉ email bằng liên kết chúng tôi vừa gửi. Nếu chưa nhận được email, bạn có thể yêu cầu gửi lại.') }}
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 rounded-xl bg-[var(--app-teal-soft)] p-4 text-sm font-medium text-[var(--app-teal-dark)]">
            {{ __('Liên kết xác minh mới đã được gửi đến địa chỉ email của bạn.') }}
        </div>
    @endif

    <div class="mt-4 flex items-center justify-between">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf

            <div>
                <x-primary-button>
                    {{ __('Gửi lại email xác minh') }}
                </x-primary-button>
            </div>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit" class="rounded-md text-sm font-semibold text-slate-500 underline hover:text-[var(--app-ink)] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[var(--app-teal)]">
                {{ __('Đăng xuất') }}
            </button>
        </form>
    </div>
</x-guest-layout>
