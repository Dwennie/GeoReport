@props([
    'attachments' => [],
    'emptyLabel' => 'No photos attached.',
])

@if (count($attachments) === 0)
    <div class="flex items-center justify-center gap-2 rounded-lg border border-dashed border-border bg-muted/20 px-3 py-8 text-sm text-muted-foreground">
        <x-geo.icon name="image-off" class="size-4" />
        <span>{{ $emptyLabel }}</span>
    </div>
@else
    <div class="grid grid-cols-2 gap-3 sm:grid-cols-3">
        @foreach ($attachments as $attachment)
            <button
                type="button"
                data-lightbox-src="{{ $attachment['url'] }}"
                data-lightbox-alt="{{ $attachment['name'] }}"
                class="group cursor-pointer overflow-hidden rounded-lg border border-border bg-card text-left transition-colors hover:border-primary/50 focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none"
            >
                <img
                    src="{{ $attachment['url'] }}"
                    alt="{{ $attachment['name'] }}"
                    loading="lazy"
                    class="aspect-[4/3] w-full bg-muted object-cover"
                />
                <span class="block truncate px-2.5 py-1.5 text-xs text-muted-foreground">
                    {{ $attachment['name'] }}
                </span>
            </button>
        @endforeach
    </div>
@endif
