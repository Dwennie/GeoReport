<x-layouts.settings title="Security settings">
    <div class="space-y-8">
        <div class="space-y-4">
            <div class="space-y-1">
                <h2 class="font-display text-base font-semibold tracking-[-0.015em] text-foreground">
                    Update password
                </h2>
                <p class="text-sm text-muted-foreground">
                    Ensure your account is using a long, random password to stay secure.
                </p>
            </div>

            <form method="POST" action="{{ route('user-password.update') }}" class="space-y-5">
                @csrf
                @method('PUT')

                <div class="grid gap-1.5">
                    <label for="current_password" class="text-sm font-medium leading-none text-foreground">Current password</label>
                    <input
                        id="current_password"
                        name="current_password"
                        type="password"
                        autocomplete="current-password"
                        placeholder="Current password"
                        class="flex h-9 w-full rounded-md border border-input bg-card px-3 py-1.5 text-sm text-foreground shadow-xs transition-[border-color,box-shadow] duration-150 focus-visible:border-primary focus-visible:ring-2 focus-visible:ring-primary/25 focus-visible:outline-none"
                    />
                    @error('current_password')
                        <p class="text-[13px] text-destructive">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid gap-1.5">
                    <label for="password" class="text-sm font-medium leading-none text-foreground">New password</label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        autocomplete="new-password"
                        placeholder="New password"
                        class="flex h-9 w-full rounded-md border border-input bg-card px-3 py-1.5 text-sm text-foreground shadow-xs transition-[border-color,box-shadow] duration-150 focus-visible:border-primary focus-visible:ring-2 focus-visible:ring-primary/25 focus-visible:outline-none"
                    />
                    @error('password')
                        <p class="text-[13px] text-destructive">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid gap-1.5">
                    <label for="password_confirmation" class="text-sm font-medium leading-none text-foreground">Confirm password</label>
                    <input
                        id="password_confirmation"
                        name="password_confirmation"
                        type="password"
                        autocomplete="new-password"
                        placeholder="Confirm password"
                        class="flex h-9 w-full rounded-md border border-input bg-card px-3 py-1.5 text-sm text-foreground shadow-xs transition-[border-color,box-shadow] duration-150 focus-visible:border-primary focus-visible:ring-2 focus-visible:ring-primary/25 focus-visible:outline-none"
                    />
                    @error('password_confirmation')
                        <p class="text-[13px] text-destructive">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center gap-4">
                    <button
                        type="submit"
                        data-test="update-password-button"
                        class="inline-flex h-9 cursor-pointer items-center justify-center rounded-md bg-primary px-4 text-sm font-medium text-primary-foreground shadow-[0_1px_2px_rgba(15,45,74,0.12)] transition-[color,background-color] duration-150 hover:bg-[#18426B] dark:hover:bg-primary/90"
                    >
                        Save
                    </button>
                    @if (session('status') === 'password-updated')
                        <p class="text-sm text-muted-foreground">Saved.</p>
                    @endif
                </div>
            </form>
        </div>

        @if ($canManageTwoFactor ?? false)
            <div class="space-y-3 border-t border-border pt-6">
                <div class="space-y-1">
                    <h2 class="font-display text-base font-semibold tracking-[-0.015em] text-foreground">
                        Two-factor authentication
                    </h2>
                    <p class="text-sm text-muted-foreground">
                        Add additional security to your account using two-factor authentication.
                    </p>
                </div>
                <p class="text-sm text-muted-foreground">
                    Two-factor authentication is currently
                    <span class="font-semibold text-foreground">
                        {{ ($twoFactorEnabled ?? false) ? 'enabled' : 'disabled' }}
                    </span>.
                </p>
            </div>
        @endif
    </div>
</x-layouts.settings>
