@php
    $statutoryPillars = [
        [
            'title' => 'Republic Act No. 11032 service standard',
            'detail' => 'Tracked under the 3-7-20 working-day turnaround for citizen requests and municipal dispatch.',
        ],
        [
            'title' => '67-barangay OpenStreetMap routing',
            'detail' => 'Automated coordinate capture routed to the Municipal Engineering Office, MDRRMO, and Barangay Councils.',
        ],
        [
            'title' => 'Data Privacy Act of 2012 (RA 10173)',
            'detail' => 'Reporter identity and internal investigation notes are protected under municipal access controls.',
        ],
    ];
@endphp

<x-layouts.base title="Sign in · Municipality of Loon GeoReport">
    <div class="flex min-h-screen w-full flex-col bg-background font-sans text-foreground">
        {{-- Official Republic Masthead Ribbon --}}
        <div class="border-b border-[#1C4266] bg-[#0F2D4A] text-[13px] text-slate-200">
            <div class="flex h-[3px] w-full">
                <div class="h-full w-1/3 bg-[#0038A8]"></div>
                <div class="h-full w-1/3 bg-[#FCD116]"></div>
                <div class="h-full w-1/3 bg-[#CE1126]"></div>
            </div>

            <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-2 px-4 py-2 sm:px-6">
                <div class="flex flex-wrap items-center gap-x-2 gap-y-0.5">
                    <span class="font-semibold text-white">Republic of the Philippines</span>
                    <span class="hidden text-slate-400 sm:inline">·</span>
                    <span class="text-slate-300">Municipal Government of Loon, Province of Bohol</span>
                </div>

                <div class="flex flex-wrap items-center gap-x-3 gap-y-0.5 text-xs text-slate-300 tabular-nums">
                    <span class="flex items-center gap-1.5">
                        <x-geo.icon name="phone-call" class="size-3.5 text-[#FCD116]" />
                        <span>Loon Hotline: <strong class="text-white">(038) 505-8000 / 911</strong></span>
                    </span>
                    <span class="text-slate-500">|</span>
                    <span>loon.gov.ph</span>
                </div>
            </div>
        </div>

        <div class="w-full flex-1 lg:grid lg:grid-cols-12">
            {{-- Left Side: Institutional Mandate --}}
            <div class="hidden flex-col justify-between border-r border-[#1C4266] bg-[#0F2D4A] p-12 text-white lg:col-span-5 lg:flex xl:p-14">
                <a
                    href="{{ route('home') }}"
                    class="flex items-center gap-3.5 rounded-md focus-visible:ring-2 focus-visible:ring-white/60 focus-visible:outline-none"
                >
                    <x-geo.civic-seal size="lg" class="shrink-0" />
                    <div>
                        <h2 class="font-display text-lg font-bold tracking-[-0.015em] text-white">
                            Municipality of Loon
                        </h2>
                        <p class="text-[13px] text-slate-300">
                            Public Complaints, MDRRMO, and Engineering Office
                        </p>
                    </div>
                </a>

                <div class="my-auto max-w-lg space-y-6 py-8">
                    <div class="space-y-3">
                        <h1 class="font-display text-3xl font-bold leading-[1.12] tracking-[-0.025em] text-white xl:text-4xl">
                            Municipal service reporting and dispatch.
                        </h1>
                        <p class="text-sm leading-relaxed text-slate-300 xl:text-base">
                            Unified reporting portal for residents, field engineers, and municipal administrators across all 67 barangays of Loon, Bohol.
                        </p>
                    </div>

                    <div class="divide-y divide-white/15 border-t border-white/15 pt-2">
                        @foreach ($statutoryPillars as $pillar)
                            <div class="py-4">
                                <h3 class="font-display text-sm font-semibold text-white">
                                    {{ $pillar['title'] }}
                                </h3>
                                <p class="mt-1 text-[13px] leading-relaxed text-slate-300">
                                    {{ $pillar['detail'] }}
                                </p>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="flex items-center justify-between border-t border-white/15 pt-5 text-[13px] text-slate-300">
                    <span>Committed to Progress and Peace in Loon</span>
                    <span class="tabular-nums text-slate-400">LBN-LGU-GIS</span>
                </div>
            </div>

            {{-- Right Side: Elevated Sign-In Sheet --}}
            <div class="flex flex-col justify-center bg-background px-4 py-10 sm:px-8 lg:col-span-7 lg:px-14">
                <div class="mx-auto w-full max-w-md rounded-lg border border-border bg-card p-6 shadow-[0_1px_3px_rgba(15,45,74,0.06)] sm:p-8">
                    {{-- Mobile Identity Header --}}
                    <div class="mb-6 flex items-center gap-3 border-b border-border pb-4 lg:hidden">
                        <x-geo.civic-seal size="md" />
                        <div>
                            <span class="font-display block text-sm font-bold text-foreground">
                                Municipality of Loon
                            </span>
                            <span class="text-xs text-muted-foreground">GeoReport · loon.gov.ph</span>
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <h2 class="font-display text-2xl font-bold tracking-[-0.02em] text-foreground">
                            Sign in to portal
                        </h2>
                        <p class="text-sm text-muted-foreground">
                            Enter your registered email and password to access your workspace.
                        </p>
                    </div>

                    @if ($status ?? session('status'))
                        <div class="mt-5 rounded-md border border-teal-300 bg-teal-50 p-3 text-center text-[13px] font-medium text-teal-900 dark:border-teal-500/40 dark:bg-teal-500/15 dark:text-teal-200">
                            {{ $status ?? session('status') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login.store') }}" class="mt-6 space-y-4">
                        @csrf

                        <div class="space-y-1.5">
                            <label for="email" class="text-sm font-medium leading-none text-foreground">
                                Email address
                            </label>
                            <input
                                id="email"
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                autofocus
                                autocomplete="email"
                                placeholder="name@example.com"
                                class="flex h-10 w-full rounded-md border border-input bg-card px-3 py-1.5 text-sm text-foreground shadow-xs transition-[border-color,box-shadow] duration-150 placeholder:text-muted-foreground/80 focus-visible:border-primary focus-visible:ring-2 focus-visible:ring-primary/25 focus-visible:outline-none"
                            />
                            @error('email')
                                <p class="text-[13px] font-medium text-destructive">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="space-y-1.5">
                            <div class="flex items-center justify-between">
                                <label for="password" class="text-sm font-medium leading-none text-foreground">
                                    Password
                                </label>
                                @if ($canResetPassword ?? true)
                                    <a
                                        href="{{ route('password.request') }}"
                                        class="text-[13px] font-medium text-primary underline-offset-4 hover:underline"
                                    >
                                        Forgot password?
                                    </a>
                                @endif
                            </div>
                            <div class="relative">
                                <input
                                    id="password"
                                    type="password"
                                    name="password"
                                    required
                                    autocomplete="current-password"
                                    placeholder="••••••••"
                                    class="flex h-10 w-full rounded-md border border-input bg-card py-1.5 pr-10 pl-3 text-sm text-foreground shadow-xs transition-[border-color,box-shadow] duration-150 placeholder:text-muted-foreground/80 focus-visible:border-primary focus-visible:ring-2 focus-visible:ring-primary/25 focus-visible:outline-none"
                                />
                                <button
                                    type="button"
                                    data-toggle-password="password"
                                    aria-label="Show password"
                                    class="absolute top-1/2 right-3 -translate-y-1/2 cursor-pointer text-muted-foreground transition-colors hover:text-foreground"
                                >
                                    <x-geo.icon name="eye" data-eye-show class="size-4" />
                                    <x-geo.icon name="eye-off" data-eye-hide class="hidden size-4" />
                                </button>
                            </div>
                            @error('password')
                                <p class="text-[13px] font-medium text-destructive">{{ $message }}</p>
                            @enderror
                            @error('throttle')
                                <p class="text-[13px] font-medium text-destructive">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="pt-0.5">
                            <label for="remember" class="flex cursor-pointer items-center gap-2 text-[13px] text-muted-foreground">
                                <input
                                    id="remember"
                                    type="checkbox"
                                    name="remember"
                                    value="1"
                                    @checked(old('remember'))
                                    class="size-4 rounded border-input text-primary focus:ring-primary"
                                />
                                <span>Keep me signed in on this device</span>
                            </label>
                        </div>

                        <button
                            type="submit"
                            class="inline-flex h-10 w-full cursor-pointer items-center justify-center gap-2 rounded-md bg-primary px-4 text-sm font-medium text-primary-foreground shadow-[0_1px_2px_rgba(15,45,74,0.12)] transition-[color,background-color,box-shadow] duration-150 hover:bg-[#18426B] focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none dark:hover:bg-primary/90"
                        >
                            <span>Sign in to portal</span>
                            <x-geo.icon name="arrow-right" class="size-4" />
                        </button>
                    </form>

                    <div class="mt-6 rounded-md border border-border border-l-3 border-l-amber-600 bg-muted/40 p-3.5 text-xs leading-relaxed text-muted-foreground dark:border-l-amber-400">
                        <div class="mb-1 flex items-center gap-1.5 font-semibold text-foreground">
                            <x-geo.icon name="alert-triangle" class="size-3.5 shrink-0 text-amber-600 dark:text-amber-400" />
                            <span>Official government system notice</span>
                        </div>
                        <p>
                            Authorized use only. Unauthorized access, tampering, or fraudulent submissions are prohibited under R.A. 10175 (Cybercrime Prevention Act of 2012).
                        </p>
                    </div>

                    <div class="mt-5 border-t border-border pt-4 text-center text-[13px] text-muted-foreground">
                        Don't have an account yet?
                        <a
                            href="{{ route('register') }}"
                            class="ml-1 font-semibold text-primary underline-offset-4 hover:underline"
                        >
                            Register as a citizen
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.base>
