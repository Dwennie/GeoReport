@php
    $breadcrumbs = [
        ['title' => 'Dashboard', 'href' => route('admin.dashboard')],
        ['title' => 'Analytics', 'href' => route('admin.analytics')],
    ];

    $monthlyTrend = $analyticsData['monthlyTrend'] ?? [];
    $byCategory = $analyticsData['byCategory'] ?? [];
    $byBarangay = $analyticsData['byBarangay'] ?? [];
    $byPriority = $analyticsData['byPriority'] ?? [];

    $peakTrend = max(collect($monthlyTrend)->map(fn ($p) => max($p['submitted'], $p['resolved']))->max() ?? 1, 1);
    $peakCategory = max(collect($byCategory)->pluck('value')->max() ?? 1, 1);
    $peakBarangay = max(collect($byBarangay)->pluck('value')->max() ?? 1, 1);
    $peakPriority = max(collect($byPriority)->pluck('value')->max() ?? 1, 1);

    $noCategoryData = collect($byCategory)->every(fn ($e) => ($e['value'] ?? 0) === 0);
    $noPriorityData = collect($byPriority)->every(fn ($e) => ($e['value'] ?? 0) === 0);
@endphp

<x-layouts.app title="Analytics" :breadcrumbs="$breadcrumbs">
    <div class="space-y-6">
        <x-geo.page-header
            title="Analytics"
            description="Historical complaint metrics across the Municipality of Loon, Bohol, broken down by category, barangay, and priority."
        />

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <x-geo.stat-card
                label="Total reports"
                :value="number_format($totals['total'] ?? 0)"
                hint="All time recorded"
                icon="file-text"
            />
            <x-geo.stat-card
                label="Awaiting review"
                :value="number_format($totals['pending'] ?? 0)"
                hint="Pending triage"
                icon="alert-circle"
                :accent="($totals['pending'] ?? 0) > 0 ? 'text-amber-700 dark:text-amber-300' : null"
            />
            <x-geo.stat-card
                label="Resolution rate"
                :value="($totals['resolutionRate'] ?? 0) . '%'"
                :hint="number_format($totals['resolved'] ?? 0) . ' reports resolved'"
                icon="shield-check"
            />
            <x-geo.stat-card
                label="Avg. resolution time"
                :value="($totals['avgResolutionDays'] ?? 0) . ' days'"
                hint="Submission to closure"
                icon="trending-up"
            />
        </div>

        <section class="rounded-lg border border-border bg-card text-card-foreground shadow-[0_1px_2px_rgba(15,45,74,0.04)]">
            <div class="px-5 py-4">
                <h2 class="font-display text-base font-semibold tracking-[-0.015em] text-foreground">Monthly volume</h2>
                <p class="mt-1 text-[13px] text-muted-foreground">Submissions against resolutions over the past 12 months.</p>
            </div>
            <div class="px-5 pb-5">
                @if (($totals['total'] ?? 0) === 0)
                    <div class="flex flex-col items-center justify-center rounded-lg border border-dashed border-border bg-muted/30 py-12 text-center text-sm text-muted-foreground">
                        <x-geo.icon name="bar-chart-3" class="mb-2 size-7 text-muted-foreground/50" />
                        <p class="font-medium text-foreground">No monthly volume data recorded yet</p>
                        <p class="mt-0.5 text-[13px]">Metrics populate automatically as complaints are submitted.</p>
                    </div>
                @else
                    <div>
                        <div class="relative h-52 pt-2">
                            <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 top-2 bottom-6 flex flex-col justify-between">
                                <div class="border-t border-dashed border-border/80"></div>
                                <div class="border-t border-dashed border-border/80"></div>
                                <div class="border-t border-border"></div>
                            </div>
                            <div class="relative flex h-full items-end gap-2">
                                @foreach ($monthlyTrend as $point)
                                    <div class="flex flex-1 flex-col items-center gap-1.5">
                                        <div class="flex h-40 w-full items-end justify-center gap-1">
                                            <div
                                                class="w-1/2 max-w-5 rounded-t-xs bg-primary"
                                                style="height: {{ round(($point['submitted'] / $peakTrend) * 100) }}%;"
                                                title="{{ $point['label'] }}: {{ $point['submitted'] }} submitted"
                                            ></div>
                                            <div
                                                class="w-1/2 max-w-5 rounded-t-xs bg-civic-teal"
                                                style="height: {{ round(($point['resolved'] / $peakTrend) * 100) }}%;"
                                                title="{{ $point['label'] }}: {{ $point['resolved'] }} resolved"
                                            ></div>
                                        </div>
                                        <span class="text-xs font-medium text-muted-foreground tabular-nums">{{ $point['label'] }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="mt-4 flex items-center gap-5 border-t border-border pt-3 text-[13px] text-muted-foreground">
                            <span class="flex items-center gap-2">
                                <span class="size-2.5 rounded-xs bg-primary"></span>
                                Submitted
                            </span>
                            <span class="flex items-center gap-2">
                                <span class="size-2.5 rounded-xs bg-civic-teal"></span>
                                Resolved
                            </span>
                        </div>
                    </div>
                @endif
            </div>
        </section>

        <div class="grid gap-6 lg:grid-cols-3">
            <section class="rounded-lg border border-border bg-card text-card-foreground shadow-[0_1px_2px_rgba(15,45,74,0.04)]">
                <div class="px-5 py-4">
                    <h2 class="font-display text-base font-semibold tracking-[-0.015em] text-foreground">By category</h2>
                </div>
                <div class="space-y-3.5 px-5 pb-5">
                    @if ($noCategoryData)
                        <p class="py-6 text-center text-sm text-muted-foreground">No categorized reports yet.</p>
                    @else
                        @foreach ($byCategory as $entry)
                            <div class="space-y-1.5">
                                <div class="flex items-center justify-between text-sm">
                                    <span class="font-medium text-foreground">{{ $entry['label'] }}</span>
                                    <span class="font-semibold text-muted-foreground tabular-nums">{{ number_format($entry['value']) }}</span>
                                </div>
                                <div class="h-2 overflow-hidden rounded-full bg-muted">
                                    <div class="h-full rounded-full bg-primary" style="width: {{ round(($entry['value'] / $peakCategory) * 100) }}%;"></div>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
            </section>

            <section class="rounded-lg border border-border bg-card text-card-foreground shadow-[0_1px_2px_rgba(15,45,74,0.04)]">
                <div class="px-5 py-4">
                    <h2 class="font-display text-base font-semibold tracking-[-0.015em] text-foreground">Top barangays</h2>
                </div>
                <div class="space-y-3.5 px-5 pb-5">
                    @if (count($byBarangay) === 0)
                        <p class="py-6 text-center text-sm text-muted-foreground">No barangay report data yet.</p>
                    @else
                        @foreach (array_slice($byBarangay, 0, 7) as $entry)
                            <div class="space-y-1.5">
                                <div class="flex items-center justify-between text-sm">
                                    <span class="font-medium text-foreground">{{ $entry['label'] }}</span>
                                    <span class="font-semibold text-muted-foreground tabular-nums">{{ number_format($entry['value']) }}</span>
                                </div>
                                <div class="h-2 overflow-hidden rounded-full bg-muted">
                                    <div class="h-full rounded-full bg-civic-teal" style="width: {{ round(($entry['value'] / $peakBarangay) * 100) }}%;"></div>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
            </section>

            <section class="rounded-lg border border-border bg-card text-card-foreground shadow-[0_1px_2px_rgba(15,45,74,0.04)]">
                <div class="px-5 py-4">
                    <h2 class="font-display text-base font-semibold tracking-[-0.015em] text-foreground">By priority</h2>
                </div>
                <div class="space-y-3.5 px-5 pb-5">
                    @if ($noPriorityData)
                        <p class="py-6 text-center text-sm text-muted-foreground">No priority distribution data yet.</p>
                    @else
                        @foreach ($byPriority as $entry)
                            <div class="space-y-1.5">
                                <div class="flex items-center justify-between text-sm">
                                    <span class="font-medium capitalize text-foreground">{{ $entry['label'] }}</span>
                                    <span class="font-semibold text-muted-foreground tabular-nums">{{ number_format($entry['value']) }}</span>
                                </div>
                                <div class="h-2 overflow-hidden rounded-full bg-muted">
                                    <div class="h-full rounded-full bg-amber-600 dark:bg-amber-400" style="width: {{ round(($entry['value'] / $peakPriority) * 100) }}%;"></div>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
            </section>
        </div>
    </div>
</x-layouts.app>
