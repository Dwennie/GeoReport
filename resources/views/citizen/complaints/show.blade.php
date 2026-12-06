@php
    use App\Support\GeoUi;

    $complaint = $complaintData ?? null;
    $breadcrumbs = [
        ['title' => 'Dashboard', 'href' => route('citizen.dashboard')],
        ['title' => 'My reports', 'href' => route('citizen.complaints.index')],
        ['title' => $complaint ? $complaint['reference'] : 'Details', 'href' => route('citizen.complaints.show', $complaintId)],
    ];

    $publicNotes = $complaint
        ? array_values(array_filter($complaint['notes'] ?? [], fn ($n) => empty($n['isInternal'])))
        : [];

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
                href="{{ route('citizen.complaints.index') }}"
                class="inline-flex h-8 items-center gap-1.5 rounded-md border border-input bg-card px-3 text-sm font-medium text-foreground shadow-xs transition-colors hover:bg-muted"
            >
                <x-geo.icon name="arrow-left" class="size-4" />
                <span>Back to my reports</span>
            </a>
            @if ($complaint)
                <span class="text-[13px] font-semibold tabular-nums text-primary">{{ $complaint['reference'] }}</span>
            @endif
        </div>

        @if (! $complaint)
            <x-geo.empty-state
                title="Report not found"
                description="We couldn't find this report in your account."
                icon="file-text"
            >
                <a href="{{ route('citizen.complaints.index') }}" class="inline-flex h-8 items-center rounded-md border border-input bg-card px-3 text-sm font-medium hover:bg-muted">
                    Back to my reports
                </a>
            </x-geo.empty-state>
        @else
            <div class="space-y-2 border-b border-border pb-5">
                <div class="flex flex-wrap items-center gap-2">
                    <x-geo.status-badge :status="$complaint['status']" />
                    <x-geo.category-badge :category="$complaint['category']" />
                </div>
                <h1 class="font-display text-2xl font-bold tracking-[-0.025em] text-foreground sm:text-[28px] sm:leading-tight">
                    {{ $complaint['title'] }}
                </h1>
                <p class="text-sm text-muted-foreground">
                    Filed on {{ GeoUi::formatDate($complaint['submittedAt']) }} · {{ $complaint['barangay'] }}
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
                                    <dt class="text-[13px] font-medium text-muted-foreground">Assigned team</dt>
                                    <dd class="mt-0.5 text-sm text-foreground">
                                        {{ $complaint['assignedTo'] ? "{$complaint['assignedTo']['name']} · {$complaint['assignedTo']['department']}" : 'Awaiting dispatch' }}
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
                            <h2 class="font-display text-base font-semibold tracking-[-0.015em] text-foreground">Evidence photos</h2>
                        </div>
                        <div class="space-y-5 px-5 pb-5">
                            <div>
                                <p class="mb-2 text-[13px] font-medium text-muted-foreground">Your submitted photos</p>
                                <x-geo.evidence-gallery :attachments="$complaint['evidence']" emptyLabel="No photos attached." />
                            </div>
                            @if (count($complaint['resolutionEvidence']) > 0)
                                <div>
                                    <p class="mb-2 text-[13px] font-medium text-muted-foreground">Resolution proof from municipal staff</p>
                                    <x-geo.evidence-gallery :attachments="$complaint['resolutionEvidence']" />
                                </div>
                            @endif
                        </div>
                    </section>

                    <section class="rounded-lg border border-border bg-card text-card-foreground shadow-[0_1px_2px_rgba(15,45,74,0.04)]">
                        <div class="px-5 py-4">
                            <h2 class="font-display text-base font-semibold tracking-[-0.015em] text-foreground">Official updates</h2>
                            <p class="mt-1 text-[13px] text-muted-foreground">Public notes posted by reviewing administrators or field responders.</p>
                        </div>
                        <div class="px-5 pb-5">
                            @if (count($publicNotes) === 0)
                                <p class="text-sm text-muted-foreground">No official remarks posted yet.</p>
                            @else
                                <ul class="divide-y divide-border">
                                    @foreach ($publicNotes as $note)
                                        <li class="space-y-1 py-3.5 first:pt-0 last:pb-0">
                                            <p class="text-sm font-semibold text-foreground">{{ $note['authorName'] }}</p>
                                            <p class="text-sm leading-relaxed text-foreground">{{ $note['body'] }}</p>
                                            <p class="text-[13px] tabular-nums text-muted-foreground">{{ GeoUi::formatDateTime($note['createdAt']) }}</p>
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
                            <h2 class="font-display text-base font-semibold tracking-[-0.015em] text-foreground">Pinned site</h2>
                        </div>
                        <div class="px-5 pb-5">
                            <x-geo.map
                                :latitude="(float) $complaint['latitude']"
                                :longitude="(float) $complaint['longitude']"
                                :zoom="15"
                                height="h-[250px]"
                                :markers="$liveMarkers"
                                :showCoordinatesBadge="true"
                                :pinLatitude="(float) $complaint['latitude']"
                                :pinLongitude="(float) $complaint['longitude']"
                                :draggablePin="false"
                            />
                        </div>
                    </section>

                    <section class="rounded-lg border border-border bg-card text-card-foreground shadow-[0_1px_2px_rgba(15,45,74,0.04)]">
                        <div class="px-5 py-4">
                            <h2 class="font-display text-base font-semibold tracking-[-0.015em] text-foreground">Case timeline</h2>
                        </div>
                        <div class="px-5 pb-5">
                            <x-geo.complaint-timeline :events="$complaint['timeline']" :status="$complaint['status']" />
                        </div>
                    </section>
                </div>
            </div>
        @endif
    </div>
</x-layouts.app>
