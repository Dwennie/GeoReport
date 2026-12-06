@php
    use App\Support\GeoUi;

    $complaint = $complaintData ?? null;
    $breadcrumbs = [
        ['title' => 'Dashboard', 'href' => route('staff.dashboard')],
        ['title' => 'My assignments', 'href' => route('staff.complaints.index')],
        ['title' => $complaint ? $complaint['reference'] : 'Details', 'href' => route('staff.complaints.show', $complaintId)],
    ];

    $canStart = $complaint && $complaint['status'] === 'assigned';
    $canResolve = $complaint && in_array($complaint['status'], ['assigned', 'in_progress'], true);

    $liveMarkers = $complaint ? [[
        'id' => $complaint['id'],
        'latitude' => $complaint['latitude'],
        'longitude' => $complaint['longitude'],
        'title' => "{$complaint['reference']} — {$complaint['title']}",
        'description' => "{$complaint['address']}, {$complaint['barangay']}",
        'color' => $complaint['category']['color'] ?? '#0F2D4A',
    ]] : [];
@endphp

<x-layouts.app :title="$complaint ? $complaint['title'] : 'Assignment not found'" :breadcrumbs="$breadcrumbs">
    <div class="space-y-6">
        <div class="flex items-center gap-3">
            <a
                href="{{ route('staff.complaints.index') }}"
                class="inline-flex h-8 items-center gap-1.5 rounded-md border border-input bg-card px-3 text-sm font-medium text-foreground shadow-xs hover:bg-muted"
            >
                <x-geo.icon name="arrow-left" class="size-4" />
                <span>Back to assignments</span>
            </a>
            @if ($complaint)
                <span class="text-[13px] font-semibold tabular-nums text-primary">{{ $complaint['reference'] }}</span>
            @endif
        </div>

        @if (! $complaint)
            <x-geo.empty-state
                title="Assignment not found"
                description="This complaint is not available in your field roster."
                icon="clipboard-list"
            >
                <a href="{{ route('staff.complaints.index') }}" class="inline-flex h-8 items-center rounded-md border border-input bg-card px-3 text-sm font-medium hover:bg-muted">
                    Back to assignments
                </a>
            </x-geo.empty-state>
        @else
            <div class="space-y-2 border-b border-border pb-5">
                <div class="flex flex-wrap items-center gap-2">
                    <x-geo.status-badge :status="$complaint['status']" />
                    <x-geo.priority-badge :priority="$complaint['priority']" />
                    <x-geo.category-badge :category="$complaint['category']" />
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
                            <h2 class="font-display text-base font-semibold tracking-[-0.015em] text-foreground">Incident brief</h2>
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
                            </dl>
                        </div>
                    </section>

                    <section class="rounded-lg border border-border bg-card text-card-foreground shadow-[0_1px_2px_rgba(15,45,74,0.04)]">
                        <div class="px-5 py-4">
                            <h2 class="font-display text-base font-semibold tracking-[-0.015em] text-foreground">Evidence photos</h2>
                        </div>
                        <div class="space-y-5 px-5 pb-5">
                            <div>
                                <p class="mb-2 text-[13px] font-medium text-muted-foreground">Submitted by citizen</p>
                                <x-geo.evidence-gallery :attachments="$complaint['evidence']" emptyLabel="No citizen photos attached." />
                            </div>
                            @if (count($complaint['resolutionEvidence']) > 0)
                                <div>
                                    <p class="mb-2 text-[13px] font-medium text-muted-foreground">Resolution proof uploaded</p>
                                    <x-geo.evidence-gallery :attachments="$complaint['resolutionEvidence']" />
                                </div>
                            @endif
                        </div>
                    </section>

                    <section class="rounded-lg border border-border bg-card text-card-foreground shadow-[0_1px_2px_rgba(15,45,74,0.04)]">
                        <div class="px-5 py-4">
                            <h2 class="font-display text-base font-semibold tracking-[-0.015em] text-foreground">Field notes</h2>
                            <p class="mt-1 text-[13px] text-muted-foreground">Record inspection observations or updates for the citizen and administrators.</p>
                        </div>
                        <div class="space-y-5 px-5 pb-5">
                            <form method="POST" action="{{ route('staff.complaints.notes', $complaintId) }}" class="space-y-3">
                                @csrf
                                <div class="space-y-1.5">
                                    <label for="staff-note" class="text-sm font-medium text-foreground">Add field note</label>
                                    <textarea
                                        id="staff-note"
                                        name="comment"
                                        rows="3"
                                        required
                                        placeholder="Describe site inspection findings, repairs performed, or required materials..."
                                        class="flex w-full rounded-md border border-input bg-card px-3 py-2 text-sm text-foreground shadow-xs placeholder:text-muted-foreground/80 focus-visible:border-primary focus-visible:ring-2 focus-visible:ring-primary/25 focus-visible:outline-none"
                                    ></textarea>
                                    @error('comment')
                                        <p class="text-xs text-destructive">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="flex flex-wrap items-center justify-between gap-3">
                                    <label class="flex cursor-pointer items-center gap-2 text-xs text-muted-foreground">
                                        <input type="checkbox" name="is_internal" value="1" class="size-4 rounded border-input accent-primary" />
                                        <span>Internal staff note only (hidden from citizen)</span>
                                    </label>
                                    <button
                                        type="submit"
                                        class="inline-flex h-8 cursor-pointer items-center gap-1.5 rounded-md border border-input bg-card px-3.5 text-xs font-medium text-foreground shadow-xs hover:bg-muted"
                                    >
                                        <x-geo.icon name="send" class="size-3.5" />
                                        <span>Post note</span>
                                    </button>
                                </div>
                            </form>

                            <div class="h-px bg-border"></div>

                            @if (count($complaint['notes']) === 0)
                                <p class="text-sm text-muted-foreground">No case notes yet.</p>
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
                            <h2 class="font-display text-base font-semibold tracking-[-0.015em] text-foreground">Field actions</h2>
                            <p class="mt-1 text-[13px] text-muted-foreground">Update progress and upload completed repair photos.</p>
                        </div>
                        <div class="space-y-4 px-5 pb-5">
                            @if ($canStart)
                                <form method="POST" action="{{ route('staff.complaints.status', $complaintId) }}">
                                    @csrf
                                    <input type="hidden" name="status" value="in_progress" />
                                    <button
                                        type="submit"
                                        class="inline-flex h-9 w-full cursor-pointer items-center justify-center gap-2 rounded-md border border-input bg-card px-4 text-sm font-medium text-foreground shadow-xs hover:bg-muted"
                                    >
                                        <x-geo.icon name="wrench" class="size-4" />
                                        <span>Begin field investigation</span>
                                    </button>
                                </form>
                            @endif

                            @if ($canResolve)
                                <form
                                    method="POST"
                                    action="{{ route('staff.complaints.status', $complaintId) }}"
                                    enctype="multipart/form-data"
                                    class="space-y-3 rounded-lg border border-border bg-muted/20 p-4"
                                >
                                    @csrf
                                    <input type="hidden" name="status" value="resolved" />

                                    <div class="space-y-1.5">
                                        <label for="resolve-note" class="text-sm font-medium text-foreground">Resolution summary</label>
                                        <textarea
                                            id="resolve-note"
                                            name="note"
                                            rows="2"
                                            placeholder="Brief note describing the completed repair..."
                                            class="flex w-full rounded-md border border-input bg-card px-3 py-2 text-sm text-foreground shadow-xs placeholder:text-muted-foreground/80 focus-visible:border-primary focus-visible:ring-2 focus-visible:ring-primary/25 focus-visible:outline-none"
                                        ></textarea>
                                    </div>

                                    <div data-photo-upload data-max-photos="5" data-max-mb="10" class="space-y-2">
                                        <span class="block text-xs font-medium text-muted-foreground">Resolution proof photos</span>
                                        <input type="file" name="photos[]" accept="image/*" multiple class="hidden" />
                                        <div data-photo-previews class="flex flex-wrap gap-2">
                                            <button
                                                type="button"
                                                data-photo-add
                                                class="flex size-16 cursor-pointer flex-col items-center justify-center gap-1 rounded-lg border border-dashed border-border bg-card text-[11px] font-medium text-muted-foreground hover:border-primary hover:text-foreground"
                                            >
                                                <x-geo.icon name="image-plus" class="size-4" />
                                                <span>Photo</span>
                                            </button>
                                        </div>
                                    </div>

                                    <button
                                        type="submit"
                                        class="inline-flex h-9 w-full cursor-pointer items-center justify-center gap-2 rounded-md bg-emerald-700 px-4 text-sm font-medium text-white shadow-xs transition-colors hover:bg-emerald-800"
                                    >
                                        <x-geo.icon name="shield-check" class="size-4" />
                                        <span>Mark as resolved</span>
                                    </button>
                                </form>
                            @else
                                <p class="rounded-md border border-border bg-muted/30 px-3 py-2.5 text-[13px] text-muted-foreground">
                                    This case is marked <strong>{{ GeoUi::statusMeta($complaint['status'])['label'] }}</strong>. No further field status actions pending.
                                </p>
                            @endif
                        </div>
                    </section>

                    <section class="rounded-lg border border-border bg-card text-card-foreground shadow-[0_1px_2px_rgba(15,45,74,0.04)]">
                        <div class="px-5 py-4">
                            <h2 class="font-display text-base font-semibold tracking-[-0.015em] text-foreground">Site coordinates</h2>
                        </div>
                        <div class="px-5 pb-5">
                            <x-geo.map
                                :latitude="(float) $complaint['latitude']"
                                :longitude="(float) $complaint['longitude']"
                                :zoom="15"
                                height="h-[240px]"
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
                            <h2 class="font-display text-base font-semibold tracking-[-0.015em] text-foreground">Timeline</h2>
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
