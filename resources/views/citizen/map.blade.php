@php
    use App\Support\GeoUi;

    $breadcrumbs = [
        ['title' => 'Dashboard', 'href' => route('citizen.dashboard')],
        ['title' => 'Community map', 'href' => route('citizen.map')],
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

<x-layouts.app title="Community map" :breadcrumbs="$breadcrumbs">
    <div class="space-y-6">
        <x-geo.page-header
            title="Community map"
            description="Public view of approved municipal service complaints and ongoing repairs across Loon, Bohol."
        >
            <x-slot:actions>
                <a
                    href="{{ route('citizen.complaints.create') }}"
                    class="inline-flex h-9 items-center gap-2 rounded-md bg-primary px-4 text-sm font-medium text-primary-foreground shadow-xs hover:bg-primary/90"
                >
                    <x-geo.icon name="plus" class="size-4" />
                    <span>Report an issue</span>
                </a>
            </x-slot:actions>
        </x-geo.page-header>

        <form method="GET" action="{{ route('citizen.map') }}" class="flex flex-col gap-3 rounded-lg border border-border bg-card p-3.5 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex flex-wrap items-center gap-2">
                <select
                    name="category"
                    aria-label="Filter by category"
                    onchange="this.form.submit()"
                    class="flex h-9 w-full rounded-md border border-input bg-card px-3 py-1.5 text-sm text-foreground shadow-xs focus-visible:border-primary focus-visible:ring-2 focus-visible:ring-primary/25 focus-visible:outline-none sm:w-52"
                >
                    <option value="all" @selected(($filters['category'] ?? 'all') === 'all')>All categories</option>
                    @foreach ($categories ?? [] as $cat)
                        <option value="{{ $cat->id }}" @selected((string) ($filters['category'] ?? 'all') === (string) $cat->id)>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
                @if (($filters['category'] ?? 'all') !== 'all')
                    <a
                        href="{{ route('citizen.map') }}"
                        class="inline-flex h-9 items-center rounded-md px-2.5 text-sm font-medium text-muted-foreground hover:bg-muted hover:text-foreground"
                    >
                        Reset
                    </a>
                @endif
            </div>

            <p class="text-[13px] tabular-nums text-muted-foreground">
                Showing <strong class="font-semibold text-foreground">{{ count($mapPointsList ?? []) }}</strong> of {{ $totalCount ?? count($mapPointsList ?? []) }} public reports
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
                caption="Municipality of Loon, Bohol · OpenStreetMap"
            />
        </section>
    </div>
</x-layouts.app>
