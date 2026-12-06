@php
    $breadcrumbs = [
        ['title' => 'Dashboard', 'href' => route('admin.dashboard')],
        ['title' => 'Barangays', 'href' => route('admin.barangays')],
    ];

    $availableSectors = ! empty($sectorsList)
        ? $sectorsList
        : ['Poblacion', 'Mainland North', 'Mainland South', 'Upland / Interior', 'Island'];
@endphp

<x-layouts.app title="Barangays" :breadcrumbs="$breadcrumbs">
    <div class="space-y-6">
        <x-geo.page-header
            title="Barangay registry"
            description="Official Philippine Statistics Authority (PSA) administrative divisions and land area records for Loon, Bohol."
        >
            <x-slot:actions>
                <div class="flex flex-wrap items-center gap-2">
                    <form method="POST" action="{{ route('admin.barangays.sync') }}">
                        @csrf
                        <button
                            type="submit"
                            class="inline-flex h-9 cursor-pointer items-center gap-2 rounded-md border border-input bg-card px-3.5 text-sm font-medium text-foreground shadow-xs transition-colors hover:bg-muted"
                        >
                            <x-geo.icon name="refresh-cw" class="size-4" />
                            <span>Sync PSA GeoJSON</span>
                        </button>
                    </form>
                    <button
                        type="button"
                        data-create-barangay
                        data-store-url="{{ route('admin.barangays.store') }}"
                        class="inline-flex h-9 cursor-pointer items-center gap-2 rounded-md bg-primary px-4 text-sm font-medium text-primary-foreground shadow-xs transition-colors hover:bg-primary/90"
                    >
                        <x-geo.icon name="plus" class="size-4" />
                        <span>Add barangay</span>
                    </button>
                </div>
            </x-slot:actions>
        </x-geo.page-header>

        <div class="grid gap-4 sm:grid-cols-3">
            <x-geo.stat-card label="Registered barangays" :value="number_format($totalBarangays ?? 0)" hint="Official Loon divisions" icon="map-pin" />
            <x-geo.stat-card label="Municipal land area" :value="number_format($totalLandArea ?? 0, 2) . ' km²'" hint="Computed from polygon boundaries" icon="layers" />
            <x-geo.stat-card label="Mapped reports" :value="number_format($totalReports ?? 0)" hint="Complaints linked by barangay" icon="file-text" />
        </div>

        <section class="rounded-lg border border-border bg-card text-card-foreground shadow-[0_1px_2px_rgba(15,45,74,0.04)]">
            <div class="px-5 py-4">
                <h2 class="font-display text-base font-semibold tracking-[-0.015em] text-foreground">Administrative table</h2>
                <p class="mt-1 text-[13px] text-muted-foreground">PSGC codes, centroids, and complaint volume per barangay.</p>
            </div>

            <div class="space-y-4 px-5 pb-5">
                <form method="GET" action="{{ route('admin.barangays') }}" class="flex flex-col gap-2.5 sm:flex-row sm:items-center">
                    <div class="relative flex-1 sm:max-w-xs">
                        <x-geo.icon name="search" class="pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2 text-muted-foreground" />
                        <input
                            type="search"
                            name="search"
                            value="{{ $filters['search'] ?? '' }}"
                            placeholder="Search barangay name or PSGC"
                            class="flex h-9 w-full rounded-md border border-input bg-card py-1.5 pr-3 pl-9 text-sm text-foreground shadow-xs placeholder:text-muted-foreground/80 focus-visible:border-primary focus-visible:ring-2 focus-visible:ring-primary/25 focus-visible:outline-none"
                        />
                    </div>
                    <select
                        name="sector"
                        aria-label="Filter by sector"
                        onchange="this.form.submit()"
                        class="flex h-9 w-full rounded-md border border-input bg-card px-3 py-1.5 text-sm text-foreground shadow-xs focus-visible:border-primary focus-visible:ring-2 focus-visible:ring-primary/25 focus-visible:outline-none sm:w-48"
                    >
                        <option value="all" @selected(($filters['sector'] ?? 'all') === 'all')>All sectors</option>
                        @foreach ($availableSectors as $sector)
                            <option value="{{ $sector }}" @selected(($filters['sector'] ?? 'all') === $sector)>{{ $sector }}</option>
                        @endforeach
                    </select>
                    <button
                        type="submit"
                        class="inline-flex h-9 cursor-pointer items-center justify-center rounded-md border border-input bg-card px-3.5 text-sm font-medium text-foreground shadow-xs hover:bg-muted"
                    >
                        Filter
                    </button>
                    @if (($filters['search'] ?? '') !== '' || ($filters['sector'] ?? 'all') !== 'all')
                        <a
                            href="{{ route('admin.barangays') }}"
                            class="inline-flex h-9 items-center justify-center rounded-md px-2.5 text-sm font-medium text-muted-foreground hover:bg-muted hover:text-foreground"
                        >
                            Reset
                        </a>
                    @endif
                </form>

                @if (empty($barangaysList))
                    <x-geo.empty-state
                        icon="map-pin"
                        title="No matching barangays"
                        description="Adjust your search query or run Sync PSA GeoJSON to populate Loon's 67 official barangays."
                    />
                @else
                    <div class="overflow-x-auto rounded-md border border-border">
                        <table class="w-full text-left text-sm">
                            <thead class="border-b border-border bg-muted/40 text-xs font-medium text-muted-foreground">
                                <tr>
                                    <th class="px-4 py-2.5">Barangay</th>
                                    <th class="px-4 py-2.5">Sector</th>
                                    <th class="hidden px-4 py-2.5 md:table-cell">PSGC code</th>
                                    <th class="hidden px-4 py-2.5 text-right sm:table-cell">Area (km²)</th>
                                    <th class="px-4 py-2.5 text-right">Reports</th>
                                    <th class="px-4 py-2.5 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-border/70">
                                @foreach ($barangaysList as $brgy)
                                    <tr class="transition-colors hover:bg-muted/30">
                                        <td class="px-4 py-3 font-medium text-foreground">{{ $brgy['name'] }}</td>
                                        <td class="px-4 py-3">
                                            <span class="inline-flex items-center rounded-md border border-border bg-muted/40 px-2 py-0.5 text-xs font-medium text-foreground">
                                                {{ $brgy['district'] }}
                                            </span>
                                        </td>
                                        <td class="hidden px-4 py-3 font-mono text-xs tabular-nums text-muted-foreground md:table-cell">
                                            {{ $brgy['psgcCode'] ?: '—' }}
                                        </td>
                                        <td class="hidden px-4 py-3 text-right tabular-nums text-muted-foreground sm:table-cell">
                                            {{ $brgy['areaSqKm'] !== null ? number_format((float) $brgy['areaSqKm'], 2) : '—' }}
                                        </td>
                                        <td class="px-4 py-3 text-right font-medium tabular-nums text-foreground">
                                            {{ number_format($brgy['complaintCount']) }}
                                        </td>
                                        <td class="px-4 py-3 text-right">
                                            <div class="inline-flex items-center justify-end gap-1">
                                                <button
                                                    type="button"
                                                    data-edit-barangay
                                                    data-update-url="{{ route('admin.barangays.update', $brgy['id']) }}"
                                                    data-name="{{ $brgy['name'] }}"
                                                    data-district="{{ $brgy['district'] }}"
                                                    aria-label="Edit {{ $brgy['name'] }}"
                                                    class="inline-flex size-8 cursor-pointer items-center justify-center rounded-md text-muted-foreground transition-colors hover:bg-muted hover:text-foreground"
                                                >
                                                    <x-geo.icon name="pencil" class="size-4" />
                                                </button>
                                                <button
                                                    type="button"
                                                    data-delete-barangay
                                                    data-delete-url="{{ route('admin.barangays.destroy', $brgy['id']) }}"
                                                    data-name="{{ $brgy['name'] }}"
                                                    aria-label="Delete {{ $brgy['name'] }}"
                                                    class="inline-flex size-8 cursor-pointer items-center justify-center rounded-md text-destructive transition-colors hover:bg-destructive/10"
                                                >
                                                    <x-geo.icon name="trash-2" class="size-4" />
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <x-geo.pagination :paginator="$paginator" />
                @endif
            </div>
        </section>
    </div>

    {{-- Create / Edit Barangay Modal --}}
    <dialog
        id="barangay-modal"
        class="m-auto w-[calc(100%-2rem)] max-w-md rounded-xl border border-border bg-card p-6 text-card-foreground shadow-xl backdrop:bg-black/55"
    >
        <div class="flex items-start justify-between gap-4">
            <div>
                <h2 data-modal-title class="font-display text-lg font-semibold text-foreground">Add barangay</h2>
                <p data-modal-desc class="mt-1 text-sm text-muted-foreground">Register a barangay in the Municipality of Loon, Bohol.</p>
            </div>
            <button type="button" data-modal-close aria-label="Close dialog" class="inline-flex size-8 cursor-pointer items-center justify-center rounded-md text-muted-foreground hover:bg-muted hover:text-foreground">
                <x-geo.icon name="x" class="size-4" />
            </button>
        </div>

        <form method="POST" action="{{ route('admin.barangays.store') }}" class="mt-5 space-y-4">
            @csrf
            <input type="hidden" name="_method" value="POST" data-method-input />

            <div class="space-y-1.5">
                <label for="brgy-name" class="text-sm font-medium text-foreground">Barangay name</label>
                <input
                    id="brgy-name"
                    type="text"
                    name="name"
                    required
                    placeholder="e.g., Moto Sur (Pob.)"
                    class="flex h-9 w-full rounded-md border border-input bg-card px-3 py-1.5 text-sm text-foreground shadow-xs focus-visible:border-primary focus-visible:ring-2 focus-visible:ring-primary/25 focus-visible:outline-none"
                />
            </div>

            <div class="space-y-1.5">
                <label for="brgy-sector" class="text-sm font-medium text-foreground">Geographic sector</label>
                <select
                    id="brgy-sector"
                    name="district"
                    class="flex h-9 w-full rounded-md border border-input bg-card px-3 py-1.5 text-sm text-foreground shadow-xs focus-visible:border-primary focus-visible:ring-2 focus-visible:ring-primary/25 focus-visible:outline-none"
                >
                    @foreach ($availableSectors as $sector)
                        <option value="{{ $sector }}">{{ $sector }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button" data-modal-close class="inline-flex h-9 cursor-pointer items-center rounded-md border border-input bg-card px-4 text-sm font-medium text-foreground hover:bg-muted">
                    Cancel
                </button>
                <button type="submit" data-modal-submit class="inline-flex h-9 cursor-pointer items-center rounded-md bg-primary px-4 text-sm font-medium text-primary-foreground hover:bg-primary/90">
                    Add barangay
                </button>
            </div>
        </form>
    </dialog>

    {{-- Delete Barangay Modal --}}
    <dialog
        id="delete-barangay-modal"
        class="m-auto w-[calc(100%-2rem)] max-w-md rounded-xl border border-border bg-card p-6 text-card-foreground shadow-xl backdrop:bg-black/55"
    >
        <h2 class="font-display text-lg font-semibold text-foreground">Remove barangay</h2>
        <p class="mt-2 text-sm text-muted-foreground">
            Remove <strong data-delete-name class="text-foreground">this barangay</strong> from the municipal directory?
        </p>

        <form method="POST" action="" class="mt-5 flex justify-end gap-2">
            @csrf
            @method('DELETE')
            <button type="button" data-modal-close class="inline-flex h-9 cursor-pointer items-center rounded-md border border-input bg-card px-4 text-sm font-medium text-foreground hover:bg-muted">
                Cancel
            </button>
            <button type="submit" class="inline-flex h-9 cursor-pointer items-center rounded-md bg-destructive px-4 text-sm font-medium text-destructive-foreground hover:bg-destructive/90">
                Remove barangay
            </button>
        </form>
    </dialog>
</x-layouts.app>
