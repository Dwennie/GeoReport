@php
    use App\Support\GeoUi;

    $breadcrumbs = [
        ['title' => 'Dashboard', 'href' => route('admin.dashboard')],
        ['title' => 'All reports', 'href' => route('admin.complaints.index')],
    ];

    $summary = sprintf(
        '%s reports in registry · %s awaiting review · %s in the field · %s resolved',
        number_format($counts['total'] ?? 0),
        number_format($counts['pending'] ?? 0),
        number_format($counts['inField'] ?? 0),
        number_format($counts['resolved'] ?? 0)
    );
@endphp

<x-layouts.app title="All reports" :breadcrumbs="$breadcrumbs">
    <div class="space-y-6">
        <x-geo.page-header
            title="All reports"
            description="Every complaint filed across the municipality. Review valid reports, assign staff, and keep the resolution workflow moving."
        />

        <section
            data-bulk-root
            class="rounded-lg border border-border bg-card text-card-foreground shadow-[0_1px_2px_rgba(15,45,74,0.04)]"
        >
            <div class="px-5 py-4">
                <h2 class="font-display text-base font-semibold tracking-[-0.015em] text-foreground">Report registry</h2>
                <p class="mt-1 text-[13px] text-muted-foreground tabular-nums">{{ $summary }}</p>
            </div>

            <div class="space-y-4 px-5 pb-5">
                {{-- Filter Bar --}}
                <form method="GET" action="{{ route('admin.complaints.index') }}" class="flex flex-col gap-2.5 xl:flex-row xl:items-center">
                    <div class="relative w-full xl:w-72 xl:shrink-0">
                        <x-geo.icon name="search" class="pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2 text-muted-foreground" />
                        <input
                            type="search"
                            name="search"
                            value="{{ $filters['search'] ?? '' }}"
                            placeholder="Search title, ref, or barangay"
                            class="flex h-9 w-full rounded-md border border-input bg-card py-1.5 pr-3 pl-9 text-sm text-foreground shadow-xs transition-[border-color,box-shadow] duration-150 placeholder:text-muted-foreground/80 focus-visible:border-primary focus-visible:ring-2 focus-visible:ring-primary/25 focus-visible:outline-none"
                        />
                    </div>

                    <div class="grid grid-cols-2 gap-2 sm:grid-cols-4 xl:flex xl:flex-1 xl:flex-wrap">
                        <select
                            name="status"
                            aria-label="Filter by status"
                            onchange="this.form.submit()"
                            class="flex h-9 w-full rounded-md border border-input bg-card px-3 py-1.5 text-sm text-foreground shadow-xs focus-visible:border-primary focus-visible:ring-2 focus-visible:ring-primary/25 focus-visible:outline-none xl:w-40"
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
                            class="flex h-9 w-full rounded-md border border-input bg-card px-3 py-1.5 text-sm text-foreground shadow-xs focus-visible:border-primary focus-visible:ring-2 focus-visible:ring-primary/25 focus-visible:outline-none xl:w-44"
                        >
                            <option value="all" @selected(($filters['category'] ?? 'all') === 'all')>All categories</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}" @selected((string) ($filters['category'] ?? 'all') === (string) $cat->id)>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>

                        <select
                            name="barangay"
                            aria-label="Filter by barangay"
                            onchange="this.form.submit()"
                            class="flex h-9 w-full rounded-md border border-input bg-card px-3 py-1.5 text-sm text-foreground shadow-xs focus-visible:border-primary focus-visible:ring-2 focus-visible:ring-primary/25 focus-visible:outline-none xl:w-44"
                        >
                            <option value="all" @selected(($filters['barangay'] ?? 'all') === 'all')>All barangays</option>
                            @foreach ($barangays as $brgyName)
                                <option value="{{ $brgyName }}" @selected(($filters['barangay'] ?? 'all') === $brgyName)>
                                    {{ $brgyName }}
                                </option>
                            @endforeach
                        </select>

                        <select
                            name="priority"
                            aria-label="Filter by priority"
                            onchange="this.form.submit()"
                            class="flex h-9 w-full rounded-md border border-input bg-card px-3 py-1.5 text-sm text-foreground shadow-xs focus-visible:border-primary focus-visible:ring-2 focus-visible:ring-primary/25 focus-visible:outline-none xl:w-40"
                        >
                            <option value="all" @selected(($filters['priority'] ?? 'all') === 'all')>All priorities</option>
                            @foreach (GeoUi::allPriorityMeta() as $pKey => $pMeta)
                                <option value="{{ $pKey }}" @selected(($filters['priority'] ?? 'all') === $pKey)>
                                    {{ $pMeta['label'] }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </form>

                {{-- Bulk Selection Bar --}}
                <div
                    data-bulk-bar
                    class="hidden flex-wrap items-center gap-3 rounded-lg border border-border bg-muted/40 px-3.5 py-2.5"
                >
                    <p class="text-sm font-medium text-foreground">
                        <span data-bulk-count>0</span> selected
                    </p>
                    <form method="POST" action="{{ route('admin.complaints.bulk-status') }}" data-bulk-form class="hidden">
                        @csrf
                        <input type="hidden" name="action" value="" data-bulk-action-input />
                        <div data-bulk-ids></div>
                    </form>
                    <div class="ml-auto flex items-center gap-2">
                        <button
                            type="button"
                            data-modal-open="bulk-approve-modal"
                            class="inline-flex h-8 cursor-pointer items-center gap-1.5 rounded-md border border-input bg-card px-3 text-sm font-medium text-foreground shadow-xs hover:bg-muted"
                        >
                            <x-geo.icon name="check" class="size-4" />
                            <span>Approve</span>
                        </button>
                        <button
                            type="button"
                            data-modal-open="bulk-reject-modal"
                            class="inline-flex h-8 cursor-pointer items-center gap-1.5 rounded-md border border-input bg-card px-3 text-sm font-medium text-destructive shadow-xs hover:bg-muted"
                        >
                            <x-geo.icon name="x" class="size-4" />
                            <span>Reject</span>
                        </button>
                        <button
                            type="button"
                            data-bulk-clear
                            class="inline-flex h-8 cursor-pointer items-center rounded-md px-3 text-sm font-medium text-muted-foreground hover:bg-muted hover:text-foreground"
                        >
                            Clear
                        </button>
                    </div>
                </div>

                <x-geo.complaint-table
                    :complaints="$complaintsList"
                    linkPrefix="/admin/complaints"
                    :showReporter="true"
                    :showAssignee="true"
                    :selectable="true"
                    emptyTitle="No reports match these filters"
                    emptyDescription="Adjust your filters or clear the search to view records."
                />

                <x-geo.pagination :paginator="$paginator" />
            </div>

            {{-- Bulk Approve Dialog --}}
            <dialog id="bulk-approve-modal" class="m-auto w-full max-w-md rounded-lg border border-border bg-card p-6 text-card-foreground shadow-lg backdrop:bg-slate-950/70">
                <div class="space-y-2">
                    <h3 class="font-display text-lg font-semibold leading-none tracking-tight">
                        Approve <span data-bulk-confirm-count>0</span> reports?
                    </h3>
                    <p class="text-sm text-muted-foreground">
                        Approved reports become public on the community map and move to the assignment queue.
                    </p>
                </div>
                <div class="mt-6 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                    <button type="button" data-modal-close class="inline-flex h-9 cursor-pointer items-center justify-center rounded-md border border-input bg-card px-4 text-sm font-medium hover:bg-muted">
                        Cancel
                    </button>
                    <button type="button" data-bulk-submit="approve" class="inline-flex h-9 cursor-pointer items-center justify-center rounded-md bg-primary px-4 text-sm font-medium text-primary-foreground hover:bg-[#18426B]">
                        Approve reports
                    </button>
                </div>
            </dialog>

            {{-- Bulk Reject Dialog --}}
            <dialog id="bulk-reject-modal" class="m-auto w-full max-w-md rounded-lg border border-border bg-card p-6 text-card-foreground shadow-lg backdrop:bg-slate-950/70">
                <div class="space-y-2">
                    <h3 class="font-display text-lg font-semibold leading-none tracking-tight">
                        Reject <span data-bulk-confirm-count>0</span> reports?
                    </h3>
                    <p class="text-sm text-muted-foreground">
                        Rejected reports are hidden from the community map. The reporter is notified with the reason.
                    </p>
                </div>
                <div class="mt-6 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                    <button type="button" data-modal-close class="inline-flex h-9 cursor-pointer items-center justify-center rounded-md border border-input bg-card px-4 text-sm font-medium hover:bg-muted">
                        Cancel
                    </button>
                    <button type="button" data-bulk-submit="reject" class="inline-flex h-9 cursor-pointer items-center justify-center rounded-md bg-destructive px-4 text-sm font-medium text-white hover:bg-destructive/90">
                        Reject reports
                    </button>
                </div>
            </dialog>
        </section>
    </div>
</x-layouts.app>
