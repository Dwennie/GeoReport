@php
    $user = auth()->user();
@endphp

<x-layouts.settings title="Profile settings">
    <div class="space-y-8">
        <div class="space-y-4">
            <div class="space-y-1">
                <h2 class="font-display text-base font-semibold tracking-[-0.015em] text-foreground">
                    Profile
                </h2>
                <p class="text-sm text-muted-foreground">
                    Update your name and email address.
                </p>
            </div>

            <form method="POST" action="{{ route('profile.update') }}" class="space-y-5">
                @csrf
                @method('PATCH')

                <div class="grid gap-1.5">
                    <label for="name" class="text-sm font-medium leading-none text-foreground">Name</label>
                    <input
                        id="name"
                        name="name"
                        type="text"
                        value="{{ old('name', $user?->name) }}"
                        required
                        autocomplete="name"
                        placeholder="Full name"
                        class="flex h-9 w-full rounded-md border border-input bg-card px-3 py-1.5 text-sm text-foreground shadow-xs transition-[border-color,box-shadow] duration-150 focus-visible:border-primary focus-visible:ring-2 focus-visible:ring-primary/25 focus-visible:outline-none"
                    />
                    @error('name')
                        <p class="text-[13px] text-destructive">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid gap-1.5">
                    <label for="email" class="text-sm font-medium leading-none text-foreground">Email address</label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        value="{{ old('email', $user?->email) }}"
                        required
                        autocomplete="username"
                        placeholder="Email address"
                        class="flex h-9 w-full rounded-md border border-input bg-card px-3 py-1.5 text-sm text-foreground shadow-xs transition-[border-color,box-shadow] duration-150 focus-visible:border-primary focus-visible:ring-2 focus-visible:ring-primary/25 focus-visible:outline-none"
                    />
                    @error('email')
                        <p class="text-[13px] text-destructive">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center gap-4">
                    <button
                        type="submit"
                        data-test="update-profile-button"
                        class="inline-flex h-9 cursor-pointer items-center justify-center rounded-md bg-primary px-4 text-sm font-medium text-primary-foreground shadow-[0_1px_2px_rgba(15,45,74,0.12)] transition-[color,background-color] duration-150 hover:bg-[#18426B] dark:hover:bg-primary/90"
                    >
                        Save
                    </button>
                    @if (($status ?? session('status')) === 'profile-updated')
                        <p class="text-sm text-muted-foreground">Saved.</p>
                    @endif
                </div>
            </form>
        </div>

        <div class="space-y-4 border-t border-border pt-6">
            <div class="space-y-1">
                <h2 class="font-display text-base font-semibold tracking-[-0.015em] text-foreground">
                    Delete account
                </h2>
                <p class="text-sm text-muted-foreground">
                    Delete your account and all of its resources.
                </p>
            </div>

            <div class="space-y-4 rounded-lg border border-rose-200 bg-rose-50/70 p-4 dark:border-rose-500/30 dark:bg-rose-500/10">
                <div class="space-y-0.5 text-rose-800 dark:text-rose-200">
                    <p class="text-sm font-semibold">Warning</p>
                    <p class="text-sm">Please proceed with caution, this cannot be undone.</p>
                </div>

                <button
                    type="button"
                    data-modal-open="delete-account-modal"
                    data-test="delete-user-button"
                    class="inline-flex h-9 cursor-pointer items-center justify-center rounded-md bg-destructive px-4 text-sm font-medium text-white shadow-xs transition-[color,background-color] duration-150 hover:bg-destructive/90"
                >
                    Delete account
                </button>
            </div>
        </div>
    </div>

    <dialog id="delete-account-modal" class="m-auto w-full max-w-md rounded-lg border border-border bg-card p-6 text-card-foreground shadow-lg backdrop:bg-slate-950/70">
        <form method="POST" action="{{ route('profile.destroy') }}" class="space-y-5">
            @csrf
            @method('DELETE')

            <div class="space-y-2">
                <h3 class="font-display text-lg font-semibold leading-none tracking-tight text-foreground">
                    Are you sure you want to delete your account?
                </h3>
                <p class="text-sm text-muted-foreground">
                    Once your account is deleted, all of its resources and data will be permanently deleted. Enter your password to confirm.
                </p>
            </div>

            <div class="grid gap-1.5">
                <label for="delete-password" class="sr-only">Password</label>
                <input
                    id="delete-password"
                    name="password"
                    type="password"
                    required
                    placeholder="Password"
                    class="flex h-9 w-full rounded-md border border-input bg-card px-3 py-1.5 text-sm text-foreground shadow-xs focus-visible:border-primary focus-visible:ring-2 focus-visible:ring-primary/25 focus-visible:outline-none"
                />
                @error('password')
                    <p class="text-[13px] text-destructive">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                <button
                    type="button"
                    data-modal-close
                    class="inline-flex h-9 cursor-pointer items-center justify-center rounded-md border border-input bg-card px-4 text-sm font-medium text-foreground shadow-xs hover:bg-muted"
                >
                    Cancel
                </button>
                <button
                    type="submit"
                    class="inline-flex h-9 cursor-pointer items-center justify-center rounded-md bg-destructive px-4 text-sm font-medium text-white shadow-xs hover:bg-destructive/90"
                >
                    Delete account
                </button>
            </div>
        </form>
    </dialog>
</x-layouts.settings>
