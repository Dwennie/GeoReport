@props([
    'events' => [],
    'status' => 'pending',
])

@php
    use App\Support\GeoUi;

    $upcomingLabels = [
        'pending' => 'Queued for review',
        'approved' => 'Approval by administrator',
        'assigned' => 'Assignment to field staff',
        'in_progress' => 'Field investigation',
        'resolved' => 'Resolution and evidence',
        'closed' => 'Case closure',
        'rejected' => 'Rejection',
    ];

    $steps = [];
    $eventCount = count($events);
    foreach ($events as $idx => $event) {
        $steps[] = [
            'status' => $event['status'],
            'label' => $event['label'],
            'note' => $event['note'] ?? null,
            'actorName' => $event['actorName'] ?? null,
            'createdAt' => $event['createdAt'] ?? null,
            'state' => $idx === $eventCount - 1 ? 'current' : 'done',
        ];
    }

    if (! in_array($status, ['rejected', 'closed'], true)) {
        $currentStep = GeoUi::statusMeta($status)['step'];
        foreach (GeoUi::complaintLifecycle() as $lifecycleStatus) {
            if (GeoUi::statusMeta($lifecycleStatus)['step'] > $currentStep) {
                $steps[] = [
                    'status' => $lifecycleStatus,
                    'label' => $upcomingLabels[$lifecycleStatus] ?? ucfirst($lifecycleStatus),
                    'note' => null,
                    'actorName' => null,
                    'createdAt' => null,
                    'state' => 'upcoming',
                ];
            }
        }
    }
@endphp

<ol class="space-y-0">
    @foreach ($steps as $index => $step)
        @php
            $dotColor = GeoUi::statusMeta($step['status'])['dot'];
            $nodeClass = match ($step['state']) {
                'done' => 'border-primary bg-primary text-primary-foreground',
                'current' => 'border-primary bg-card ring-2 ring-primary/20',
                default => 'border-border border-dashed bg-muted/40',
            };
        @endphp
        <li class="relative flex gap-3 pb-5 last:pb-0">
            @if ($index < count($steps) - 1)
                <span
                    aria-hidden="true"
                    @class([
                        'absolute top-6 bottom-0 left-[11px] border-l',
                        'border-dashed border-border' => $step['state'] === 'upcoming',
                        'border-primary/40' => $step['state'] !== 'upcoming',
                    ])
                ></span>
            @endif

            <span class="relative z-10 mt-0.5 flex size-6 shrink-0 items-center justify-center rounded-full border text-xs font-medium tabular-nums {{ $nodeClass }}">
                @if ($step['state'] === 'done')
                    <x-geo.icon name="check" class="size-3.5" />
                @elseif ($step['state'] === 'current')
                    <span class="size-2 rounded-full {{ $dotColor }}"></span>
                @else
                    <span class="text-muted-foreground">{{ $index + 1 }}</span>
                @endif
            </span>

            <div class="min-w-0 flex-1 space-y-0.5">
                <div class="flex flex-wrap items-center gap-x-2">
                    <p @class([
                        'text-sm',
                        'font-medium text-foreground' => $step['state'] !== 'upcoming',
                        'font-normal text-muted-foreground' => $step['state'] === 'upcoming',
                    ])>
                        {{ $step['label'] }}
                    </p>
                    @if ($step['state'] === 'current')
                        <span class="text-xs font-medium text-primary">Current stage</span>
                    @endif
                </div>

                @if ($step['createdAt'])
                    <p class="text-[13px] text-muted-foreground tabular-nums">
                        {{ GeoUi::formatDateTime($step['createdAt']) }}@if ($step['actorName']) · {{ $step['actorName'] }}@endif
                    </p>
                @endif

                @if ($step['note'])
                    <p class="text-[13px] text-muted-foreground">{{ $step['note'] }}</p>
                @endif
            </div>
        </li>
    @endforeach
</ol>
