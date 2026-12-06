@php
    use App\Support\GeoUi;

    $breadcrumbs = [
        ['title' => 'Dashboard', 'href' => route('citizen.dashboard')],
        ['title' => 'Notifications', 'href' => route('citizen.notifications')],
    ];

    $unreadIds = collect($notificationsList ?? [])->where('read', false)->pluck('id')->values()->all();
@endphp

<x-layouts.app title="Notifications" :breadcrumbs="$breadcrumbs">
    <div class="space-y-6">
        <x-geo.page-header
            title="Notifications"
            description="Status updates when administrators verify your reports or field staff resolve a case."
        >
            <x-slot:actions>
                @if (count($unreadIds) > 0)
                    <form method="POST" action="{{ route('citizen.notifications.read') }}">
                        @csrf
                        @foreach ($unreadIds as $nid)
                            <input type="hidden" name="ids[]" value="{{ $nid }}" />
                        @endforeach
                        <button
                            type="submit"
                            class="inline-flex h-9 cursor-pointer items-center gap-2 rounded-md border border-input bg-card px-4 text-sm font-medium text-foreground shadow-xs hover:bg-muted"
                        >
                            <x-geo.icon name="check" class="size-4" />
                            <span>Mark all as read ({{ count($unreadIds) }})</span>
                        </button>
                    </form>
                @endif
            </x-slot:actions>
        </x-geo.page-header>

        <section class="rounded-lg border border-border bg-card text-card-foreground shadow-[0_1px_2px_rgba(15,45,74,0.04)]">
            @if (empty($notificationsList))
                <div class="p-6">
                    <x-geo.empty-state
                        icon="bell"
                        title="No notifications yet"
                        description="Updates about report verification, dispatch assignments, and closures will appear here."
                    />
                </div>
            @else
                <ul class="divide-y divide-border">
                    @foreach ($notificationsList as $note)
                        <li @class([
                            'flex flex-col gap-3 p-5 sm:flex-row sm:items-start sm:justify-between',
                            'bg-primary/[0.03]' => empty($note['read']),
                        ])>
                            <div class="min-w-0 space-y-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    @if (empty($note['read']))
                                        <span class="size-2 shrink-0 rounded-full bg-primary" aria-label="Unread"></span>
                                    @endif
                                    <p class="font-medium text-foreground">{{ $note['title'] }}</p>
                                    @if (! empty($note['complaintReference']))
                                        <span class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs tabular-nums text-muted-foreground">
                                            {{ $note['complaintReference'] }}
                                        </span>
                                    @endif
                                </div>
                                <p class="text-sm text-muted-foreground">{{ $note['body'] }}</p>
                                <p class="text-xs tabular-nums text-muted-foreground/80">
                                    {{ GeoUi::formatDateTime($note['createdAt']) }}
                                </p>
                            </div>

                            <div class="flex shrink-0 items-center gap-2">
                                @if (! empty($note['complaintId']))
                                    <a
                                        href="{{ route('citizen.complaints.show', $note['complaintId']) }}"
                                        class="inline-flex h-8 items-center rounded-md border border-input bg-card px-3 text-xs font-medium text-foreground shadow-xs hover:bg-muted"
                                    >
                                        View case
                                    </a>
                                @endif
                                @if (empty($note['read']))
                                    <form method="POST" action="{{ route('citizen.notifications.read') }}">
                                        @csrf
                                        <input type="hidden" name="ids[]" value="{{ $note['id'] }}" />
                                        <button
                                            type="submit"
                                            class="inline-flex h-8 cursor-pointer items-center rounded-md px-2.5 text-xs font-medium text-primary hover:bg-primary/10"
                                        >
                                            Mark read
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    </div>
</x-layouts.app>
