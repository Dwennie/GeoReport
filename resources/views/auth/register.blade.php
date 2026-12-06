<x-layouts.auth
    title="Register · GeoReport"
    heading="Create an account"
    description="Register as a Loon resident to submit and track local community concerns."
>
    <form method="POST" action="{{ route('register.store') }}" class="flex flex-col gap-4">
        @csrf

        <div class="grid gap-1.5">
            <label for="name" class="text-sm font-medium leading-none text-foreground">Full name</label>
            <input
                id="name"
                type="text"
                name="name"
                value="{{ old('name') }}"
                required
                autofocus
                autocomplete="name"
                placeholder="Juan Dela Cruz"
                class="flex h-9 w-full rounded-md border border-input bg-card px-3 py-1.5 text-sm text-foreground shadow-xs transition-[border-color,box-shadow] duration-150 placeholder:text-muted-foreground/80 focus-visible:border-primary focus-visible:ring-2 focus-visible:ring-primary/25 focus-visible:outline-none"
            />
            @error('name')
                <p class="text-[13px] text-destructive">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid gap-1.5">
            <label for="email" class="text-sm font-medium leading-none text-foreground">Email address</label>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
                autocomplete="email"
                placeholder="juan@example.com"
                class="flex h-9 w-full rounded-md border border-input bg-card px-3 py-1.5 text-sm text-foreground shadow-xs transition-[border-color,box-shadow] duration-150 placeholder:text-muted-foreground/80 focus-visible:border-primary focus-visible:ring-2 focus-visible:ring-primary/25 focus-visible:outline-none"
            />
            @error('email')
                <p class="text-[13px] text-destructive">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid gap-1.5">
            <label for="password" class="text-sm font-medium leading-none text-foreground">Password</label>
            <input
                id="password"
                type="password"
                name="password"
                required
                autocomplete="new-password"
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
                autocomplete="new-password"
                placeholder="••••••••"
                class="flex h-9 w-full rounded-md border border-input bg-card px-3 py-1.5 text-sm text-foreground shadow-xs transition-[border-color,box-shadow] duration-150 placeholder:text-muted-foreground/80 focus-visible:border-primary focus-visible:ring-2 focus-visible:ring-primary/25 focus-visible:outline-none"
            />
            @error('password_confirmation')
                <p class="text-[13px] text-destructive">{{ $message }}</p>
            @enderror
        </div>

        <button
            type="submit"
            class="mt-2 inline-flex h-9 w-full cursor-pointer items-center justify-center rounded-md bg-primary px-4 text-sm font-medium text-primary-foreground shadow-[0_1px_2px_rgba(15,45,74,0.12)] transition-[color,background-color] duration-150 hover:bg-[#18426B] focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none dark:hover:bg-primary/90"
        >
            Create account
        </button>

        <div class="mt-2 border-t border-border pt-4 text-center text-[13px] text-muted-foreground">
            Already have an account?
            <a
                href="{{ route('login') }}"
                class="ml-1 font-semibold text-primary underline-offset-4 hover:underline"
            >
                Sign in
            </a>
        </div>
    </form>
</x-layouts.auth>
