@php
    use App\Support\GeoUi;

    $breadcrumbs = [
        ['title' => 'Dashboard', 'href' => route('citizen.dashboard')],
        ['title' => 'My reports', 'href' => route('citizen.complaints.index')],
    ];

    $summary = sprintf(
        '%s total · %s pending · %s in progress · %s resolved',
        number_format($counts['total'] ?? 0),
        number_format($counts['pending'] ?? 0),
        number_format($counts['inProgress'] ?? 0),
        number_format($counts['resolved'] ?? 0)
    );
@endphp

<x-layouts.app title="My reports" :breadcrumbs="$breadcrumbs">
    <div class="space-y-6">
        <x-geo.page-header
            title="My reports"
            description="Track all municipal service complaints you have filed and review updates from assigned field staff."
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

        <section class="rounded-lg border border-border bg-card text-card-foreground shadow-[0_1px_2px_rgba(15,45,74,0.04)]">
            <div class="px-5 py-4">
                <h2 class="font-display text-base font-semibold tracking-[-0.015em] text-foreground">Your submissions</h2>
                <p class="mt-1 text-[13px] tabular-nums text-muted-foreground">{{ $summary }}</p>
            </div>

            <div class="space-y-4 px-5 pb-5">
                <form method="GET" action="{{ route('citizen.complaints.index') }}" class="flex flex-col gap-2.5 lg:flex-row lg:items-center">
                    <div class="relative flex-1 lg:max-w-xs">
                        <x-geo.icon name="search" class="pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2 text-muted-foreground" />
                        <input
                            type="search"
                            name="search"
                            value="{{ $filters['search'] ?? '' }}"
                            placeholder="Search title, ref, or barangay"
                            class="flex h-9 w-full rounded-md border border-input bg-card py-1.5 pr-3 pl-9 text-sm text-foreground shadow-xs placeholder:text-muted-foreground/80 focus-visible:border-primary focus-visible:ring-2 focus-visible:ring-primary/25 focus-visible:outline-none"
                        />
                    </div>

                    <div class="grid grid-cols-2 gap-2 sm:flex sm:items-center">
                        <select
                            name="status"
                            aria-label="Filter by status"
                            onchange="this.form.submit()"
                            class="flex h-9 w-full rounded-md border border-input bg-card px-3 py-1.5 text-sm text-foreground shadow-xs focus-visible:border-primary focus-visible:ring-2 focus-visible:ring-primary/25 focus-visible:outline-none sm:w-44"
                        >
                            <option value="all" @selected(($filters['status'] ?? 'all') === 'all')>All statuses</option>
                            @foreach (GeoUi::complaintStatuses() as $statusKey)
                                <option value="{{ $statusKey }}" @selected(($filters['status'] ?? 'all') === $statusKey)>
                                    {{ GeoUi::statusMeta($statusKey)['label'] }}
                                </option>
                            @endforeach
                        </select>

                        <select
                            name="category"
                            aria-label="Filter by category"
                            onchange="this.form.submit()"
                            class="flex h-9 w-full rounded-md border border-input bg-card px-3 py-1.5 text-sm text-foreground shadow-xs focus-visible:border-primary focus-visible:ring-2 focus-visible:ring-primary/25 focus-visible:outline-none sm:w-48"
                        >
                            <option value="all" @selected(($filters['category'] ?? 'all') === 'all')>All categories</option>
                            @foreach ($categories ?? [] as $cat)
                                <option value="{{ $cat->id }}" @selected((string) ($filters['category'] ?? 'all') === (string) $cat->id)>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>

                        <button
                            type="submit"
                            class="inline-flex h-9 cursor-pointer items-center justify-center rounded-md border border-input bg-card px-3.5 text-sm font-medium text-foreground shadow-xs hover:bg-muted"
                        >
                            Filter
                        </button>

                        @if (($filters['search'] ?? '') !== '' || ($filters['status'] ?? 'all') !== 'all' || ($filters['category'] ?? 'all') !== 'all')
                            <a
                                href="{{ route('citizen.complaints.index') }}"
                                class="inline-flex h-9 items-center justify-center rounded-md px-2.5 text-sm font-medium text-muted-foreground hover:bg-muted hover:text-foreground"
                            >
                                Reset
                            </a>
                        @endif
                    </div>
                </form>

                <x-geo.complaint-table
                    :complaints="$complaintsList ?? []"
                    linkPrefix="/citizen/complaints"
                    emptyTitle="No reports match your filters"
                    emptyDescription="Try clearing your search filters or file a new service report."
                />

                @isset($paginator)
                    <x-geo.pagination :paginator="$paginator" />
                @endisset
            </div>
        </section>
    </div>
</x-layouts.app>
