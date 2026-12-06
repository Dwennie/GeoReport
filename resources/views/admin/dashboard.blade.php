@php
    use App\Support\GeoUi;

    $breadcrumbs = [
        ['title' => 'Dashboard', 'href' => route('admin.dashboard')],
    ];

    $reviewQueue = array_slice($reviewQueueList ?? [], 0, 4);
    $recentActivity = array_slice($allComplaintsList ?? [], 0, 5);

    $liveMarkers = collect($allComplaintsList ?? [])
        ->filter(fn ($c) => ! empty($c['latitude']) && ! empty($c['longitude']))
        ->map(fn ($c) => [
            'id' => $c['id'],
            'latitude' => $c['latitude'],
            'longitude' => $c['longitude'],
            'title' => "{$c['reference']} — {$c['title']}",
            'description' => "{$c['barangay']} · " . (GeoUi::statusMeta($c['status'])['label'] ?? $c['status']),
            'color' => $c['category']['color'] ?? '#0F2D4A',
        ])
        ->values()
        ->all();

    $peakTrend = max(
        collect($monthlyTrend ?? [])->map(fn ($p) => max($p['submitted'], $p['resolved']))->max() ?? 1,
        1
    );

    $topCategories = array_slice($categoriesBreakdown ?? [], 0, 5);
    $peakCategory = max(collect($categoriesBreakdown ?? [])->pluck('value')->max() ?? 1, 1);
@endphp

