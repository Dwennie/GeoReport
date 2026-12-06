@php
    $breadcrumbs = [
        ['title' => 'Dashboard', 'href' => route('admin.dashboard')],
        ['title' => 'Staff & assignments', 'href' => route('admin.assignments')],
    ];

    $complaintsByStaff = collect($complaintsList ?? [])->groupBy(fn ($c) => $c['assignedTo']['id'] ?? null);
    $totalStaff = count($staffList ?? []);
    $totalActive = collect($staffList ?? [])->sum('activeAssignments');
    $totalResolved = collect($staffList ?? [])->sum('resolvedCount');
@endphp

<x-layouts.app title="Staff & assignments" :breadcrumbs="$breadcrumbs">
    <div class="space-y-6">
        <x-geo.page-header
            title="Staff & assignments"
            description="Field personnel roster, active caseloads, and direct complaint assignment queue."
        >
            <x-slot:actions>
                <a
                    href="{{ route('admin.users') }}"
                    class="inline-flex h-9 items-center gap-2 rounded-md border border-input bg-card px-4 text-sm font-medium text-foreground shadow-xs transition-colors hover:bg-muted"
                >
                    <x-geo.icon name="users" class="size-4" />
                    <span>Manage accounts</span>
                </a>
            </x-slot:actions>
        </x-geo.page-header>

        <div class="grid gap-4 sm:grid-cols-3">
            <x-geo.stat-card
                label="Field staff"
                :value="number_format($totalStaff)"
                hint="Active personnel in roster"
                icon="hard-hat"
            />
            <x-geo.stat-card
                label="Open caseload"
                :value="number_format($totalActive)"
                hint="Currently assigned or in progress"
                icon="wrench"
            />
            <x-geo.stat-card
                label="Completed cases"
                :value="number_format($totalResolved)"
                hint="Total resolved by current roster"
                icon="shield-check"
            />
        </div>

        @if (empty($staffList))
            <section class="rounded-lg border border-border bg-card p-6 text-card-foreground shadow-[0_1px_2px_rgba(15,45,74,0.04)]">
                <x-geo.empty-state
                    icon="hard-hat"
                    title="No field staff registered yet"
                    description="Promote an account to Staff or create a new Staff user in User accounts to begin assigning cases."
                >
                    <a
                        href="{{ route('admin.users') }}"
                        class="inline-flex h-9 items-center gap-2 rounded-md bg-primary px-4 text-sm font-medium text-primary-foreground shadow-xs transition-colors hover:bg-primary/90"
                    >
                        <span>Go to user accounts</span>
                    </a>
                </x-geo.empty-state>
            </section>
        @else
            <div class="grid gap-4 md:grid-cols-2">
                @foreach ($staffList as $staff)
                    @php
                        $staffCases = $complaintsByStaff->get($staff['id'], collect())
                            ->filter(fn ($c) => in_array($c['status'], ['assigned', 'in_progress'], true))
                            ->take(4);
                    @endphp
                    <section class="flex flex-col justify-between rounded-lg border border-border bg-card p-5 text-card-foreground shadow-[0_1px_2px_rgba(15,45,74,0.04)]">
                        <div>
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <h2 class="font-display truncate text-base font-semibold tracking-[-0.015em] text-foreground">
                                        {{ $staff['name'] }}
                                    </h2>
                                    <p class="mt-0.5 truncate text-[13px] text-muted-foreground">
                                        {{ $staff['email'] }}
                                    </p>
                                </div>
                                <span class="inline-flex items-center rounded-md border border-border bg-muted/50 px-2.5 py-0.5 text-xs font-medium text-foreground">
                                    {{ $staff['department'] }}
                                </span>
                            </div>

                            <div class="mt-4 grid grid-cols-2 gap-3 rounded-md border border-border/80 bg-muted/25 p-3">
                                <div>
                                    <p class="text-xs font-medium text-muted-foreground">Active workload</p>
                                    <p class="mt-0.5 font-display text-xl font-bold tabular-nums text-foreground">
                                        {{ $staff['activeAssignments'] }}
                                    </p>
                                </div>
                                <div>
                                    <p class="text-xs font-medium text-muted-foreground">Resolved total</p>
                                    <p class="mt-0.5 font-display text-xl font-bold tabular-nums text-emerald-700 dark:text-emerald-300">
                                        {{ $staff['resolvedCount'] }}
                                    </p>
                                </div>
                            </div>

                            <div class="mt-4 space-y-2">
                                <p class="text-xs font-medium text-muted-foreground">Current open assignments</p>
                                @if ($staffCases->isEmpty())
                                    <p class="rounded-md border border-dashed border-border px-3 py-2.5 text-[13px] text-muted-foreground">
                                        Available for immediate dispatch. No open cases assigned.
                                    </p>
                                @else
                                    <ul class="space-y-1.5">
                                        @foreach ($staffCases as $case)
                                            <li>
                                                <a
                                                    href="{{ route('admin.complaints.show', $case['id']) }}"
                                                    class="flex items-center justify-between gap-2 rounded-md border border-border/70 px-3 py-2 text-sm transition-colors hover:bg-muted/60"
                                                >
                                                    <div class="min-w-0 flex-1">
                                                        <p class="truncate font-medium text-foreground">{{ $case['title'] }}</p>
                                                        <p class="text-xs text-muted-foreground tabular-nums">
                                                            {{ $case['reference'] }} · {{ $case['barangay'] }}
                                                        </p>
                                                    </div>
                                                    <x-geo.status-badge :status="$case['status']" />
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            </div>
                        </div>

                        <div class="mt-4 flex items-center justify-between border-t border-border pt-3">
                            <a
                                href="{{ route('admin.complaints.index', ['status' => 'approved']) }}"
                                class="inline-flex items-center gap-1.5 text-sm font-medium text-primary hover:underline"
                            >
                                <span>Assign approved report</span>
                                <x-geo.icon name="arrow-right" class="size-3.5" />
                            </a>
                        </div>
                    </section>
                @endforeach
            </div>
        @endif
    </div>
</x-layouts.app>
