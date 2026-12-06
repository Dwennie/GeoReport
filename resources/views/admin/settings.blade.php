@php
    $breadcrumbs = [
        ['title' => 'Dashboard', 'href' => route('admin.dashboard')],
        ['title' => 'Platform settings', 'href' => route('admin.settings')],
    ];
@endphp

<x-layouts.app title="Platform settings" :breadcrumbs="$breadcrumbs">
    <div class="space-y-6">
        <x-geo.page-header
            title="Platform settings"
            description="Configure municipality-wide reporting defaults, photo attachment limits, and GIS center coordinates."
        />

        <form method="POST" action="{{ route('admin.settings.update') }}" class="max-w-3xl space-y-6">
            @csrf
            @method('PUT')

            <section class="rounded-lg border border-border bg-card p-5 text-card-foreground shadow-[0_1px_2px_rgba(15,45,74,0.04)]">
                <h2 class="font-display text-base font-semibold tracking-[-0.015em] text-foreground">Municipal identity & contact</h2>
                <p class="mt-1 text-[13px] text-muted-foreground">Displayed in public headers, citizen notifications, and system emails.</p>

                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div class="space-y-1.5">
                        <label for="platform-name" class="text-sm font-medium text-foreground">Platform title</label>
                        <input
                            id="platform-name"
                            type="text"
                            name="platform_name"
                            value="{{ old('platform_name', $settingsData['platformName'] ?? 'GeoReport — Loon, Bohol') }}"
                            required
                            class="flex h-9 w-full rounded-md border border-input bg-card px-3 py-1.5 text-sm text-foreground shadow-xs focus-visible:border-primary focus-visible:ring-2 focus-visible:ring-primary/25 focus-visible:outline-none"
                        />
                        @error('platform_name')
                            <p class="text-xs text-destructive">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-1.5">
                        <label for="support-email" class="text-sm font-medium text-foreground">Support email</label>
                        <input
                            id="support-email"
                            type="email"
                            name="support_email"
                            value="{{ old('support_email', $settingsData['supportEmail'] ?? 'helpdesk@loon.gov.ph') }}"
                            required
                            class="flex h-9 w-full rounded-md border border-input bg-card px-3 py-1.5 text-sm text-foreground shadow-xs focus-visible:border-primary focus-visible:ring-2 focus-visible:ring-primary/25 focus-visible:outline-none"
                        />
                        @error('support_email')
                            <p class="text-xs text-destructive">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </section>

            <section class="rounded-lg border border-border bg-card p-5 text-card-foreground shadow-[0_1px_2px_rgba(15,45,74,0.04)]">
                <h2 class="font-display text-base font-semibold tracking-[-0.015em] text-foreground">Submission & GIS defaults</h2>
                <p class="mt-1 text-[13px] text-muted-foreground">Control evidence upload limits and default municipal map framing.</p>

                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div class="space-y-1.5">
                        <label for="max-photos" class="text-sm font-medium text-foreground">Max photos per complaint</label>
                        <input
                            id="max-photos"
                            type="number"
                            name="max_photos"
                            min="1"
                            max="10"
                            value="{{ old('max_photos', $settingsData['maxPhotos'] ?? 5) }}"
                            required
                            class="flex h-9 w-full rounded-md border border-input bg-card px-3 py-1.5 text-sm tabular-nums text-foreground shadow-xs focus-visible:border-primary focus-visible:ring-2 focus-visible:ring-primary/25 focus-visible:outline-none"
                        />
                        @error('max_photos')
                            <p class="text-xs text-destructive">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-1.5">
                        <label for="assign-radius" class="text-sm font-medium text-foreground">Auto-assign radius (km)</label>
                        <input
                            id="assign-radius"
                            type="number"
                            step="0.5"
                            min="0.5"
                            max="50"
                            name="auto_assign_radius"
                            value="{{ old('auto_assign_radius', $settingsData['autoAssignRadius'] ?? 5) }}"
                            required
                            class="flex h-9 w-full rounded-md border border-input bg-card px-3 py-1.5 text-sm tabular-nums text-foreground shadow-xs focus-visible:border-primary focus-visible:ring-2 focus-visible:ring-primary/25 focus-visible:outline-none"
                        />
                        @error('auto_assign_radius')
                            <p class="text-xs text-destructive">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-1.5">
                        <label for="map-lat" class="text-sm font-medium text-foreground">Default map latitude</label>
                        <input
                            id="map-lat"
                            type="number"
                            step="0.000001"
                            name="map_latitude"
                            value="{{ old('map_latitude', $settingsData['mapLatitude'] ?? 9.8) }}"
                            required
                            class="flex h-9 w-full rounded-md border border-input bg-card px-3 py-1.5 font-mono text-sm tabular-nums text-foreground shadow-xs focus-visible:border-primary focus-visible:ring-2 focus-visible:ring-primary/25 focus-visible:outline-none"
                        />
                        @error('map_latitude')
                            <p class="text-xs text-destructive">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-1.5">
                        <label for="map-lng" class="text-sm font-medium text-foreground">Default map longitude</label>
                        <input
                            id="map-lng"
                            type="number"
                            step="0.000001"
                            name="map_longitude"
                            value="{{ old('map_longitude', $settingsData['mapLongitude'] ?? 123.8) }}"
                            required
                            class="flex h-9 w-full rounded-md border border-input bg-card px-3 py-1.5 font-mono text-sm tabular-nums text-foreground shadow-xs focus-visible:border-primary focus-visible:ring-2 focus-visible:ring-primary/25 focus-visible:outline-none"
                        />
                        @error('map_longitude')
                            <p class="text-xs text-destructive">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-1.5 sm:col-span-2 sm:max-w-xs">
                        <label for="map-zoom" class="text-sm font-medium text-foreground">Default map zoom level</label>
                        <input
                            id="map-zoom"
                            type="number"
                            min="1"
                            max="20"
                            name="map_zoom"
                            value="{{ old('map_zoom', $settingsData['mapZoom'] ?? 13) }}"
                            required
                            class="flex h-9 w-full rounded-md border border-input bg-card px-3 py-1.5 text-sm tabular-nums text-foreground shadow-xs focus-visible:border-primary focus-visible:ring-2 focus-visible:ring-primary/25 focus-visible:outline-none"
                        />
                        @error('map_zoom')
                            <p class="text-xs text-destructive">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </section>

            <div class="flex items-center justify-end gap-3">
                <button
                    type="submit"
                    class="inline-flex h-9 cursor-pointer items-center gap-2 rounded-md bg-primary px-5 text-sm font-medium text-primary-foreground shadow-xs transition-colors hover:bg-primary/90"
                >
                    <x-geo.icon name="save" class="size-4" />
                    <span>Save settings</span>
                </button>
            </div>
        </form>
    </div>
</x-layouts.app>
