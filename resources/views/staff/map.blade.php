@php
    use App\Support\GeoUi;

    $breadcrumbs = [
        ['title' => 'Dashboard', 'href' => route('staff.dashboard')],
        ['title' => 'Field map', 'href' => route('staff.map')],
    ];

    $liveMarkers = collect($mapPointsList ?? [])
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

<x-layouts.app title="Field map" :breadcrumbs="$breadcrumbs">
    <div class="space-y-6">
        <x-geo.page-header
            title="Field dispatch map"
            description="Geolocated map of complaints assigned to you across Loon, Bohol."
        />

        <form method="GET" action="{{ route('staff.map') }}" class="flex flex-col gap-3 rounded-lg border border-border bg-card p-3.5 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex flex-wrap items-center gap-2">
                <select
                    name="status"
                    aria-label="Filter by status"
                    onchange="this.form.submit()"
                    class="flex h-9 w-full rounded-md border border-input bg-card px-3 py-1.5 text-sm text-foreground shadow-xs focus-visible:border-primary focus-visible:ring-2 focus-visible:ring-primary/25 focus-visible:outline-none sm:w-48"
                >
                    <option value="all" @selected(($filters['status'] ?? 'all') === 'all')>All assigned statuses</option>
                    <option value="assigned" @selected(($filters['status'] ?? 'all') === 'assigned')>Assigned</option>
                    <option value="in_progress" @selected(($filters['status'] ?? 'all') === 'in_progress')>In progress</option>
                    <option value="resolved" @selected(($filters['status'] ?? 'all') === 'resolved')>Resolved</option>
                    <option value="closed" @selected(($filters['status'] ?? 'all') === 'closed')>Closed</option>
                </select>
                @if (($filters['status'] ?? 'all') !== 'all')
                    <a
                        href="{{ route('staff.map') }}"
                        class="inline-flex h-9 items-center rounded-md px-2.5 text-sm font-medium text-muted-foreground hover:bg-muted hover:text-foreground"
                    >
                        Reset
                    </a>
                @endif
            </div>

            <p class="text-[13px] tabular-nums text-muted-foreground">
                Showing <strong class="font-semibold text-foreground">{{ count($mapPointsList ?? []) }}</strong> of {{ $totalCount ?? count($mapPointsList ?? []) }} assigned locations
            </p>
        </form>

        <section class="rounded-lg border border-border bg-card p-5 text-card-foreground shadow-[0_1px_2px_rgba(15,45,74,0.04)]">
            <x-geo.map
                :latitude="9.8"
                :longitude="123.8"
                :zoom="12"
                height="h-[520px]"
                :markers="$liveMarkers"
                :showBarangays="true"
                :showLegend="true"
                caption="Assigned field dispatch locations · OpenStreetMap"
            />
        </section>
    </div>
</x-layouts.app>
