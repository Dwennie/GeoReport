@php
    $resolutionSteps = [
        [
            'step' => '1. Submit and pin location',
            'detail' => 'Pin the exact street, purok, or barangay location on OpenStreetMap and attach photos of the issue.',
        ],
        [
            'step' => '2. Triage and field dispatch',
            'detail' => 'Municipal administrators verify each report and assign it directly to the responsible field engineering team.',
        ],
        [
            'step' => '3. On-site repair and closure',
            'detail' => 'Field officers post inspection notes and completion photos so you can track verified closure.',
        ],
    ];

    $geographicSectors = [
        'Poblacion',
        'North Coastal',
        'South Coastal',
        'Cabilao Island',
        'Sandingan Island',
        'North Uplands',
        'South Uplands',
    ];

    $serviceCategories = [
        'Roads, bridges, and drainage',
        'Street lighting and electrical',
        'Solid waste and sanitation',
        'Water supply and public utilities',
        'Public safety and disaster response',
    ];
@endphp

<x-layouts.base title="GeoReport · Municipality of Loon, Province of Bohol">
    <div class="flex min-h-screen flex-col bg-background text-foreground">
        {{-- Official Republic Masthead --}}
        <div class="border-b border-[#1C4266] bg-[#0F2D4A] text-[13px] text-slate-200">
            <div class="flex h-[3px] w-full">
                <div class="h-full w-1/3 bg-[#0038A8]"></div>
                <div class="h-full w-1/3 bg-[#FCD116]"></div>
                <div class="h-full w-1/3 bg-[#CE1126]"></div>
            </div>
            <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-2 px-4 py-2 sm:px-6">
                <div class="flex flex-wrap items-center gap-x-2 gap-y-0.5">
                    <span class="font-semibold text-white">Republic of the Philippines</span>
                    <span class="hidden text-slate-400 sm:inline">·</span>
                    <span class="text-slate-300">Municipality of Loon, Province of Bohol</span>
                </div>
                <span class="text-xs font-medium text-slate-200 tabular-nums">
                    Hotline: (038) 505-8000 · loon.gov.ph
                </span>
            </div>
        </div>

        {{-- Single-Line Civic Navigation --}}
        <header class="sticky top-0 z-30 border-b border-border bg-card/95 backdrop-blur-xs">
            <div class="mx-auto flex max-w-6xl items-center justify-between gap-3 px-4 py-3.5 sm:px-6">
                <a
                    href="{{ route('home') }}"
                    class="flex min-w-0 flex-1 items-center gap-2.5 rounded-md focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none sm:gap-3"
                >
                    <x-geo.civic-seal size="sm" class="shrink-0 sm:size-10" />
                    <div class="min-w-0">
                        <span class="font-display block truncate text-[15px] font-bold tracking-[-0.02em] text-foreground sm:text-base">
                            GeoReport Loon
                        </span>
                        <span class="hidden truncate text-[13px] text-muted-foreground sm:block">
                            Public Service and Community Concern Registry
                        </span>
                    </div>
                </a>

                <nav class="flex shrink-0 items-center gap-1.5 sm:gap-2" aria-label="Portal access">
                    @auth
                        <a
                            href="{{ route('dashboard') }}"
                            class="inline-flex h-8 items-center gap-1.5 rounded-md bg-primary px-3 text-sm font-medium text-primary-foreground shadow-[0_1px_2px_rgba(15,45,74,0.12)] transition-[color,background-color] duration-150 hover:bg-[#18426B] dark:hover:bg-primary/90"
                        >
                            <span>Open workspace</span>
                            <x-geo.icon name="arrow-right" class="size-4" />
                        </a>
                    @else
                        <a
                            href="{{ route('login') }}"
                            class="inline-flex h-8 items-center rounded-md px-2.5 text-sm font-medium text-foreground transition-colors hover:bg-muted sm:px-3"
                        >
                            Sign in
                        </a>
                        <a
                            href="{{ route('register') }}"
                            class="inline-flex h-8 items-center rounded-md bg-primary px-3 text-sm font-medium text-primary-foreground shadow-[0_1px_2px_rgba(15,45,74,0.12)] transition-[color,background-color] duration-150 hover:bg-[#18426B] dark:hover:bg-primary/90"
                        >
                            <span class="sm:hidden">Report</span>
                            <span class="hidden sm:inline">Report a concern</span>
                        </a>
                    @endauth
                </nav>
            </div>
        </header>

        <main class="flex-1">
            {{-- Full-Width Architectural Opening Stage --}}
            <section class="civic-grid-surface border-b border-border bg-card">
                <div class="mx-auto max-w-6xl px-4 py-14 sm:px-6 sm:py-20 lg:py-24">
                    <div class="max-w-3xl space-y-6">
                        <h1 class="font-display text-3xl font-bold leading-[1.08] tracking-[-0.03em] text-foreground sm:text-5xl">
                            Report local concerns across all 67 barangays of Loon.
                        </h1>
                        <p class="max-w-2xl text-base leading-relaxed text-muted-foreground sm:text-lg">
                            Submit infrastructure, drainage, streetlight, and sanitation issues with exact map coordinates so municipal engineers can inspect and resolve them.
                        </p>
                        <div class="flex flex-wrap items-center gap-5 pt-1">
                            @auth
                                <a
                                    href="{{ route('dashboard') }}"
                                    class="inline-flex h-10 items-center gap-2 rounded-md bg-primary px-6 text-sm font-medium text-primary-foreground shadow-[0_1px_2px_rgba(15,45,74,0.12)] transition-[color,background-color] duration-150 hover:bg-[#18426B] dark:hover:bg-primary/90"
                                >
                                    <span>Open my dashboard</span>
                                    <x-geo.icon name="arrow-right" class="size-4" />
                                </a>
                            @else
                                <a
                                    href="{{ route('register') }}"
                                    class="inline-flex h-10 items-center gap-2 rounded-md bg-primary px-6 text-sm font-medium text-primary-foreground shadow-[0_1px_2px_rgba(15,45,74,0.12)] transition-[color,background-color] duration-150 hover:bg-[#18426B] dark:hover:bg-primary/90"
                                >
                                    <span>Report a concern</span>
                                    <x-geo.icon name="arrow-right" class="size-4" />
                                </a>
                                <a
                                    href="{{ route('login') }}"
                                    class="text-sm font-semibold text-primary underline-offset-4 transition-colors hover:underline"
                                >
                                    Sign in to an existing account
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>
            </section>

            {{-- How Municipal Resolution Works --}}
            <section class="border-b border-border bg-background">
                <div class="mx-auto max-w-6xl px-4 py-14 sm:px-6">
                    <h2 class="font-display text-xl font-bold tracking-[-0.02em] text-foreground sm:text-2xl">
                        How municipal resolution works
                    </h2>
                    <div class="mt-8 grid gap-8 border-t border-border pt-8 md:grid-cols-3">
                        @foreach ($resolutionSteps as $item)
                            <div class="space-y-2">
                                <h3 class="font-display text-base font-semibold text-foreground">
                                    {{ $item['step'] }}
                                </h3>
                                <p class="text-sm leading-relaxed text-muted-foreground">
                                    {{ $item['detail'] }}
                                </p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            {{-- Service Coverage & Public Commitments --}}
            <section class="bg-card">
                <div class="mx-auto grid max-w-6xl gap-10 px-4 py-14 sm:px-6 lg:grid-cols-12">
                    <div class="space-y-6 lg:col-span-7">
                        <div class="space-y-2">
                            <h2 class="font-display text-xl font-bold tracking-[-0.02em] text-foreground sm:text-2xl">
                                Coverage across Loon, Bohol
                            </h2>
                            <p class="max-w-xl text-sm leading-relaxed text-muted-foreground">
                                Every submission is mapped against verified NAMRIA and PSA barangay boundaries across mainland, coastal, upland, and island communities.
                            </p>
                        </div>

                        <div class="grid gap-6 border-t border-border pt-6 sm:grid-cols-2">
                            <div class="space-y-2.5">
                                <h3 class="font-display text-sm font-semibold text-foreground">
                                    Seven geographic sectors
                                </h3>
                                <ul class="space-y-1.5 text-sm text-muted-foreground">
                                    @foreach ($geographicSectors as $sector)
                                        <li>{{ $sector }}</li>
                                    @endforeach
                                </ul>
                            </div>

                            <div class="space-y-2.5">
                                <h3 class="font-display text-sm font-semibold text-foreground">
                                    Reportable public services
                                </h3>
                                <ul class="space-y-1.5 text-sm text-muted-foreground">
                                    @foreach ($serviceCategories as $category)
                                        <li>{{ $category }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-6 rounded-lg border border-border bg-background p-6 lg:col-span-5">
                        <h2 class="font-display text-lg font-bold tracking-[-0.015em] text-foreground">
                            Service standards and privacy
                        </h2>
                        <div class="space-y-5 divide-y divide-border">
                            <div class="space-y-1">
                                <h3 class="font-display text-sm font-semibold text-foreground">
                                    Republic Act No. 11032 compliance
                                </h3>
                                <p class="text-sm leading-relaxed text-muted-foreground">
                                    Guided by the Ease of Doing Business and Efficient Government Service Delivery Act with 3-7-20 working-day review and dispatch timelines.
                                </p>
                            </div>
                            <div class="space-y-1 pt-5">
                                <h3 class="font-display text-sm font-semibold text-foreground">
                                    Data Privacy Act of 2012 (RA 10173)
                                </h3>
                                <p class="text-sm leading-relaxed text-muted-foreground">
                                    Reporter identities and internal case notes remain protected while approved public locations appear on the community map.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <footer class="border-t border-border bg-background py-6 text-[13px] text-muted-foreground">
            <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-3 px-4 sm:px-6">
                <div class="flex items-center gap-2.5">
                    <x-geo.civic-seal size="sm" />
                    <span>Municipal Government of Loon, Province of Bohol</span>
                </div>
                <span class="flex items-center gap-1.5 font-medium text-foreground">
                    <x-geo.icon name="shield-check" class="size-4 text-civic-teal" />
                    Official GeoReport Portal
                </span>
            </div>
        </footer>
    </div>
</x-layouts.base>