<x-layouts.app title="Admin Dashboard" :breadcrumbs="$breadcrumbs">
    <div class="space-y-6">
        <x-geo.page-header
            title="Municipality overview"
            description="Complaint volume and service resolution across all 67 barangays of Loon, Bohol."
        >
            <x-slot:actions>
                <a
                    href="{{ route('admin.complaints.index') }}"
                    class="inline-flex h-9 items-center gap-2 rounded-md border border-input bg-card px-4 text-sm font-medium text-foreground shadow-xs transition-colors hover:bg-muted"
                >
                    <x-geo.icon name="file-text" class="size-4" />
                    <span>All reports</span>
                </a>
            </x-slot:actions>
        </x-geo.page-header>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <x-geo.stat-card
                label="Total reports"
                :value="number_format($totals['total'] ?? 0)"
                hint="All time, all barangays"
                icon="file-text"
            />
            <x-geo.stat-card
                label="Awaiting review"
                :value="number_format($totals['pending'] ?? 0)"
                hint="Needs triage decision"
                icon="alert-circle"
                :accent="($totals['pending'] ?? 0) > 0 ? 'text-amber-700 dark:text-amber-300' : null"
            />
            <x-geo.stat-card
                label="In the field"
                :value="number_format(($totals['assigned'] ?? 0) + ($totals['inProgress'] ?? 0))"
                hint="Assigned or under investigation"
                icon="wrench"
            />
            <x-geo.stat-card
                label="Resolution rate"
                :value="($totals['resolutionRate'] ?? 0) . '%'"
                :hint="($totals['total'] ?? 0) > 0 ? number_format($totals['resolved'] ?? 0) . ' resolved cases' : 'No cases closed yet'"
                icon="shield-check"
            />
        </div>

        <div class="grid gap-6 lg:grid-cols-[1.6fr_1fr]">
            <div class="min-w-0 space-y-6">
                <section class="rounded-lg border border-border bg-card text-card-foreground shadow-[0_1px_2px_rgba(15,45,74,0.04)]">
                    <div class="px-5 py-4">
                        <h2 class="font-display text-base font-semibold tracking-[-0.015em] text-foreground">Review queue</h2>
                        <p class="mt-1 text-[13px] text-muted-foreground">New reports waiting for an approve or reject decision.</p>
                    </div>
                    <div class="px-5 pb-5">
                        <x-geo.complaint-table
                            :complaints="$reviewQueue"
                            linkPrefix="/admin/complaints"
                            emptyTitle="Review queue is clear"
                            emptyDescription="New citizen reports land here for triage and assignment."
                        />
                        @if (count($reviewQueue) > 0)
                            <div class="mt-4">
                                <a
                                    href="{{ route('admin.complaints.index', ['status' => 'pending']) }}"
                                    class="inline-flex h-8 w-full items-center justify-center rounded-md border border-input bg-card px-3 text-sm font-medium text-foreground shadow-xs transition-colors hover:bg-muted sm:w-auto"
                                >
                                    Open the full queue
                                </a>
                            </div>
                        @endif
                    </div>
                </section>

                <section class="rounded-lg border border-border bg-card text-card-foreground shadow-[0_1px_2px_rgba(15,45,74,0.04)]">
                    <div class="px-5 py-4">
                        <h2 class="font-display text-base font-semibold tracking-[-0.015em] text-foreground">Reports per month</h2>
                        <p class="mt-1 text-[13px] text-muted-foreground">Submissions against resolutions.</p>
                    </div>
                    <div class="px-5 pb-5">
                        @if (($totals['total'] ?? 0) === 0)
                            <div class="flex flex-col items-center justify-center rounded-lg border border-dashed border-border bg-muted/30 py-12 text-center text-sm text-muted-foreground">
                                <x-geo.icon name="bar-chart-3" class="mb-2 size-7 text-muted-foreground/50" />
                                <p class="font-medium text-foreground">No monthly report data yet</p>
                                <p class="mt-0.5 text-[13px]">Trends will display here as complaints are received and resolved.</p>
                            </div>
                        @else
                            <div>
                                <div class="relative h-44 pt-2">
                                    <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 top-2 bottom-6 flex flex-col justify-between">
                                        <div class="border-t border-dashed border-border/80"></div>
                                        <div class="border-t border-dashed border-border/80"></div>
                                        <div class="border-t border-border"></div>
                                    </div>
                                    <div class="relative flex h-full items-end gap-2">
                                        @foreach ($monthlyTrend as $point)
                                            <div class="flex flex-1 flex-col items-center gap-1.5">
                                                <div class="flex h-34 w-full items-end justify-center gap-1">
                                                    <div
                                                        class="w-1/2 max-w-4 rounded-t-xs bg-primary"
                                                        style="height: {{ round(($point['submitted'] / $peakTrend) * 100) }}%;"
                                                        title="{{ $point['label'] }}: {{ $point['submitted'] }} submitted"
                                                    ></div>
                                                    <div
                                                        class="w-1/2 max-w-4 rounded-t-xs bg-civic-teal"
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
            </div>

            <div class="min-w-0 space-y-6">
                <section class="rounded-lg border border-border bg-card text-card-foreground shadow-[0_1px_2px_rgba(15,45,74,0.04)]">
                    <div class="px-5 py-4">
                        <h2 class="font-display text-base font-semibold tracking-[-0.015em] text-foreground">Latest activity</h2>
                        <p class="mt-1 text-[13px] text-muted-foreground">Municipality-wide, newest first.</p>
                    </div>
                    <div class="px-5 pb-5">
                        @if (count($recentActivity) === 0)
                            <div class="flex flex-col items-center justify-center rounded-lg border border-dashed border-border bg-muted/30 py-8 text-center text-sm text-muted-foreground">
                                <x-geo.icon name="clock" class="mb-2 size-7 text-muted-foreground/50" />
                                <p class="font-medium text-foreground">No recent activity recorded</p>
                                <p class="mt-0.5 text-[13px]">Citizen report submissions and updates will appear here.</p>
                            </div>
                        @else
                            <ol class="divide-y divide-border">
                                @foreach ($recentActivity as $entry)
                                    @php
                                        $meta = GeoUi::statusMeta($entry['status']);
                                    @endphp
                                    <li class="flex gap-3 py-3 first:pt-0 last:pb-0">
                                        <span class="mt-1.5 size-2 shrink-0 rounded-full {{ $meta['dot'] }}"></span>
                                        <div class="min-w-0 flex-1 space-y-0.5">
                                            <p class="text-sm leading-snug">
                                                <a href="{{ route('admin.complaints.show', $entry['id']) }}" class="font-semibold text-foreground hover:text-primary hover:underline">
                                                    {{ $entry['barangay'] }}
                                                </a>
                                                <span class="text-muted-foreground"> · {{ $meta['label'] }}</span>
                                            </p>
                                            <p class="truncate text-[13px] text-muted-foreground tabular-nums">
                                                {{ $entry['reference'] }} · {{ $entry['title'] }}
                                            </p>
                                            <p class="text-xs text-muted-foreground">
                                                {{ GeoUi::formatRelative($entry['createdAt'] ?? null) }}
                                            </p>
                                        </div>
                                    </li>
                                @endforeach
                            </ol>
                        @endif
                    </div>
                </section>

                <section class="rounded-lg border border-border bg-card text-card-foreground shadow-[0_1px_2px_rgba(15,45,74,0.04)]">
                    <div class="px-5 py-4">
                        <h2 class="font-display text-base font-semibold tracking-[-0.015em] text-foreground">Categories breakdown</h2>
                    </div>
                    <div class="space-y-3.5 px-5 pb-5">
                        @if (count($topCategories) === 0)
                            <div class="flex flex-col items-center justify-center rounded-lg border border-dashed border-border bg-muted/30 py-6 text-center text-sm text-muted-foreground">
                                <x-geo.icon name="folder-archive" class="mb-2 size-7 text-muted-foreground/50" />
                                <p class="font-medium text-foreground">No categorized reports</p>
                                <p class="mt-0.5 text-[13px]">Categories will populate as reports are filed.</p>
                            </div>
                        @else
                            @foreach ($topCategories as $entry)
                                <div class="space-y-1.5">
                                    <div class="flex items-center justify-between text-sm">
                                        <span class="font-medium text-foreground">{{ $entry['label'] }}</span>
                                        <span class="font-semibold text-muted-foreground tabular-nums">{{ number_format($entry['value']) }}</span>
                                    </div>
                                    <div class="h-2 overflow-hidden rounded-full bg-muted">
                                        <div
                                            class="h-full rounded-full bg-primary"
                                            style="width: {{ ($totals['total'] ?? 0) > 0 ? round(($entry['value'] / $peakCategory) * 100) : 0 }}%;"
                                        ></div>
                                    </div>
                                </div>
                            @endforeach
                            <div class="pt-1">
                                <a href="{{ route('admin.analytics') }}" class="text-sm font-medium text-primary underline-offset-4 hover:underline">
                                    View full analytics
                                </a>
                            </div>
                        @endif
                    </div>
                </section>

                <section class="rounded-lg border border-border bg-card text-card-foreground shadow-[0_1px_2px_rgba(15,45,74,0.04)]">
                    <div class="px-5 py-4">
                        <h2 class="font-display text-base font-semibold tracking-[-0.015em] text-foreground">GIS overview map</h2>
                    </div>
                    <div class="px-5 pb-5">
                        <x-geo.map
                            :latitude="9.8"
                            :longitude="123.8"
                            :zoom="12"
                            height="h-[240px]"
                            :markers="$liveMarkers"
                            :selectable="false"
                            :showBarangays="true"
                            caption="All reports across Loon, Bohol with barangay boundaries."
                        />
                        <div class="mt-4">
                            <a
                                href="{{ route('admin.map') }}"
                                class="inline-flex h-8 items-center rounded-md border border-input bg-card px-3 text-sm font-medium text-foreground shadow-xs transition-colors hover:bg-muted"
                            >
                                Open GIS map
                            </a>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
</x-layouts.app>
