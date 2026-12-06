<x-layouts.auth
    title="Two-factor authentication"
    heading="Two-factor authentication"
    description="Enter the authentication code provided by your authenticator app or a recovery code."
>
    <form method="POST" action="{{ route('two-factor.login.store') }}" class="flex flex-col gap-4">
        @csrf

        <div class="grid gap-1.5">
            <label for="code" class="text-sm font-medium leading-none text-foreground">Authentication code</label>
            <input
                id="code"
                type="text"
                name="code"
                inputmode="numeric"
                autofocus
                placeholder="6-digit code"
                class="flex h-9 w-full rounded-md border border-input bg-card px-3 py-1.5 text-sm text-foreground shadow-xs transition-[border-color,box-shadow] duration-150 placeholder:text-muted-foreground/80 focus-visible:border-primary focus-visible:ring-2 focus-visible:ring-primary/25 focus-visible:outline-none"
            />
            @error('code')
                <p class="text-[13px] text-destructive">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid gap-1.5">
            <label for="recovery_code" class="text-sm font-medium leading-none text-foreground">Or recovery code</label>
            <input
                id="recovery_code"
                type="text"
                name="recovery_code"
                placeholder="Emergency recovery code"
                class="flex h-9 w-full rounded-md border border-input bg-card px-3 py-1.5 text-sm text-foreground shadow-xs transition-[border-color,box-shadow] duration-150 placeholder:text-muted-foreground/80 focus-visible:border-primary focus-visible:ring-2 focus-visible:ring-primary/25 focus-visible:outline-none"
            />
            @error('recovery_code')
                <p class="text-[13px] text-destructive">{{ $message }}</p>
            @enderror
        </div>

        <button
            type="submit"
            class="inline-flex h-9 w-full cursor-pointer items-center justify-center rounded-md bg-primary px-4 text-sm font-medium text-primary-foreground shadow-[0_1px_2px_rgba(15,45,74,0.12)] transition-[color,background-color] duration-150 hover:bg-[#18426B] dark:hover:bg-primary/90"
        >
            Verify and sign in
        </button>
    </form>
</x-layouts.auth>
