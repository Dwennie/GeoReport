@props([
    'id' => null,
    'latitude' => 9.8,
    'longitude' => 123.8,
    'zoom' => 13,
    'height' => 'h-[440px] sm:h-[520px]',
    'selectable' => false,
    'draggablePin' => true,
    'pinLatitude' => null,
    'pinLongitude' => null,
    'latInput' => null,
    'lngInput' => null,
    'coordsOutput' => null,
    'coordsWrap' => null,
    'barangayInspector' => null,
    'markers' => [],
    'showCoordinatesBadge' => false,
    'showBarangays' => false,
    'geoJsonUrl' => '/geojson/loon-barangays',
    'pinOnPolygonClick' => true,
    'showLegend' => false,
    'caption' => null,
])

<div
    @if ($id) id="{{ $id }}" @endif
    data-geo-map
    data-lat="{{ $latitude }}"
    data-lng="{{ $longitude }}"
    data-zoom="{{ $zoom }}"
    data-selectable="{{ $selectable ? 'true' : 'false' }}"
    data-draggable-pin="{{ $draggablePin ? 'true' : 'false' }}"
    data-show-barangays="{{ $showBarangays ? 'true' : 'false' }}"
    data-geojson-url="{{ $geoJsonUrl }}"
    data-pin-on-polygon-click="{{ $pinOnPolygonClick ? 'true' : 'false' }}"
    @if ($pinLatitude !== null) data-pin-lat="{{ $pinLatitude }}" @endif
    @if ($pinLongitude !== null) data-pin-lng="{{ $pinLongitude }}" @endif
    @if ($latInput) data-lat-input="{{ $latInput }}" @endif
    @if ($lngInput) data-lng-input="{{ $lngInput }}" @endif
    @if ($coordsOutput) data-coords-output="{{ $coordsOutput }}" @endif
    @if ($coordsWrap) data-coords-wrap="{{ $coordsWrap }}" @endif
    @if ($barangayInspector) data-barangay-inspector="{{ $barangayInspector }}" @endif
    class="relative w-full overflow-hidden rounded-lg border border-border bg-muted/40"
>
    <div data-map-canvas class="w-full {{ $height }}"></div>

    <script type="application/json" data-map-markers>@json($markers)</script>

    {{-- Unified Civic Map Control Cluster --}}
    <div class="absolute top-3 right-3 z-[400] flex flex-col divide-y divide-border overflow-hidden rounded-md border border-border bg-card/95 shadow-sm backdrop-blur-xs">
        <button
            type="button"
            data-map-zoom-in
            aria-label="Zoom in"
            title="Zoom in"
            class="flex size-8 cursor-pointer items-center justify-center text-foreground transition-colors hover:bg-muted focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none"
        >
            <x-geo.icon name="zoom-in" class="size-4" />
        </button>
        <button
            type="button"
            data-map-zoom-out
            aria-label="Zoom out"
            title="Zoom out"
            class="flex size-8 cursor-pointer items-center justify-center text-foreground transition-colors hover:bg-muted focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none"
        >
            <x-geo.icon name="zoom-out" class="size-4" />
        </button>
        <button
            type="button"
            data-map-reset
            aria-label="Reset map view"
            title="Reset view"
            class="flex size-8 cursor-pointer items-center justify-center text-foreground transition-colors hover:bg-muted focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none"
        >
            <x-geo.icon name="rotate-ccw" class="size-4" />
        </button>
    </div>

    @if ($showCoordinatesBadge)
        <div
            data-coords-pill
            @class([
                'absolute bottom-3 left-3 z-[400] flex items-center gap-2 rounded-md border border-border bg-card/95 px-3 py-1.5 text-[13px] font-medium tabular-nums text-foreground shadow-sm backdrop-blur-xs',
                'hidden' => $pinLatitude === null || $pinLongitude === null,
            ])
        >
            <x-geo.icon name="map-pin" class="size-3.5 text-destructive" />
            <span data-coords-text>
                @if ($pinLatitude !== null && $pinLongitude !== null)
                    {{ number_format((float) $pinLatitude, 6) }}, {{ number_format((float) $pinLongitude, 6) }}
                @endif
            </span>
            <button
                type="button"
                data-map-copy
                aria-label="Copy coordinates"
                title="Copy coordinates"
                class="ml-1 cursor-pointer text-muted-foreground transition-colors hover:text-foreground"
            >
                <x-geo.icon name="copy" data-copy-icon class="size-3.5" />
                <x-geo.icon name="check" data-check-icon class="hidden size-3.5 text-civic-teal" />
            </button>
        </div>
    @endif

    @if ($caption || $showLegend)
        <div class="flex flex-wrap items-center justify-between gap-2 border-t border-border bg-card px-3.5 py-2 text-[13px] text-muted-foreground">
            @if ($caption)
                <span>{{ $caption }}</span>
            @endif
            @if ($showLegend)
                <div class="flex flex-wrap items-center gap-4 text-xs">
                    <span class="flex items-center gap-1.5">
                        <span class="size-2.5 rounded-full bg-primary"></span>
                        Report pin
                    </span>
                    @if ($showBarangays)
                        <span class="flex items-center gap-1.5">
                            <span class="size-2.5 rounded-xs border border-[#0F2D4A] bg-[#0F2D4A]/15"></span>
                            Barangay boundary
                        </span>
                    @endif
                </div>
            @endif
        </div>
    @endif
</div>
