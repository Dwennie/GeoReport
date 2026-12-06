@props([
    'complaints' => [],
    'linkPrefix',
    'showReporter' => false,
    'showAssignee' => false,
    'selectable' => false,
    'emptyTitle' => 'No reports match these filters',
    'emptyDescription' => 'Clear the search box or pick a different status to see more reports.',
])

@if (count($complaints) === 0)
    <x-geo.empty-state :title="$emptyTitle" :description="$emptyDescription" icon="inbox" />
@else
    <div>
        @if ($selectable)
            <div class="mb-1 flex items-center gap-2.5 border-b border-border pb-2.5 lg:hidden">
                <input
                    type="checkbox"
                    data-select-all
                    aria-label="Select all reports"
                    class="size-4 rounded border-input text-primary focus:ring-primary"
                />
                <span class="text-[13px] font-medium text-muted-foreground">
                    Select all ({{ count($complaints) }})
                </span>
            </div>
        @endif

        {{-- Mobile Stacked Cards --}}
        <ul class="divide-y divide-border lg:hidden">
            @foreach ($complaints as $complaint)
                @php
                    $detailUrl = "{$linkPrefix}/{$complaint['id']}";
                @endphp
                <li @class([
                    'flex items-start gap-3 py-3.5 last:pb-0',
                    'first:pt-0' => ! $selectable,
                ])>
                    @if ($selectable)
                        <input
                            type="checkbox"
                            data-select-item
                            value="{{ $complaint['id'] }}"
                            aria-label="Select {{ $complaint['reference'] }}"
                            class="mt-0.5 size-4 shrink-0 rounded border-input text-primary focus:ring-primary"
                        />
                    @endif
                    <a
                        href="{{ $detailUrl }}"
                        class="block min-w-0 flex-1 space-y-2 rounded-sm focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none"
                    >
                        <div class="flex items-center justify-between gap-2">
                            <span class="min-w-0 truncate text-[13px] font-semibold tabular-nums text-primary">
                                {{ $complaint['reference'] }}
                            </span>
                            <x-geo.status-badge :status="$complaint['status']" class="shrink-0" />
                        </div>
                        <p class="text-sm font-medium leading-snug break-words text-foreground">
                            {{ $complaint['title'] }}
                        </p>
                        <div class="flex flex-wrap items-center gap-2">
                            <x-geo.category-badge :category="$complaint['category'] ?? null" />
                            <x-geo.priority-badge :priority="$complaint['priority']" />
                        </div>
                        <p class="text-[13px] break-words text-muted-foreground tabular-nums">
                            {{ $complaint['barangay'] }} · {{ \App\Support\GeoUi::formatDate($complaint['submittedAt'] ?? null) }}
                            @if ($showReporter && ! empty($complaint['reporterName']))
                                · {{ $complaint['reporterName'] }}
                            @endif
                        </p>
                    </a>
                </li>
            @endforeach
        </ul>

        {{-- Desktop Table --}}
        <div class="hidden overflow-hidden rounded-md border border-border lg:block">
            <div class="relative w-full overflow-auto">
                <table class="w-full caption-bottom text-sm">
                    <thead class="bg-muted/60 [&_tr]:border-b">
                        <tr class="border-b border-border/80">
                            @if ($selectable)
                                <th class="h-10 w-10 px-3.5 text-left align-middle">
                                    <input
                                        type="checkbox"
                                        data-select-all
                                        aria-label="Select all reports"
                                        class="size-4 rounded border-input text-primary focus:ring-primary"
                                    />
                                </th>
                            @endif
                            <th class="h-10 px-3.5 text-left align-middle text-[13px] font-semibold text-foreground/80">Reference</th>
                            <th class="h-10 px-3.5 text-left align-middle text-[13px] font-semibold text-foreground/80">Concern</th>
                            <th class="h-10 px-3.5 text-left align-middle text-[13px] font-semibold text-foreground/80">Category</th>
                            <th class="h-10 px-3.5 text-left align-middle text-[13px] font-semibold text-foreground/80">Status</th>
                            <th class="h-10 px-3.5 text-left align-middle text-[13px] font-semibold text-foreground/80">Priority</th>
                            @if ($showReporter)
                                <th class="h-10 px-3.5 text-left align-middle text-[13px] font-semibold text-foreground/80">Reported by</th>
                            @endif
                            @if ($showAssignee)
                                <th class="h-10 px-3.5 text-left align-middle text-[13px] font-semibold text-foreground/80">Assigned to</th>
                            @endif
                            <th class="h-10 px-3.5 text-left align-middle text-[13px] font-semibold text-foreground/80">Submitted</th>
                        </tr>
                    </thead>
                    <tbody class="[&_tr:last-child]:border-0">
                        @foreach ($complaints as $complaint)
                            @php
                                $detailUrl = "{$linkPrefix}/{$complaint['id']}";
                            @endphp
                            <tr class="border-b border-border/80 transition-colors hover:bg-primary/[0.025]">
                                @if ($selectable)
                                    <td class="px-3.5 py-3 align-middle">
                                        <input
                                            type="checkbox"
                                            data-select-item
                                            value="{{ $complaint['id'] }}"
                                            aria-label="Select {{ $complaint['reference'] }}"
                                            class="size-4 rounded border-input text-primary focus:ring-primary"
                                        />
                                    </td>
                                @endif
                                <td class="px-3.5 py-3 align-middle text-sm">
                                    <a href="{{ $detailUrl }}" class="font-semibold tabular-nums text-primary hover:underline">
                                        {{ $complaint['reference'] }}
                                    </a>
                                </td>
                                <td class="max-w-[320px] px-3.5 py-3 align-middle text-sm whitespace-normal">
                                    <a href="{{ $detailUrl }}" class="font-medium text-foreground hover:text-primary hover:underline">
                                        {{ $complaint['title'] }}
                                    </a>
                                </td>
                                <td class="px-3.5 py-3 align-middle text-sm">
                                    <x-geo.category-badge :category="$complaint['category'] ?? null" />
                                </td>
                                <td class="px-3.5 py-3 align-middle text-sm">
                                    <x-geo.status-badge :status="$complaint['status']" />
                                </td>
                                <td class="px-3.5 py-3 align-middle text-sm">
                                    <x-geo.priority-badge :priority="$complaint['priority']" />
                                </td>
                                @if ($showReporter)
                                    <td class="px-3.5 py-3 align-middle text-sm text-muted-foreground">
                                        {{ $complaint['reporterName'] ?? 'Resident' }}
                                    </td>
                                @endif
                                @if ($showAssignee)
                                    <td class="px-3.5 py-3 align-middle text-sm text-muted-foreground">
                                        {{ $complaint['assignedTo']['name'] ?? 'Unassigned' }}
                                    </td>
                                @endif
                                <td class="px-3.5 py-3 align-middle text-sm text-muted-foreground tabular-nums">
                                    {{ \App\Support\GeoUi::formatDate($complaint['submittedAt'] ?? null) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endif
