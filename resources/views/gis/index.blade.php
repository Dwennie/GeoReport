@php
    $presets = [
        [
            'label' => 'Loon Municipal Hall & Poblacion',
            'subtitle' => 'Central civic district & Moto Sur',
            'lat' => 9.7998,
            'lng' => 123.7945,
            'zoom' => 16,
        ],
        [
            'label' => 'Catagbacan International Port',
            'subtitle' => 'Maritime gateway & coastal hub',
            'lat' => 9.8112,
            'lng' => 123.7785,
            'zoom' => 16,
        ],
        [
            'label' => 'Sandingan Island Causeway',
            'subtitle' => 'Offshore island barangays connector',
            'lat' => 9.8395,
            'lng' => 123.7885,
            'zoom' => 15,
        ],
        [
            'label' => 'Nuestra Señora de la Luz Heritage Church',
            'subtitle' => 'Historic plaza & heritage grounds',
            'lat' => 9.7988,
            'lng' => 123.7933,
            'zoom' => 17,
        ],
        [
            'label' => 'Napo Public Market & Fish Landing',
            'subtitle' => 'Mainland commercial & coastal zone',
            'lat' => 9.8056,
            'lng' => 123.7897,
            'zoom' => 16,
        ],
    ];
@endphp

<x-layouts.app title="Barangay boundaries GIS" :breadcrumbs="[['title' => 'GIS Explorer', 'href' => route('gis')]]">
    <div class="space-y-6">
        <x-geo.page-header
            title="Loon, Bohol Barangay Boundaries GIS"
            description="Official Philippine Statistics Authority (PSA) 2023 barangay administrative boundaries for the Municipality of Loon. Click any barangay polygon to inspect PSGC metadata or test GPS coordinates."
        >
            <x-slot:actions>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 rounded-md border border-border bg-card px-2.5 py-1 text-xs font-medium text-foreground">
                        <x-geo.icon name="layers" class="size-3.5 text-primary" />
                        <span>67 Barangays</span>
                    </span>
                    <button
                        type="button"
                        data-map-fit="gis-boundaries-map"
                        class="inline-flex h-8 cursor-pointer items-center gap-1.5 rounded-md border border-input bg-card px-3 text-xs font-medium text-foreground shadow-xs hover:bg-muted"
                    >
                        <x-geo.icon name="compass" class="size-3.5" />
                        <span>Fit municipality</span>
                    </button>
                </div>
            </x-slot:actions>
        </x-geo.page-header>

        <div class="grid gap-6 lg:grid-cols-[1.75fr_1fr]">
            <section class="rounded-lg border border-border bg-card p-5 text-card-foreground shadow-[0_1px_2px_rgba(15,45,74,0.04)]">
                <x-geo.map
                    id="gis-boundaries-map"
                    :latitude="9.81"
                    :longitude="123.81"
                    :zoom="12"
                    height="h-[540px]"
                    :selectable="true"
                    :showBarangays="true"
                    :pinOnPolygonClick="true"
                    coordsOutput="#gis-pin-coords"
                    coordsWrap="#gis-pin-coords-wrap"
                    barangayInspector="#barangay-inspector"
                    caption="Click a barangay polygon to inspect boundaries and drop a GPS verification pin"
                />
            </section>

            <div class="space-y-6">
                <section
                    id="barangay-inspector"
                    class="rounded-lg border border-border bg-card p-5 text-card-foreground shadow-[0_1px_2px_rgba(15,45,74,0.04)]"
                >
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <h2 class="font-display text-base font-semibold tracking-[-0.015em] text-foreground">Barangay inspector</h2>
                            <p class="mt-1 text-[13px] text-muted-foreground">Official PSA boundary attributes</p>
                        </div>
                        <button
                            type="button"
                            data-barangay-clear
                            class="hidden cursor-pointer text-xs font-medium text-primary hover:underline"
                        >
                            Clear selection
                        </button>
                    </div>

                    <div data-inspector-empty class="mt-4 rounded-md border border-dashed border-border bg-muted/20 p-4 text-center text-sm text-muted-foreground">
                        Click any barangay polygon on the map to inspect its PSGC code and computed area.
                    </div>

                    <dl data-inspector-filled class="mt-4 hidden space-y-3 text-sm">
                        <div class="rounded-md border border-border/80 bg-muted/25 p-3">
                            <dt class="text-xs font-medium text-muted-foreground">Barangay</dt>
                            <dd data-inspector-name class="mt-0.5 font-display text-base font-bold text-foreground">—</dd>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div class="rounded-md border border-border/80 p-3">
                                <dt class="text-xs font-medium text-muted-foreground">PSGC Code</dt>
                                <dd data-inspector-psgc class="mt-0.5 font-mono text-xs font-semibold tabular-nums text-foreground">—</dd>
                            </div>
                            <div class="rounded-md border border-border/80 p-3">
                                <dt class="text-xs font-medium text-muted-foreground">ADM4 PCode</dt>
                                <dd data-inspector-pcode class="mt-0.5 font-mono text-xs font-semibold tabular-nums text-foreground">—</dd>
                            </div>
                        </div>
                        <div class="rounded-md border border-border/80 p-3">
                            <dt class="text-xs font-medium text-muted-foreground">Boundary Area</dt>
                            <dd data-inspector-area class="mt-0.5 font-medium tabular-nums text-foreground">—</dd>
                        </div>
                    </dl>

                    <div id="gis-pin-coords-wrap" class="mt-4 hidden items-center justify-between rounded-md border border-primary/20 bg-primary/5 px-3 py-2 text-xs">
                        <span class="font-medium text-muted-foreground">Test GPS pin</span>
                        <span id="gis-pin-coords" class="font-mono font-semibold tabular-nums text-foreground">—</span>
                    </div>
                </section>

                <section class="rounded-lg border border-border bg-card p-5 text-card-foreground shadow-[0_1px_2px_rgba(15,45,74,0.04)]">
                    <h2 class="font-display text-base font-semibold tracking-[-0.015em] text-foreground">Municipal landmarks</h2>
                    <p class="mt-1 text-[13px] text-muted-foreground">Quick-focus coordinates across Loon.</p>

                    <div class="mt-3 space-y-2">
                        @foreach ($presets as $preset)
                            <button
                                type="button"
                                data-map-preset="gis-boundaries-map"
                                data-preset-lat="{{ $preset['lat'] }}"
                                data-preset-lng="{{ $preset['lng'] }}"
                                data-preset-zoom="{{ $preset['zoom'] }}"
                                class="flex w-full cursor-pointer items-start gap-2.5 rounded-md border border-border/70 p-2.5 text-left transition-colors hover:bg-muted/60"
                            >
                                <x-geo.icon name="navigation-2" class="mt-0.5 size-4 shrink-0 text-primary" />
                                <div class="min-w-0 flex-1">
                                    <p class="text-sm font-medium text-foreground">{{ $preset['label'] }}</p>
                                    <p class="text-xs text-muted-foreground">{{ $preset['subtitle'] }}</p>
                                </div>
                            </button>
                        @endforeach
                    </div>
                </section>
            </div>
        </div>
    </div>
</x-layouts.app>
