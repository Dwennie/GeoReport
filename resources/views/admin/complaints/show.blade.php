@php
    use App\Support\GeoUi;

    $complaint = $complaintData ?? null;
    $breadcrumbs = [
        ['title' => 'Dashboard', 'href' => route('admin.dashboard')],
        ['title' => 'All reports', 'href' => route('admin.complaints.index')],
        ['title' => $complaint ? $complaint['reference'] : 'Details', 'href' => route('admin.complaints.show', $complaintId)],
    ];

    $canDecide = $complaint && in_array($complaint['status'], ['pending', 'approved'], true);
    $canAssign = $complaint && in_array($complaint['status'], ['approved', 'assigned', 'in_progress'], true);
    $canClose = $complaint && $complaint['status'] === 'resolved';

    $liveMarkers = $complaint ? [[
        'id' => $complaint['id'],
        'latitude' => $complaint['latitude'],
        'longitude' => $complaint['longitude'],
        'title' => "{$complaint['reference']} — {$complaint['title']}",
        'description' => "{$complaint['address']}, {$complaint['barangay']}",
        'color' => $complaint['category']['color'] ?? '#0F2D4A',
    ]] : [];
@endphp

<x-layouts.app :title="$complaint ? $complaint['title'] : 'Report not found'" :breadcrumbs="$breadcrumbs">
    <div class="space-y-6">
        <div class="flex items-center gap-3">
            <a
                href="{{ route('admin.complaints.index') }}"
                class="inline-flex h-8 items-center gap-1.5 rounded-md border border-input bg-card px-3 text-sm font-medium text-foreground shadow-xs transition-colors hover:bg-muted"
            >
                <x-geo.icon name="arrow-left" class="size-4" />
                <span>Back to all reports</span>
            </a>
            @if ($complaint)
                <span class="text-[13px] font-semibold tabular-nums text-primary">{{ $complaint['reference'] }}</span>
            @endif
        </div>

        @if (! $complaint)
            <x-geo.empty-state
                title="Report not found"
                description="This report could not be found in the municipal registry."
                icon="file-text"
            >
                <a href="{{ route('admin.complaints.index') }}" class="inline-flex h-8 items-center rounded-md border border-input bg-card px-3 text-sm font-medium hover:bg-muted">
                    Back to all reports
                </a>
            </x-geo.empty-state>
        @else
            <div class="space-y-2 border-b border-border pb-5">
                <div class="flex flex-wrap items-center gap-2">
                    <x-geo.status-badge :status="$complaint['status']" />
                    <x-geo.priority-badge :priority="$complaint['priority']" />
                    @if (! $complaint['isPublic'])
                        <span class="text-[13px] text-muted-foreground">Not visible on the community map</span>
                    @endif
                </div>
                <h1 class="font-display text-2xl font-bold tracking-[-0.025em] text-foreground sm:text-[28px] sm:leading-tight">
                    {{ $complaint['title'] }}
                </h1>
                <p class="text-sm text-muted-foreground">
                    Reported by {{ $complaint['reporterName'] }} on {{ GeoUi::formatDate($complaint['submittedAt']) }} · {{ $complaint['barangay'] }}
                </p>
            </div>

            <div class="grid gap-6 lg:grid-cols-[1.5fr_1fr]">
                <div class="space-y-6">
                    <section class="rounded-lg border border-border bg-card text-card-foreground shadow-[0_1px_2px_rgba(15,45,74,0.04)]">
                        <div class="px-5 py-4">
                            <h2 class="font-display text-base font-semibold tracking-[-0.015em] text-foreground">Report details</h2>
                        </div>
                        <div class="space-y-4 px-5 pb-5">
                            <p class="text-sm leading-relaxed text-foreground">{{ $complaint['description'] }}</p>
                            <div class="h-px bg-border"></div>
                            <dl class="grid gap-x-6 gap-y-4 sm:grid-cols-2">
                                <div>
                                    <dt class="text-[13px] font-medium text-muted-foreground">Location</dt>
                                    <dd class="mt-0.5 text-sm text-foreground">{{ $complaint['address'] }}</dd>
                                </div>
                                <div>
                                    <dt class="text-[13px] font-medium text-muted-foreground">Coordinates</dt>
                                    <dd class="mt-0.5 text-sm font-medium tabular-nums text-foreground">
                                        {{ GeoUi::formatCoordinates($complaint['latitude'], $complaint['longitude']) }}
                                    </dd>
                                </div>
                                <div>
                                    <dt class="text-[13px] font-medium text-muted-foreground">Assigned staff</dt>
                                    <dd class="mt-0.5 text-sm text-foreground">
                                        {{ $complaint['assignedTo'] ? "{$complaint['assignedTo']['name']} · {$complaint['assignedTo']['department']}" : 'Unassigned' }}
                                    </dd>
                                </div>
                                <div>
                                    <dt class="text-[13px] font-medium text-muted-foreground">Resolved on</dt>
                                    <dd class="mt-0.5 text-sm tabular-nums text-foreground">
                                        {{ GeoUi::formatDate($complaint['resolvedAt'] ?? null) }}
                                    </dd>
                                </div>
                            </dl>
                        </div>
                    </section>

                    <section class="rounded-lg border border-border bg-card text-card-foreground shadow-[0_1px_2px_rgba(15,45,74,0.04)]">
                        <div class="px-5 py-4">
                            <h2 class="font-display text-base font-semibold tracking-[-0.015em] text-foreground">Evidence</h2>
                        </div>
                        <div class="space-y-5 px-5 pb-5">
                            <div>
                                <p class="mb-2 text-[13px] font-medium text-muted-foreground">From the reporter</p>
                                <x-geo.evidence-gallery :attachments="$complaint['evidence']" emptyLabel="No photos attached." />
                            </div>
                            @if (count($complaint['resolutionEvidence']) > 0)
                                <div>
                                    <p class="mb-2 text-[13px] font-medium text-muted-foreground">From staff (resolution)</p>
                                    <x-geo.evidence-gallery :attachments="$complaint['resolutionEvidence']" />
                                </div>
                            @endif
                        </div>
                    </section>

                    <section class="rounded-lg border border-border bg-card text-card-foreground shadow-[0_1px_2px_rgba(15,45,74,0.04)]">
                        <div class="px-5 py-4">
                            <h2 class="font-display text-base font-semibold tracking-[-0.015em] text-foreground">All case notes</h2>
                            <p class="mt-1 text-[13px] text-muted-foreground">Internal and public notes across the municipal team.</p>
                        </div>
                        <div class="px-5 pb-5">
                            @if (count($complaint['notes']) === 0)
                                <p class="text-sm text-muted-foreground">No notes recorded on this case.</p>
                            @else
                                <ul class="divide-y divide-border">
                                    @foreach ($complaint['notes'] as $note)
                                        <li class="space-y-1.5 py-3.5 first:pt-0 last:pb-0">
                                            <div class="flex flex-wrap items-center gap-2">
                                                <p class="text-sm font-semibold text-foreground">{{ $note['authorName'] }}</p>
                                                <span @class([
                                                    'inline-flex items-center rounded-md border px-2 py-0.5 text-xs font-medium',
                                                    'border-transparent bg-secondary text-secondary-foreground' => $note['isInternal'],
                                                    'border-border text-foreground' => ! $note['isInternal'],
                                                ])>
                                                    {{ $note['isInternal'] ? 'Internal' : 'Public' }}
                                                </span>
                                            </div>
                                            <p class="text-sm leading-relaxed text-foreground">{{ $note['body'] }}</p>
                                            <p class="text-[13px] text-muted-foreground tabular-nums">{{ GeoUi::formatDateTime($note['createdAt']) }}</p>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    </section>
                </div>

                <div class="space-y-6">
                    <section class="rounded-lg border border-border bg-card text-card-foreground shadow-[0_1px_2px_rgba(15,45,74,0.04)]">
                        <div class="px-5 py-4">
                            <h2 class="font-display text-base font-semibold tracking-[-0.015em] text-foreground">Decisions</h2>
                            <p class="mt-1 text-[13px] text-muted-foreground">Approve or reject incoming concerns and dispatch field staff.</p>
                        </div>
                        <div class="space-y-4 px-5 pb-5">
                            @if ($canDecide)
                                <div class="flex gap-2">
                                    <form method="POST" action="{{ route('admin.complaints.approve', $complaintId) }}" class="flex-1">
                                        @csrf
                                        <button
                                            type="submit"
                                            @disabled($complaint['status'] === 'approved')
                                            class="inline-flex h-9 w-full cursor-pointer items-center justify-center gap-2 rounded-md bg-primary px-4 text-sm font-medium text-primary-foreground shadow-xs hover:bg-[#18426B] disabled:cursor-not-allowed disabled:opacity-50"
                                        >
                                            <x-geo.icon name="check" class="size-4" />
                                            <span>{{ $complaint['status'] === 'approved' ? 'Approved' : 'Approve' }}</span>
                                        </button>
                                    </form>
                                    <button
                                        type="button"
                                        data-modal-open="reject-report-modal"
                                        class="inline-flex h-9 flex-1 cursor-pointer items-center justify-center gap-2 rounded-md border border-input bg-card px-4 text-sm font-medium text-destructive shadow-xs hover:bg-muted"
                                    >
                                        <x-geo.icon name="x" class="size-4" />
                                        <span>Reject</span>
                                    </button>
                                </div>
                            @endif

                            @if ($canAssign)
                                <div class="space-y-2.5 border-t border-border pt-4">
                                    <p class="text-[13px] font-medium text-muted-foreground">Assign to field staff</p>
                                    @if (count($staffOptions) > 0)
                                        <form method="POST" action="{{ route('admin.complaints.assign', $complaintId) }}" class="space-y-2.5">
                                            @csrf
                                            <select
                                                name="staff_id"
                                                aria-label="Assign to staff"
                                                required
                                                class="flex h-9 w-full rounded-md border border-input bg-card px-3 py-1.5 text-sm text-foreground shadow-xs focus-visible:border-primary focus-visible:ring-2 focus-visible:ring-primary/25 focus-visible:outline-none"
                                            >
                                                <option value="">Select field staff…</option>
                                                @foreach ($staffOptions as $member)
                                                    <option value="{{ $member['id'] }}" @selected(($complaint['assignedTo']['id'] ?? null) === $member['id'])>
                                                        {{ $member['name'] }} · {{ $member['department'] }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <button
                                                type="submit"
                                                class="inline-flex h-9 w-full cursor-pointer items-center justify-center gap-2 rounded-md bg-primary px-4 text-sm font-medium text-primary-foreground shadow-xs hover:bg-[#18426B]"
                                            >
                                                <x-geo.icon name="user-check" class="size-4" />
                                                <span>Assign report</span>
                                            </button>
                                        </form>
                                    @else
                                        <div class="space-y-2 rounded-md border border-dashed border-border p-3 text-[13px]">
                                            <p class="text-muted-foreground">
                                                No Field Staff accounts are registered yet. Promote a citizen or add a staff member to assign reports.
                                            </p>
                                            <a
                                                href="{{ route('admin.users') }}"
                                                class="inline-flex h-8 w-full items-center justify-center gap-1.5 rounded-md border border-input bg-card px-3 text-sm font-medium text-foreground shadow-xs hover:bg-muted"
                                            >
                                                <x-geo.icon name="users" class="size-3.5" />
                                                <span>Manage users &amp; roles</span>
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            @endif

                            @if ($canClose)
                                <div class="space-y-2.5 border-t border-border pt-4">
                                    <p class="text-sm text-muted-foreground">
                                        Staff marked this resolved @if ($complaint['resolvedAt']) on {{ GeoUi::formatDate($complaint['resolvedAt']) }}@endif. Close the case once the evidence is verified.
                                    </p>
                                    <form method="POST" action="{{ route('admin.complaints.close', $complaintId) }}">
                                        @csrf
                                        <button
                                            type="submit"
                                            class="inline-flex h-9 w-full cursor-pointer items-center justify-center gap-2 rounded-md bg-primary px-4 text-sm font-medium text-primary-foreground shadow-xs hover:bg-[#18426B]"
                                        >
                                            <x-geo.icon name="check-circle-2" class="size-4" />
                                            <span>Verify &amp; close case</span>
                                        </button>
                                    </form>
                                </div>
                            @endif

                            @if ($complaint['status'] === 'rejected')
                                <p class="text-sm text-muted-foreground">
                                    Rejected. The reporter is notified and the report stays off the public map.
                                </p>
                            @endif

                            @if ($complaint['status'] === 'closed')
                                <p class="text-sm text-muted-foreground">
                                    Closed and archived. Resolution verified by the municipal administrator.
                                </p>
                            @endif
                        </div>
                    </section>

                    <section class="rounded-lg border border-border bg-card text-card-foreground shadow-[0_1px_2px_rgba(15,45,74,0.04)]">
                        <div class="px-5 py-4">
                            <h2 class="font-display text-base font-semibold tracking-[-0.015em] text-foreground">Progress</h2>
                        </div>
                        <div class="px-5 pb-5">
                            <x-geo.complaint-timeline :events="$complaint['timeline']" :status="$complaint['status']" />
                        </div>
                    </section>

                    <section class="rounded-lg border border-border bg-card text-card-foreground shadow-[0_1px_2px_rgba(15,45,74,0.04)]">
                        <div class="px-5 py-4">
                            <h2 class="font-display text-base font-semibold tracking-[-0.015em] text-foreground">Location</h2>
                        </div>
                        <div class="px-5 pb-5">
                            <x-geo.map
                                :latitude="$complaint['latitude']"
                                :longitude="$complaint['longitude']"
                                :zoom="15"
                                height="h-[240px]"
                                :markers="$liveMarkers"
                                :selectable="false"
                                :showBarangays="true"
                                caption="Report pin within Loon GIS barangay boundaries."
                            />
                            <p class="mt-3 flex items-start gap-1.5 text-[13px] text-muted-foreground">
                                <x-geo.icon name="map-pin" class="mt-0.5 size-3.5 shrink-0" />
                                <span>{{ $complaint['address'] }}, {{ $complaint['barangay'] }}</span>
                            </p>
                        </div>
                    </section>
                </div>
            </div>
        @endif
    </div>

    @if ($complaint)
        <dialog id="reject-report-modal" class="m-auto w-full max-w-md rounded-lg border border-border bg-card p-6 text-card-foreground shadow-lg backdrop:bg-slate-950/70">
            <form method="POST" action="{{ route('admin.complaints.reject', $complaintId) }}" class="space-y-5">
                @csrf
                <div class="space-y-2">
                    <h3 class="font-display text-lg font-semibold leading-none tracking-tight">Reject this report?</h3>
                    <p class="text-sm text-muted-foreground">
                        Rejected reports are hidden from the community map and the reporter is notified with the reason.
                    </p>
                </div>
                <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                    <button type="button" data-modal-close class="inline-flex h-9 cursor-pointer items-center justify-center rounded-md border border-input bg-card px-4 text-sm font-medium hover:bg-muted">
                        Cancel
                    </button>
                    <button type="submit" class="inline-flex h-9 cursor-pointer items-center justify-center rounded-md bg-destructive px-4 text-sm font-medium text-white hover:bg-destructive/90">
                        Reject report
                    </button>
                </div>
            </form>
        </dialog>
    @endif
</x-layouts.app>
