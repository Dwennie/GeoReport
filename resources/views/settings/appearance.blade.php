<x-layouts.settings title="Appearance settings">
    <div class="space-y-6">
        <div class="space-y-1">
            <h2 class="font-display text-base font-semibold tracking-[-0.015em] text-foreground">
                Appearance settings
            </h2>
            <p class="text-sm text-muted-foreground">
                Update the color theme used across your portal workspace.
            </p>
        </div>

        <div
            role="radiogroup"
            aria-label="Color theme"
            class="inline-flex gap-1 rounded-lg border border-border bg-muted p-1"
        >
            <button
                type="button"
                role="radio"
                aria-checked="false"
                data-theme-set="light"
                class="flex cursor-pointer items-center gap-1.5 rounded-md px-3.5 py-1.5 text-sm font-medium text-muted-foreground transition-colors duration-150 focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none"
            >
                <x-geo.icon name="sun" class="size-4" />
                <span>Light</span>
            </button>
            <button
                type="button"
                role="radio"
                aria-checked="false"
                data-theme-set="dark"
                class="flex cursor-pointer items-center gap-1.5 rounded-md px-3.5 py-1.5 text-sm font-medium text-muted-foreground transition-colors duration-150 focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none"
            >
                <x-geo.icon name="moon" class="size-4" />
                <span>Dark</span>
            </button>
            <button
                type="button"
                role="radio"
                aria-checked="true"
                data-theme-set="system"
                class="flex cursor-pointer items-center gap-1.5 rounded-md bg-card px-3.5 py-1.5 text-sm font-medium text-foreground shadow-xs transition-colors duration-150 focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none"
            >
                <x-geo.icon name="monitor" class="size-4" />
                <span>System</span>
            </button>
        </div>
    </div>
</x-layouts.settings>
