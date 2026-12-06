@php
    $breadcrumbs = [
        ['title' => 'Dashboard', 'href' => route('staff.dashboard')],
    ];

    $openQueue = collect($assignedComplaintsList ?? [])
        ->filter(fn ($c) => in_array($c['status'], ['assigned', 'in_progress'], true))
        ->take(6)
        ->values()
        ->all();
@endphp

<x-layouts.app title="Staff Dashboard" :breadcrumbs="$breadcrumbs">
    <div class="space-y-6">
        <x-geo.page-header
            title="Field operations dashboard"
            description="Review your assigned dispatch queue, update investigation statuses, and upload resolution evidence."
        >
            <x-slot:actions>
                <a
                    href="{{ route('staff.map') }}"
                    class="inline-flex h-9 items-center gap-2 rounded-md border border-input bg-card px-4 text-sm font-medium text-foreground shadow-xs hover:bg-muted"
                >
                    <x-geo.icon name="map" class="size-4" />
                    <span>Open route map</span>
                </a>
            </x-slot:actions>
        </x-geo.page-header>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <x-geo.stat-card
                label="Total assigned"
                :value="number_format($staffStats['total'] ?? 0)"
                hint="All cases routed to you"
                icon="clipboard-list"
            />
            <x-geo.stat-card
                label="New assignments"
                :value="number_format($staffStats['newAssignments'] ?? 0)"
                hint="Waiting to begin inspection"
                icon="alert-circle"
                :accent="($staffStats['newAssignments'] ?? 0) > 0 ? 'text-amber-700 dark:text-amber-300' : null"
            />
            <x-geo.stat-card
                label="In progress"
                :value="number_format($staffStats['inProgress'] ?? 0)"
                hint="Active field investigations"
                icon="wrench"
            />
            <x-geo.stat-card
                label="Urgent priority"
                :value="number_format($staffStats['urgent'] ?? 0)"
                hint="Immediate safety attention"
                icon="alert-triangle"
                :accent="($staffStats['urgent'] ?? 0) > 0 ? 'text-destructive' : null"
            />
        </div>

        <section class="rounded-lg border border-border bg-card text-card-foreground shadow-[0_1px_2px_rgba(15,45,74,0.04)]">
            <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-4">
                <div>
                    <h2 class="font-display text-base font-semibold tracking-[-0.015em] text-foreground">Active field queue</h2>
                    <p class="mt-1 text-[13px] text-muted-foreground">Cases awaiting field inspection or resolution evidence.</p>
                </div>
                <a
                    href="{{ route('staff.complaints.index') }}"
                    class="inline-flex h-8 items-center gap-1.5 rounded-md border border-input bg-card px-3 text-sm font-medium text-foreground shadow-xs hover:bg-muted"
                >
                    <span>All assignments</span>
                    <x-geo.icon name="arrow-right" class="size-3.5" />
                </a>
            </div>
            <div class="px-5 pb-5">
                <x-geo.complaint-table
                    :complaints="$openQueue"
                    linkPrefix="/staff/complaints"
                    emptyTitle="Active queue clear"
                    emptyDescription="All assigned field tasks have been completed. Check completed history for past work."
                />
            </div>
        </section>
    </div>
</x-layouts.app>
