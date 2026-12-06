<x-layouts.auth
    title="Reset password"
    heading="Reset password"
    description="Enter your new password below."
>
    <form method="POST" action="{{ route('password.update') }}" class="flex flex-col gap-4">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}" />

        <div class="grid gap-1.5">
            <label for="email" class="text-sm font-medium leading-none text-foreground">Email</label>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email', $email) }}"
                readonly
                class="flex h-9 w-full rounded-md border border-input bg-muted px-3 py-1.5 text-sm text-foreground"
            />
            @error('email')
                <p class="text-[13px] text-destructive">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid gap-1.5">
            <label for="password" class="text-sm font-medium leading-none text-foreground">New password</label>
            <input
                id="password"
                type="password"
                name="password"
                required
                autofocus
                placeholder="••••••••"
                class="flex h-9 w-full rounded-md border border-input bg-card px-3 py-1.5 text-sm text-foreground shadow-xs transition-[border-color,box-shadow] duration-150 placeholder:text-muted-foreground/80 focus-visible:border-primary focus-visible:ring-2 focus-visible:ring-primary/25 focus-visible:outline-none"
            />
            @error('password')
                <p class="text-[13px] text-destructive">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid gap-1.5">
            <label for="password_confirmation" class="text-sm font-medium leading-none text-foreground">Confirm password</label>
            <input
                id="password_confirmation"
                type="password"
                name="password_confirmation"
                required
                placeholder="••••••••"
                class="flex h-9 w-full rounded-md border border-input bg-card px-3 py-1.5 text-sm text-foreground shadow-xs transition-[border-color,box-shadow] duration-150 placeholder:text-muted-foreground/80 focus-visible:border-primary focus-visible:ring-2 focus-visible:ring-primary/25 focus-visible:outline-none"
            />
            @error('password_confirmation')
                <p class="text-[13px] text-destructive">{{ $message }}</p>
            @enderror
        </div>

        <button
            type="submit"
            class="inline-flex h-9 w-full cursor-pointer items-center justify-center rounded-md bg-primary px-4 text-sm font-medium text-primary-foreground shadow-[0_1px_2px_rgba(15,45,74,0.12)] transition-[color,background-color] duration-150 hover:bg-[#18426B] dark:hover:bg-primary/90"
        >
            Reset password
        </button>
    </form>
</x-layouts.auth>
