@props([
    'title' => null,
    'heading' => null,
    'description' => null,
])

<x-layouts.base :title="$title ?? $heading">
    <div class="flex min-h-svh flex-col bg-background text-foreground">
        {{-- Official Republic Masthead Ribbon --}}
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
                <span class="text-xs font-medium text-slate-300">loon.gov.ph</span>
            </div>
        </div>

        <div class="flex flex-1 flex-col items-center justify-center p-4 sm:p-6 md:p-10">
            <div class="w-full max-w-md rounded-lg border border-border bg-card p-6 shadow-[0_1px_3px_rgba(15,45,74,0.06)] sm:p-8">
                <div class="flex flex-col gap-6">
                    <div class="flex flex-col items-center gap-3 text-center">
                        <a
                            href="{{ route('home') }}"
                            class="flex flex-col items-center gap-2 rounded-md focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none"
                        >
                            <x-geo.civic-seal size="lg" />
                            <div class="text-center">
                                <span class="font-display block text-sm font-semibold text-foreground">
                                    GeoReport Loon
                                </span>
                                <span class="block text-[13px] text-muted-foreground">
                                    Municipality of Loon, Bohol
                                </span>
                            </div>
                        </a>
                        @if ($heading)
                            <div class="mt-1 space-y-1 text-center">
                                <h1 class="font-display text-2xl font-bold tracking-[-0.025em] text-foreground">
                                    {{ $heading }}
                                </h1>
                                @if ($description)
                                    <p class="text-sm text-muted-foreground">
                                        {{ $description }}
                                    </p>
                                @endif
                            </div>
                        @endif
                    </div>

                    {{ $slot }}
                </div>
            </div>
        </div>
    </div>
</x-layouts.base>
