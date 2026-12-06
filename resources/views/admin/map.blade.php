@php
    use App\Support\GeoUi;

    $breadcrumbs = [
        ['title' => 'Dashboard', 'href' => route('admin.dashboard')],
        ['title' => 'GIS map', 'href' => route('admin.map')],
    ];

    $liveMarkers = collect($mapPointsList ?? [])
        ->map(fn ($p) => [
            'id' => $p['id'],
            'latitude' => $p['latitude'],
            'longitude' => $p['longitude'],
            'title' => $p['label'],
            'color' => $p['color'] ?? '#0F2D4A',
        ])
        ->values()
        ->all();
@endphp

<x-layouts.app title="GIS map" :breadcrumbs="$breadcrumbs">
    <div class="space-y-6">
        <x-geo.page-header
            title="GIS map"
            description="Interactive municipal GIS registry map across Loon, Bohol powered by OpenStreetMap and verified barangay boundaries."
        />

        {{-- GIS Control Bar --}}
        <form method="GET" action="{{ route('admin.map') }}" class="flex flex-col gap-3 rounded-lg border border-border bg-card p-3.5 lg:flex-row lg:items-center lg:justify-between">
            <div class="grid grid-cols-1 gap-2 sm:grid-cols-2 lg:flex lg:items-center">
                <select
                    name="category"
                    aria-label="Filter by category"
                    onchange="this.form.submit()"
                    class="flex h-9 w-full rounded-md border border-input bg-card px-3 py-1.5 text-sm text-foreground shadow-xs focus-visible:border-primary focus-visible:ring-2 focus-visible:ring-primary/25 focus-visible:outline-none sm:w-[190px]"
                >
                    <option value="all" @selected(($filters['category'] ?? 'all') === 'all')>All categories</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" @selected((string) ($filters['category'] ?? 'all') === (string) $cat->id)>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>

                <select
                    name="status"
                    aria-label="Filter by status"
                    onchange="this.form.submit()"
                    class="flex h-9 w-full rounded-md border border-input bg-card px-3 py-1.5 text-sm text-foreground shadow-xs focus-visible:border-primary focus-visible:ring-2 focus-visible:ring-primary/25 focus-visible:outline-none sm:w-[190px]"
                >
                    <option value="all" @selected(($filters['status'] ?? 'all') === 'all')>All statuses</option>
                    @foreach (GeoUi::complaintStatuses() as $statusKey)
                        <option value="{{ $statusKey }}" @selected(($filters['status'] ?? 'all') === $statusKey)>
                            {{ GeoUi::statusMeta($statusKey)['label'] }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex flex-wrap items-center gap-3 text-[13px] text-muted-foreground tabular-nums">
                <span>
                    Showing <strong class="font-semibold text-foreground">{{ count($mapPointsList) }}</strong> of {{ $totalCount ?? count($mapPointsList) }} reports
                </span>
                <span class="hidden text-border sm:inline">|</span>
                <span>Loon, Bohol · 67 Barangays</span>
            </div>
        </form>

        <div class="grid gap-6 lg:grid-cols-[1.8fr_1fr]">
            <section class="rounded-lg border border-border bg-card text-card-foreground shadow-[0_1px_2px_rgba(15,45,74,0.04)]">
                <div class="px-5 py-4">
                    <h2 class="font-display text-base font-semibold tracking-[-0.015em] text-foreground">Loon municipal GIS</h2>
                    <p class="mt-1 text-[13px] text-muted-foreground">
                        Official OpenStreetMap with all reported citizen concerns and verified barangay boundaries.
                    </p>
                </div>
                <div class="px-5 pb-5">
                    <x-geo.map
                        :latitude="9.8"
                        :longitude="123.8"
                        :zoom="12"
                        height="h-[480px]"
                        :markers="$liveMarkers"
                        :selectable="false"
                        :showBarangays="true"
                        :showLegend="true"
                        caption="Municipality of Loon, Bohol · OpenStreetMap"
                    />
                </div>
            </section>

            <section class="rounded-lg border border-border bg-card text-card-foreground shadow-[0_1px_2px_rgba(15,45,74,0.04)]">
                <div class="px-5 py-4">
                    <h2 class="font-display text-base font-semibold tracking-[-0.015em] text-foreground">Plotted reports</h2>
                    <p class="mt-1 text-[13px] text-muted-foreground">Matching current filters.</p>
                </div>
                <div class="px-5 pb-5">
                    @if (count($mapPointsList) > 0)
                        <ul class="max-h-[480px] divide-y divide-border overflow-y-auto pr-1">
                            @foreach ($mapPointsList as $p)
                                <li>
                                    <a
                                        href="{{ route('admin.complaints.show', $p['id']) }}"
                                        class="block space-y-1.5 rounded-md px-2 py-3 transition-colors hover:bg-muted/60"
                                    >
                                        <div class="flex items-center justify-between gap-2">
                                            <span class="text-[13px] font-semibold tabular-nums text-primary">{{ $p['reference'] }}</span>
                                            <x-geo.status-badge :status="$p['status']" :dot="false" />
                                        </div>
                                        <p class="text-sm font-medium leading-snug text-foreground">{{ $p['title'] }}</p>
                                        <div class="flex items-center justify-between text-[13px] text-muted-foreground">
                                            <span class="flex items-center gap-1">
                                                <x-geo.icon name="map-pin" class="size-3.5" />
                                                {{ $p['barangay'] }}
                                            </span>
                                            @if (! empty($p['submittedAt']))
                                                <span>{{ GeoUi::formatRelative($p['submittedAt']) }}</span>
                                            @endif
                                        </div>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="py-8 text-center text-sm text-muted-foreground">No reports match the selected filters.</p>
                    @endif
                </div>
            </section>
        </div>
    </div>
</x-layouts.app>
