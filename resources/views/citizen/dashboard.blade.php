@php
    use App\Support\GeoUi;

    $breadcrumbs = [
        ['title' => 'Dashboard', 'href' => route('citizen.dashboard')],
    ];

    $recentReports = array_slice($initialComplaints ?? [], 0, 5);
    $liveMarkers = collect($communityMapPoints ?? [])
        ->filter(fn ($p) => ! empty($p['latitude']) && ! empty($p['longitude']))
        ->map(fn ($p) => [
            'id' => $p['id'],
            'latitude' => $p['latitude'],
            'longitude' => $p['longitude'],
            'title' => $p['label'],
            'description' => ($p['barangay'] ?? '') . ' · ' . (GeoUi::statusMeta($p['status'])['label'] ?? $p['status']),
            'color' => $p['color'] ?? '#0F2D4A',
        ])
        ->values()
        ->all();
@endphp

<x-layouts.app title="Citizen Dashboard" :breadcrumbs="$breadcrumbs">
    <div class="space-y-6">
        <x-geo.page-header
            title="Citizen portal"
            description="Submit neighborhood issues with pinned coordinates, track municipal progress, and view active community repairs in Loon, Bohol."
        >
            <x-slot:actions>
                <a
                    href="{{ route('citizen.complaints.create') }}"
                    class="inline-flex h-9 items-center gap-2 rounded-md bg-primary px-4 text-sm font-medium text-primary-foreground shadow-xs transition-colors hover:bg-primary/90"
                >
                    <x-geo.icon name="plus" class="size-4" />
                    <span>Report an issue</span>
                </a>
            </x-slot:actions>
        </x-geo.page-header>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <x-geo.stat-card
                label="Submitted reports"
                :value="number_format($userStats['total'] ?? 0)"
                hint="Total reports you filed"
                icon="file-text"
            />
            <x-geo.stat-card
                label="Pending review"
                :value="number_format($userStats['pending'] ?? 0)"
                hint="Waiting for verification"
                icon="clock"
                :accent="($userStats['pending'] ?? 0) > 0 ? 'text-amber-700 dark:text-amber-300' : null"
            />
            <x-geo.stat-card
                label="Active dispatch"
                :value="number_format($userStats['inProgress'] ?? 0)"
                hint="Approved, assigned, or in field"
                icon="wrench"
            />
            <x-geo.stat-card
                label="Resolved & closed"
                :value="number_format($userStats['resolved'] ?? 0)"
                hint="Completed by municipal crew"
                icon="shield-check"
                accent="text-emerald-700 dark:text-emerald-300"
            />
        </div>

        <div class="grid gap-6 lg:grid-cols-[1.55fr_1fr]">
            <section class="min-w-0 rounded-lg border border-border bg-card text-card-foreground shadow-[0_1px_2px_rgba(15,45,74,0.04)]">
                <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-4">
                    <div>
                        <h2 class="font-display text-base font-semibold tracking-[-0.015em] text-foreground">Your recent reports</h2>
                        <p class="mt-1 text-[13px] text-muted-foreground">Latest submissions and live field progress.</p>
                    </div>
                    <a
                        href="{{ route('citizen.complaints.index') }}"
                        class="inline-flex h-8 items-center gap-1.5 rounded-md border border-input bg-card px-3 text-sm font-medium text-foreground shadow-xs hover:bg-muted"
                    >
                        <span>View all</span>
                        <x-geo.icon name="arrow-right" class="size-3.5" />
                    </a>
                </div>
                <div class="px-5 pb-5">
                    <x-geo.complaint-table
                        :complaints="$recentReports"
                        linkPrefix="/citizen/complaints"
                        emptyTitle="No reports filed yet"
                        emptyDescription="Spot a road hazard, streetlight outage, or drainage problem? Pin it on the map so municipal staff can respond."
                    >
                        <a
                            href="{{ route('citizen.complaints.create') }}"
                            class="inline-flex h-9 items-center gap-2 rounded-md bg-primary px-4 text-sm font-medium text-primary-foreground shadow-xs hover:bg-primary/90"
                        >
                            <x-geo.icon name="plus" class="size-4" />
                            <span>File your first report</span>
                        </a>
                    </x-geo.complaint-table>
                </div>
            </section>

            <section class="rounded-lg border border-border bg-card text-card-foreground shadow-[0_1px_2px_rgba(15,45,74,0.04)]">
                <div class="flex items-start justify-between gap-3 px-5 py-4">
                    <div>
                        <h2 class="font-display text-base font-semibold tracking-[-0.015em] text-foreground">Community issue map</h2>
                        <p class="mt-1 text-[13px] text-muted-foreground">Publicly approved incidents across Loon barangays.</p>
                    </div>
                    <a
                        href="{{ route('citizen.map') }}"
                        class="text-sm font-medium text-primary hover:underline"
                    >
                        Expand
                    </a>
                </div>
                <div class="px-5 pb-5">
                    <x-geo.map
                        :latitude="9.8"
                        :longitude="123.8"
                        :zoom="12"
                        height="h-[320px]"
                        :markers="$liveMarkers"
                        :showBarangays="true"
                        caption="OpenStreetMap · Loon, Bohol"
                    />
                </div>
            </section>
        </div>
    </div>
</x-layouts.app>
