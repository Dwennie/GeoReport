<x-layouts.auth
    title="Email verification"
    heading="Verify email"
    description="Before getting started, verify your email address by clicking the link we sent to your inbox."
>
    @if (($status ?? session('status')) === 'verification-link-sent')
        <div class="rounded-md border border-teal-300 bg-teal-50 p-3 text-center text-[13px] font-medium text-teal-900 dark:border-teal-500/40 dark:bg-teal-500/15 dark:text-teal-200">
            A new verification link has been sent to the email address you provided during registration.
        </div>
    @endif

    <form method="POST" action="{{ route('verification.send') }}" class="flex flex-col gap-4">
        @csrf
        <button
            type="submit"
            class="inline-flex h-9 w-full cursor-pointer items-center justify-center rounded-md bg-primary px-4 text-sm font-medium text-primary-foreground shadow-[0_1px_2px_rgba(15,45,74,0.12)] transition-[color,background-color] duration-150 hover:bg-[#18426B] dark:hover:bg-primary/90"
        >
            Resend verification email
        </button>
    </form>

    <form method="POST" action="{{ route('logout') }}" class="text-center">
        @csrf
        <button type="submit" class="cursor-pointer text-[13px] font-medium text-muted-foreground hover:text-foreground hover:underline">
            Sign out
        </button>
    </form>
</x-layouts.auth>
