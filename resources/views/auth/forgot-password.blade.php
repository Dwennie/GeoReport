<x-layouts.auth
    title="Forgot password"
    heading="Forgot password"
    description="Enter your email to receive a password reset link."
>
    @if ($status ?? session('status'))
        <div class="rounded-md border border-teal-300 bg-teal-50 p-3 text-center text-[13px] font-medium text-teal-900 dark:border-teal-500/40 dark:bg-teal-500/15 dark:text-teal-200">
            {{ $status ?? session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="flex flex-col gap-4">
        @csrf

        <div class="grid gap-1.5">
            <label for="email" class="text-sm font-medium leading-none text-foreground">Email address</label>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
                autofocus
                placeholder="name@example.com"
                class="flex h-9 w-full rounded-md border border-input bg-card px-3 py-1.5 text-sm text-foreground shadow-xs transition-[border-color,box-shadow] duration-150 placeholder:text-muted-foreground/80 focus-visible:border-primary focus-visible:ring-2 focus-visible:ring-primary/25 focus-visible:outline-none"
            />
            @error('email')
                <p class="text-[13px] text-destructive">{{ $message }}</p>
            @enderror
        </div>

        <button
            type="submit"
            class="inline-flex h-9 w-full cursor-pointer items-center justify-center rounded-md bg-primary px-4 text-sm font-medium text-primary-foreground shadow-[0_1px_2px_rgba(15,45,74,0.12)] transition-[color,background-color] duration-150 hover:bg-[#18426B] dark:hover:bg-primary/90"
        >
            Email password reset link
        </button>

        <div class="mt-2 text-center text-[13px] text-muted-foreground">
            <a href="{{ route('login') }}" class="font-medium text-primary underline-offset-4 hover:underline">
                Back to sign in
            </a>
        </div>
    </form>
</x-layouts.auth>
