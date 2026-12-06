@php
    $breadcrumbs = [
        ['title' => 'Dashboard', 'href' => route('citizen.dashboard')],
        ['title' => 'My reports', 'href' => route('citizen.complaints.index')],
        ['title' => 'Report an issue', 'href' => route('citizen.complaints.create')],
    ];

    $defaultLat = old('latitude', 9.8);
    $defaultLng = old('longitude', 123.8);
    $limitPhotos = (int) ($maxPhotos ?? 5);
@endphp

<x-layouts.app title="Report an issue" :breadcrumbs="$breadcrumbs">
    <div class="space-y-6">
        <x-geo.page-header
            title="Report a municipal issue"
            description="Pin the exact incident site on the Loon map, attach clear photos, and describe the concern for rapid triage."
        >
            <x-slot:actions>
                <a
                    href="{{ route('citizen.complaints.index') }}"
                    class="inline-flex h-9 items-center gap-1.5 rounded-md border border-input bg-card px-3.5 text-sm font-medium text-foreground shadow-xs hover:bg-muted"
                >
                    <x-geo.icon name="arrow-left" class="size-4" />
                    <span>Cancel</span>
                </a>
            </x-slot:actions>
        </x-geo.page-header>

        <form
            method="POST"
            action="{{ route('citizen.complaints.store') }}"
            enctype="multipart/form-data"
            class="grid gap-6 lg:grid-cols-[1.15fr_1fr]"
        >
            @csrf

            <div class="space-y-6">
                <section class="rounded-lg border border-border bg-card p-5 text-card-foreground shadow-[0_1px_2px_rgba(15,45,74,0.04)]">
                    <h2 class="font-display text-base font-semibold tracking-[-0.015em] text-foreground">Incident details</h2>
                    <p class="mt-1 text-[13px] text-muted-foreground">Provide a concise title and clear location notes.</p>

                    <div class="mt-4 space-y-4">
                        <div class="space-y-1.5">
                            <label for="report-title" class="text-sm font-medium text-foreground">Report title</label>
                            <input
                                id="report-title"
                                type="text"
                                name="title"
                                value="{{ old('title') }}"
                                required
                                placeholder="e.g., Damaged culvert near Loon Public Market"
                                class="flex h-9 w-full rounded-md border border-input bg-card px-3 py-1.5 text-sm text-foreground shadow-xs placeholder:text-muted-foreground/80 focus-visible:border-primary focus-visible:ring-2 focus-visible:ring-primary/25 focus-visible:outline-none"
                            />
                            @error('title')
                                <p class="text-xs text-destructive">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div class="space-y-1.5">
                                <label for="report-category" class="text-sm font-medium text-foreground">Issue category</label>
                                <select
                                    id="report-category"
                                    name="category_id"
                                    required
                                    class="flex h-9 w-full rounded-md border border-input bg-card px-3 py-1.5 text-sm text-foreground shadow-xs focus-visible:border-primary focus-visible:ring-2 focus-visible:ring-primary/25 focus-visible:outline-none"
                                >
                                    <option value="" disabled @selected(! old('category_id'))>Select a category</option>
                                    @foreach ($categoriesList ?? [] as $cat)
                                        <option value="{{ $cat['id'] }}" @selected((string) old('category_id') === (string) $cat['id'])>
                                            {{ $cat['name'] }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                    <p class="text-xs text-destructive">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="space-y-1.5">
                                <label for="report-barangay" class="text-sm font-medium text-foreground">Barangay</label>
                                <select
                                    id="report-barangay"
                                    name="barangay"
                                    data-barangay-select-map="create-map"
                                    required
                                    class="flex h-9 w-full rounded-md border border-input bg-card px-3 py-1.5 text-sm text-foreground shadow-xs focus-visible:border-primary focus-visible:ring-2 focus-visible:ring-primary/25 focus-visible:outline-none"
                                >
                                    <option value="" disabled @selected(! old('barangay'))>Select barangay</option>
                                    @foreach ($barangaysList ?? [] as $brgy)
                                        <option
                                            value="{{ $brgy['name'] }}"
                                            data-lat="{{ $brgy['latitude'] }}"
                                            data-lng="{{ $brgy['longitude'] }}"
                                            @selected(old('barangay') === $brgy['name'])
                                        >
                                            {{ $brgy['name'] }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('barangay')
                                    <p class="text-xs text-destructive">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="space-y-1.5">
                            <label for="report-address" class="text-sm font-medium text-foreground">Street / landmark address</label>
                            <input
                                id="report-address"
                                type="text"
                                name="address"
                                value="{{ old('address') }}"
                                required
                                placeholder="e.g., Corner Rizal St., in front of Poblacion Chapel"
                                class="flex h-9 w-full rounded-md border border-input bg-card px-3 py-1.5 text-sm text-foreground shadow-xs placeholder:text-muted-foreground/80 focus-visible:border-primary focus-visible:ring-2 focus-visible:ring-primary/25 focus-visible:outline-none"
                            />
                            @error('address')
                                <p class="text-xs text-destructive">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="space-y-1.5">
                            <label for="report-description" class="text-sm font-medium text-foreground">Detailed description</label>
                            <textarea
                                id="report-description"
                                name="description"
                                rows="4"
                                required
                                placeholder="Describe the extent of the damage, safety hazards, or how long it has been present..."
                                class="flex w-full rounded-md border border-input bg-card px-3 py-2 text-sm text-foreground shadow-xs placeholder:text-muted-foreground/80 focus-visible:border-primary focus-visible:ring-2 focus-visible:ring-primary/25 focus-visible:outline-none"
                            >{{ old('description') }}</textarea>
                            @error('description')
                                <p class="text-xs text-destructive">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </section>

                <section
                    data-photo-upload
                    data-max-photos="{{ $limitPhotos }}"
                    data-max-mb="10"
                    class="rounded-lg border border-border bg-card p-5 text-card-foreground shadow-[0_1px_2px_rgba(15,45,74,0.04)]"
                >
                    <h2 class="font-display text-base font-semibold tracking-[-0.015em] text-foreground">Photo evidence</h2>
                    <p class="mt-1 text-[13px] text-muted-foreground">Attach up to {{ $limitPhotos }} photos (max 10 MB each) to help responders assess the scene.</p>

                    <input type="file" name="photos[]" accept="image/*" multiple class="hidden" />

                    <div data-photo-previews class="mt-4 flex flex-wrap gap-3">
                        <button
                            type="button"
                            data-photo-add
                            class="flex size-20 cursor-pointer flex-col items-center justify-center gap-1 rounded-lg border border-dashed border-border bg-muted/30 text-xs font-medium text-muted-foreground transition-colors hover:border-primary hover:bg-muted/60 hover:text-foreground"
                        >
                            <x-geo.icon name="image-plus" class="size-5" />
                            <span>Add photo</span>
                        </button>
                    </div>

                    @error('photos')
                        <p class="mt-2 text-xs text-destructive">{{ $message }}</p>
                    @enderror
                    @error('photos.*')
                        <p class="mt-2 text-xs text-destructive">{{ $message }}</p>
                    @enderror
                </section>
            </div>

            <div class="space-y-6">
                <section class="rounded-lg border border-border bg-card p-5 text-card-foreground shadow-[0_1px_2px_rgba(15,45,74,0.04)]">
                    <div class="mb-3">
                        <h2 class="font-display text-base font-semibold tracking-[-0.015em] text-foreground">Pin incident location</h2>
                        <p class="mt-1 text-[13px] text-muted-foreground">Click anywhere on the map or drag the red marker to refine the GPS pin.</p>
                    </div>

                    <input id="create-lat" type="hidden" name="latitude" value="{{ $defaultLat }}" />
                    <input id="create-lng" type="hidden" name="longitude" value="{{ $defaultLng }}" />

                    <x-geo.map
                        id="create-map"
                        :latitude="(float) $defaultLat"
                        :longitude="(float) $defaultLng"
                        :zoom="14"
                        height="h-[360px]"
                        :selectable="true"
                        :pinLatitude="(float) $defaultLat"
                        :pinLongitude="(float) $defaultLng"
                        latInput="#create-lat"
                        lngInput="#create-lng"
                        coordsOutput="#create-coords-text"
                        coordsWrap="#create-coords-wrap"
                        :showCoordinatesBadge="true"
                        :showBarangays="true"
                        caption="Click map to place pin · Drag pin to adjust"
                    />

                    <div id="create-coords-wrap" class="mt-3 flex items-center justify-between rounded-md border border-border bg-muted/30 px-3 py-2 text-xs">
                        <span class="font-medium text-muted-foreground">Selected GPS pin</span>
                        <span id="create-coords-text" class="font-mono font-semibold tabular-nums text-foreground">
                            {{ number_format((float) $defaultLat, 6) }}° N, {{ number_format((float) $defaultLng, 6) }}° E
                        </span>
                    </div>

                    @if ($errors->has('latitude') || $errors->has('longitude'))
                        <p class="mt-2 text-xs text-destructive">Please place a valid pin inside the Municipality of Loon.</p>
                    @endif
                </section>

                <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                    <a
                        href="{{ route('citizen.complaints.index') }}"
                        class="inline-flex h-10 items-center justify-center rounded-md border border-input bg-card px-4 text-sm font-medium text-foreground shadow-xs hover:bg-muted"
                    >
                        Cancel
                    </a>
                    <button
                        type="submit"
                        class="inline-flex h-10 cursor-pointer items-center justify-center gap-2 rounded-md bg-primary px-5 text-sm font-medium text-primary-foreground shadow-xs transition-colors hover:bg-primary/90"
                    >
                        <x-geo.icon name="send" class="size-4" />
                        <span>Submit municipal report</span>
                    </button>
                </div>
            </div>
        </form>
    </div>
</x-layouts.app>
