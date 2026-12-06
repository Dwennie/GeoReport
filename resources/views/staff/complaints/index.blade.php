@php
    $breadcrumbs = [
        ['title' => 'Dashboard', 'href' => route('staff.dashboard')],
        ['title' => 'My assignments', 'href' => route('staff.complaints.index')],
    ];

    $summary = sprintf(
        '%s total · %s newly assigned · %s in progress · %s resolved',
        number_format($counts['total'] ?? 0),
        number_format($counts['assigned'] ?? 0),
        number_format($counts['inProgress'] ?? 0),
        number_format($counts['resolved'] ?? 0)
    );
@endphp

<x-layouts.app title="My assignments" :breadcrumbs="$breadcrumbs">
    <div class="space-y-6">
        <x-geo.page-header
            title="Assigned complaints"
            description="Manage field dispatch inspections, log notes, and submit resolution proof for cases assigned to you."
        />

        <section class="rounded-lg border border-border bg-card text-card-foreground shadow-[0_1px_2px_rgba(15,45,74,0.04)]">
            <div class="px-5 py-4">
                <h2 class="font-display text-base font-semibold tracking-[-0.015em] text-foreground">Dispatch queue</h2>
                <p class="mt-1 text-[13px] tabular-nums text-muted-foreground">{{ $summary }}</p>
            </div>

            <div class="space-y-4 px-5 pb-5">
                <form method="GET" action="{{ route('staff.complaints.index') }}" class="flex flex-col gap-2.5 sm:flex-row sm:items-center">
                    <div class="relative flex-1 sm:max-w-xs">
                        <x-geo.icon name="search" class="pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2 text-muted-foreground" />
                        <input
                            type="search"
                            name="search"
                            value="{{ $filters['search'] ?? '' }}"
                            placeholder="Search title, ref, or barangay"
                            class="flex h-9 w-full rounded-md border border-input bg-card py-1.5 pr-3 pl-9 text-sm text-foreground shadow-xs placeholder:text-muted-foreground/80 focus-visible:border-primary focus-visible:ring-2 focus-visible:ring-primary/25 focus-visible:outline-none"
                        />
                    </div>

                    <select
                        name="status"
                        aria-label="Filter by status"
                        onchange="this.form.submit()"
                        class="flex h-9 w-full rounded-md border border-input bg-card px-3 py-1.5 text-sm text-foreground shadow-xs focus-visible:border-primary focus-visible:ring-2 focus-visible:ring-primary/25 focus-visible:outline-none sm:w-48"
                    >
                        <option value="all" @selected(($filters['status'] ?? 'all') === 'all')>All statuses</option>
                        <option value="assigned" @selected(($filters['status'] ?? 'all') === 'assigned')>Assigned</option>
                        <option value="in_progress" @selected(($filters['status'] ?? 'all') === 'in_progress')>In progress</option>
                        <option value="resolved" @selected(($filters['status'] ?? 'all') === 'resolved')>Resolved</option>
                        <option value="closed" @selected(($filters['status'] ?? 'all') === 'closed')>Closed</option>
                    </select>

                    <button
                        type="submit"
                        class="inline-flex h-9 cursor-pointer items-center justify-center rounded-md border border-input bg-card px-3.5 text-sm font-medium text-foreground shadow-xs hover:bg-muted"
                    >
                        Filter
                    </button>

                    @if (($filters['search'] ?? '') !== '' || ($filters['status'] ?? 'all') !== 'all')
                        <a
                            href="{{ route('staff.complaints.index') }}"
                            class="inline-flex h-9 items-center justify-center rounded-md px-2.5 text-sm font-medium text-muted-foreground hover:bg-muted hover:text-foreground"
                        >
                            Reset
                        </a>
                    @endif
                </form>

                <x-geo.complaint-table
                    :complaints="$assignedComplaintsList ?? []"
                    linkPrefix="/staff/complaints"
                    emptyTitle="No matching assignments"
                    emptyDescription="Adjust your search filter or wait for new administrator dispatches."
                />

                @isset($paginator)
                    <x-geo.pagination :paginator="$paginator" />
                @endisset
            </div>
        </section>
    </div>
</x-layouts.app>
