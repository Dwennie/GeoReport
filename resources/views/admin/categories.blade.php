@php
    $breadcrumbs = [
        ['title' => 'Dashboard', 'href' => route('admin.dashboard')],
        ['title' => 'Issue categories', 'href' => route('admin.categories')],
    ];

    $colorSwatches = [
        '#F59E0B',
        '#3B82F6',
        '#10B981',
        '#8B5CF6',
        '#EF4444',
        '#F97316',
        '#64748B',
        '#0EA5E9',
        '#EC4899',
        '#6366F1',
    ];
@endphp

<x-layouts.app title="Issue categories" :breadcrumbs="$breadcrumbs">
    <div class="space-y-6">
        <x-geo.page-header
            title="Issue categories"
            description="Configure public service complaint categories, GIS pin markers, and availability across citizen submission forms."
        >
            <x-slot:actions>
                <div class="flex flex-wrap items-center gap-2">
                    <form method="POST" action="{{ route('admin.categories.seed') }}">
                        @csrf
                        <button
                            type="submit"
                            class="inline-flex h-9 cursor-pointer items-center gap-2 rounded-md border border-input bg-card px-3.5 text-sm font-medium text-foreground shadow-xs transition-colors hover:bg-muted"
                        >
                            <x-geo.icon name="refresh-cw" class="size-4" />
                            <span>Seed defaults</span>
                        </button>
                    </form>
                    <button
                        type="button"
                        data-create-category
                        data-store-url="{{ route('admin.categories.store') }}"
                        class="inline-flex h-9 cursor-pointer items-center gap-2 rounded-md bg-primary px-4 text-sm font-medium text-primary-foreground shadow-xs transition-colors hover:bg-primary/90"
                    >
                        <x-geo.icon name="plus" class="size-4" />
                        <span>Add category</span>
                    </button>
                </div>
            </x-slot:actions>
        </x-geo.page-header>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <x-geo.stat-card label="Total categories" :value="number_format($totalCount ?? 0)" hint="Configured issue types" icon="tags" />
            <x-geo.stat-card label="Active categories" :value="number_format($activeCount ?? 0)" hint="Visible in report forms" icon="shield-check" accent="text-emerald-700 dark:text-emerald-300" />
            <x-geo.stat-card label="Inactive categories" :value="number_format($inactiveCount ?? 0)" hint="Hidden from new filings" icon="alert-circle" />
            <x-geo.stat-card label="Categorized reports" :value="number_format($totalReports ?? 0)" hint="Filed across all types" icon="file-text" />
        </div>

        <section class="rounded-lg border border-border bg-card text-card-foreground shadow-[0_1px_2px_rgba(15,45,74,0.04)]">
            <div class="px-5 py-4">
                <h2 class="font-display text-base font-semibold tracking-[-0.015em] text-foreground">Category directory</h2>
                <p class="mt-1 text-[13px] text-muted-foreground">Each category maps citizen reports to GIS marker colors and routing tags.</p>
            </div>

            <div class="space-y-4 px-5 pb-5">
                <form method="GET" action="{{ route('admin.categories') }}" class="flex flex-col gap-2.5 sm:flex-row sm:items-center">
                    <div class="relative flex-1 sm:max-w-xs">
                        <x-geo.icon name="search" class="pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2 text-muted-foreground" />
                        <input
                            type="search"
                            name="search"
                            value="{{ $filters['search'] ?? '' }}"
                            placeholder="Search category name or description"
                            class="flex h-9 w-full rounded-md border border-input bg-card py-1.5 pr-3 pl-9 text-sm text-foreground shadow-xs placeholder:text-muted-foreground/80 focus-visible:border-primary focus-visible:ring-2 focus-visible:ring-primary/25 focus-visible:outline-none"
                        />
                    </div>
                    <select
                        name="status"
                        aria-label="Filter by active status"
                        onchange="this.form.submit()"
                        class="flex h-9 w-full rounded-md border border-input bg-card px-3 py-1.5 text-sm text-foreground shadow-xs focus-visible:border-primary focus-visible:ring-2 focus-visible:ring-primary/25 focus-visible:outline-none sm:w-44"
                    >
                        <option value="all" @selected(($filters['status'] ?? 'all') === 'all')>All statuses</option>
                        <option value="active" @selected(($filters['status'] ?? 'all') === 'active')>Active only</option>
                        <option value="inactive" @selected(($filters['status'] ?? 'all') === 'inactive')>Inactive only</option>
                    </select>
                    <button
                        type="submit"
                        class="inline-flex h-9 cursor-pointer items-center justify-center rounded-md border border-input bg-card px-3.5 text-sm font-medium text-foreground shadow-xs transition-colors hover:bg-muted"
                    >
                        Filter
                    </button>
                    @if (($filters['search'] ?? '') !== '' || ($filters['status'] ?? 'all') !== 'all')
                        <a
                            href="{{ route('admin.categories') }}"
                            class="inline-flex h-9 items-center justify-center rounded-md px-2.5 text-sm font-medium text-muted-foreground hover:bg-muted hover:text-foreground"
                        >
                            Reset
                        </a>
                    @endif
                </form>

                @if (empty($categoriesList))
                    <x-geo.empty-state
                        icon="tags"
                        title="No matching categories"
                        description="Try another filter or click Seed defaults to restore Loon's standard service categories."
                    />
                @else
                    <div class="overflow-x-auto rounded-md border border-border">
                        <table class="w-full text-left text-sm">
                            <thead class="border-b border-border bg-muted/40 text-xs font-medium text-muted-foreground">
                                <tr>
                                    <th class="px-4 py-2.5">Category</th>
                                    <th class="hidden px-4 py-2.5 md:table-cell">Description</th>
                                    <th class="px-4 py-2.5 text-right">Reports</th>
                                    <th class="px-4 py-2.5">Status</th>
                                    <th class="px-4 py-2.5 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-border/70">
                                @foreach ($categoriesList as $cat)
                                    <tr class="transition-colors hover:bg-muted/30">
                                        <td class="px-4 py-3">
                                            <div class="flex items-center gap-2.5">
                                                <span
                                                    class="size-3 shrink-0 rounded-full border border-black/10"
                                                    style="background-color: {{ $cat['color'] }};"
                                                ></span>
                                                <div class="min-w-0">
                                                    <p class="font-medium text-foreground">{{ $cat['name'] }}</p>
                                                    <p class="text-xs text-muted-foreground">{{ $cat['slug'] }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="hidden max-w-md px-4 py-3 text-[13px] text-muted-foreground md:table-cell">
                                            {{ $cat['description'] ?: 'No description provided.' }}
                                        </td>
                                        <td class="px-4 py-3 text-right font-medium tabular-nums text-foreground">
                                            {{ number_format($cat['complaintCount']) }}
                                        </td>
                                        <td class="px-4 py-3">
                                            <form method="POST" action="{{ route('admin.categories.toggle', $cat['id']) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button
                                                    type="submit"
                                                    @class([
                                                        'inline-flex cursor-pointer items-center gap-1.5 rounded-full border px-2.5 py-0.5 text-xs font-medium transition-colors',
                                                        'border-emerald-200 bg-emerald-50 text-emerald-800 hover:bg-emerald-100 dark:border-emerald-800/70 dark:bg-emerald-950/60 dark:text-emerald-200' => $cat['isActive'],
                                                        'border-slate-200 bg-slate-100 text-slate-700 hover:bg-slate-200 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300' => ! $cat['isActive'],
                                                    ])
                                                >
                                                    <span class="size-1.5 rounded-full {{ $cat['isActive'] ? 'bg-emerald-600' : 'bg-slate-500' }}"></span>
                                                    {{ $cat['isActive'] ? 'Active' : 'Inactive' }}
                                                </button>
                                            </form>
                                        </td>
                                        <td class="px-4 py-3 text-right">
                                            <div class="inline-flex items-center justify-end gap-1">
                                                <button
                                                    type="button"
                                                    data-edit-category
                                                    data-update-url="{{ route('admin.categories.update', $cat['id']) }}"
                                                    data-name="{{ $cat['name'] }}"
                                                    data-description="{{ $cat['description'] }}"
                                                    data-color="{{ $cat['color'] }}"
                                                    data-active="{{ $cat['isActive'] ? '1' : '0' }}"
                                                    aria-label="Edit {{ $cat['name'] }}"
                                                    class="inline-flex size-8 cursor-pointer items-center justify-center rounded-md text-muted-foreground transition-colors hover:bg-muted hover:text-foreground"
                                                >
                                                    <x-geo.icon name="pencil" class="size-4" />
                                                </button>
                                                <button
                                                    type="button"
                                                    data-delete-category
                                                    data-delete-url="{{ route('admin.categories.destroy', $cat['id']) }}"
                                                    data-name="{{ $cat['name'] }}"
                                                    aria-label="Delete {{ $cat['name'] }}"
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
                @endif
            </div>
        </section>
    </div>

    {{-- Create / Edit Category Modal --}}
    <dialog
        id="category-modal"
        class="m-auto w-[calc(100%-2rem)] max-w-md rounded-xl border border-border bg-card p-6 text-card-foreground shadow-xl backdrop:bg-black/55"
    >
        <div class="flex items-start justify-between gap-4">
            <div>
                <h2 data-modal-title class="font-display text-lg font-semibold text-foreground">Add category</h2>
                <p class="mt-1 text-sm text-muted-foreground">Configure how this issue appears in citizen forms and GIS overlays.</p>
            </div>
            <button type="button" data-modal-close aria-label="Close dialog" class="inline-flex size-8 cursor-pointer items-center justify-center rounded-md text-muted-foreground hover:bg-muted hover:text-foreground">
                <x-geo.icon name="x" class="size-4" />
            </button>
        </div>

        <form method="POST" action="{{ route('admin.categories.store') }}" class="mt-5 space-y-4">
            @csrf
            <input type="hidden" name="_method" value="POST" data-method-input />

            <div class="space-y-1.5">
                <label for="cat-name" class="text-sm font-medium text-foreground">Category name</label>
                <input
                    id="cat-name"
                    type="text"
                    name="name"
                    required
                    placeholder="e.g., Street Lighting"
                    class="flex h-9 w-full rounded-md border border-input bg-card px-3 py-1.5 text-sm text-foreground shadow-xs focus-visible:border-primary focus-visible:ring-2 focus-visible:ring-primary/25 focus-visible:outline-none"
                />
            </div>

            <div class="space-y-1.5">
                <label for="cat-desc" class="text-sm font-medium text-foreground">Description</label>
                <textarea
                    id="cat-desc"
                    name="description"
                    rows="3"
                    placeholder="Short guidance shown when selecting this category..."
                    class="flex w-full rounded-md border border-input bg-card px-3 py-2 text-sm text-foreground shadow-xs focus-visible:border-primary focus-visible:ring-2 focus-visible:ring-primary/25 focus-visible:outline-none"
                ></textarea>
            </div>

            <div class="space-y-2">
                <span class="block text-sm font-medium text-foreground">Map pin color</span>
                <input id="cat-color" type="hidden" name="color" value="#10B981" />
                <div class="flex flex-wrap gap-2">
                    @foreach ($colorSwatches as $swatch)
                        <button
                            type="button"
                            data-color-swatch="{{ $swatch }}"
                            aria-label="Select color {{ $swatch }}"
                            class="size-7 cursor-pointer rounded-full border-2 border-transparent transition-transform"
                            style="background-color: {{ $swatch }};"
                        ></button>
                    @endforeach
                </div>
            </div>

            <label class="flex cursor-pointer items-center gap-2.5 text-sm text-foreground">
                <input id="cat-active" type="checkbox" name="is_active" value="1" checked class="size-4 rounded border-input accent-primary" />
                <span>Active and selectable by citizens</span>
            </label>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button" data-modal-close class="inline-flex h-9 cursor-pointer items-center rounded-md border border-input bg-card px-4 text-sm font-medium text-foreground hover:bg-muted">
                    Cancel
                </button>
                <button type="submit" data-modal-submit class="inline-flex h-9 cursor-pointer items-center rounded-md bg-primary px-4 text-sm font-medium text-primary-foreground hover:bg-primary/90">
                    Add category
                </button>
            </div>
        </form>
    </dialog>

    {{-- Delete Category Modal --}}
    <dialog
        id="delete-category-modal"
        class="m-auto w-[calc(100%-2rem)] max-w-md rounded-xl border border-border bg-card p-6 text-card-foreground shadow-xl backdrop:bg-black/55"
    >
        <h2 class="font-display text-lg font-semibold text-foreground">Delete category</h2>
        <p class="mt-2 text-sm text-muted-foreground">
            Are you sure you want to remove <strong data-delete-name class="text-foreground">this category</strong>? Categories with existing reports cannot be deleted.
        </p>

        <form method="POST" action="" class="mt-5 flex justify-end gap-2">
            @csrf
            @method('DELETE')
            <button type="button" data-modal-close class="inline-flex h-9 cursor-pointer items-center rounded-md border border-input bg-card px-4 text-sm font-medium text-foreground hover:bg-muted">
                Cancel
            </button>
            <button type="submit" class="inline-flex h-9 cursor-pointer items-center rounded-md bg-destructive px-4 text-sm font-medium text-destructive-foreground hover:bg-destructive/90">
                Delete category
            </button>
        </form>
    </dialog>
</x-layouts.app>
