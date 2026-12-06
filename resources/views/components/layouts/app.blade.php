@props([
    'title' => null,
    'breadcrumbs' => [],
])

@php
    use App\Support\GeoUi;

    $user = auth()->user();
    $role = $user?->role ?? 'citizen';
    $groups = GeoUi::navigationFor($role);
    $homeUrl = GeoUi::homeUrl($role);
    $workspaceName = GeoUi::workspaceName($role);
    $roleLabel = GeoUi::roleMeta($role)['label'];

    $initials = 'U';
    if ($user?->name) {
        $parts = preg_split('/\s+/', trim($user->name)) ?: [];
        $initials = strtoupper(substr(implode('', array_map(fn ($p) => substr($p, 0, 1), $parts)), 0, 2)) ?: 'U';
    }

    $toast = session('toast');
    if (! $toast && session('success')) {
        $toast = ['type' => 'success', 'message' => session('success')];
    } elseif (! $toast && session('error')) {
        $toast = ['type' => 'error', 'message' => session('error')];
    }
@endphp

<x-layouts.base :title="$title">
    <div class="flex min-h-screen w-full bg-background text-foreground">
        {{-- Desktop Civic Navy Institutional Sidebar --}}
        <aside class="sticky top-0 hidden h-screen w-64 shrink-0 select-none flex-col border-r border-sidebar-border bg-sidebar text-sidebar-foreground lg:flex">
            <div class="flex h-[3px] w-full shrink-0">
                <div class="h-full w-1/3 bg-[#0038A8]"></div>
                <div class="h-full w-1/3 bg-[#FCD116]"></div>
                <div class="h-full w-1/3 bg-[#CE1126]"></div>
            </div>

            <div class="flex h-16 items-center border-b border-sidebar-border px-4">
                <a href="{{ $homeUrl }}" class="flex w-full items-center gap-2 rounded-md focus-visible:ring-2 focus-visible:ring-sidebar-ring focus-visible:outline-none">
                    <x-geo.app-logo :inverted="true" />
                </a>
            </div>

            <div class="border-b border-sidebar-border/70 px-4 py-2.5 text-[13px] font-medium text-sidebar-foreground/75">
                {{ $workspaceName }} portal
            </div>

            <nav class="flex-1 space-y-5 overflow-y-auto px-3 py-4" aria-label="Workspace navigation">
                @foreach ($groups as $group)
                    <div class="space-y-1">
                        <p class="px-3 pb-1 text-xs font-medium text-sidebar-foreground/55">
                            {{ $group['label'] }}
                        </p>
                        <div class="space-y-0.5">
                            @foreach ($group['items'] as $item)
                                @php
                                    $patterns = explode('|', $item['routePattern']);
                                    $isActive = request()->routeIs(...$patterns);
                                @endphp
                                <a
                                    href="{{ $item['href'] }}"
                                    @if ($isActive) aria-current="page" @endif
                                    @class([
                                        'flex items-center gap-3 rounded-md border-l-2 px-3 py-2 text-sm transition-colors duration-150 focus-visible:ring-2 focus-visible:ring-sidebar-ring focus-visible:outline-none',
                                        'border-[#FCD116] bg-sidebar-accent font-semibold text-white' => $isActive,
                                        'border-transparent font-medium text-sidebar-foreground/80 hover:bg-sidebar-accent/60 hover:text-white' => ! $isActive,
                                    ])
                                >
                                    <x-geo.icon
                                        :name="$item['icon']"
                                        @class([
                                            'size-4 shrink-0',
                                            'text-[#FCD116]' => $isActive,
                                            'text-sidebar-foreground/65' => ! $isActive,
                                        ])
                                    />
                                    <span class="truncate">{{ $item['title'] }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </nav>

            {{-- Sidebar Bottom User Profile Dropdown --}}
            <div class="relative border-t border-sidebar-border p-3" data-dropdown>
                <button
                    type="button"
                    data-dropdown-trigger
                    aria-expanded="false"
                    aria-haspopup="menu"
                    class="flex w-full cursor-pointer items-center gap-3 rounded-md p-2 text-left transition-colors hover:bg-sidebar-accent focus-visible:ring-2 focus-visible:ring-sidebar-ring focus-visible:outline-none"
                >
                    <span class="flex size-8 shrink-0 items-center justify-center rounded-full border border-sidebar-border bg-sidebar-accent text-xs font-semibold text-white">
                        {{ $initials }}
                    </span>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-medium leading-tight text-white">
                            {{ $user?->name ?? 'Portal user' }}
                        </p>
                        <p class="truncate text-xs text-sidebar-foreground/70">
                            {{ $roleLabel }}
                        </p>
                    </div>
                    <x-geo.icon name="chevrons-up-down" class="size-4 shrink-0 text-sidebar-foreground/60" />
                </button>

                <div
                    data-dropdown-menu
                    role="menu"
                    class="absolute right-3 bottom-full left-3 z-50 mb-2 hidden rounded-md border border-border bg-popover p-1 text-popover-foreground shadow-lg"
                >
                    <div class="px-2.5 py-2">
                        <p class="truncate text-sm font-semibold leading-none text-foreground">{{ $user?->name }}</p>
                        <p class="mt-1 truncate text-xs leading-none text-muted-foreground">{{ $user?->email }}</p>
                        <span class="mt-1.5 inline-block text-xs font-medium text-primary">{{ $roleLabel }}</span>
                    </div>
                    <div class="my-1 h-px bg-border"></div>
                    <a
                        href="{{ route('profile.edit') }}"
                        role="menuitem"
                        class="flex w-full items-center gap-2 rounded-sm px-2.5 py-1.5 text-sm text-foreground transition-colors hover:bg-muted"
                    >
                        <x-geo.icon name="settings" class="size-4 text-muted-foreground" />
                        <span>Account settings</span>
                    </a>
                    <button
                        type="button"
                        role="menuitem"
                        data-theme-toggle
                        class="flex w-full cursor-pointer items-center gap-2 rounded-sm px-2.5 py-1.5 text-left text-sm text-foreground transition-colors hover:bg-muted"
                    >
                        <x-geo.icon name="sun" data-theme-icon="sun" class="hidden size-4 text-amber-400" />
                        <x-geo.icon name="moon" data-theme-icon="moon" class="size-4 text-muted-foreground" />
                        <span>Toggle theme</span>
                    </button>
                    <div class="my-1 h-px bg-border"></div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button
                            type="submit"
                            role="menuitem"
                            class="flex w-full cursor-pointer items-center gap-2 rounded-sm px-2.5 py-1.5 text-left text-sm text-destructive transition-colors hover:bg-muted"
                        >
                            <x-geo.icon name="log-out" class="size-4" />
                            <span>Sign out</span>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        {{-- Mobile Slide-Out Drawer --}}
        <div class="fixed inset-0 z-50 hidden lg:hidden" data-mobile-drawer>
            <div class="fixed inset-0 bg-slate-950/60 backdrop-blur-xs" data-drawer-close></div>
            <div class="relative flex w-72 flex-col border-r border-sidebar-border bg-sidebar text-sidebar-foreground shadow-xl">
                <div class="flex h-[3px] w-full shrink-0">
                    <div class="h-full w-1/3 bg-[#0038A8]"></div>
                    <div class="h-full w-1/3 bg-[#FCD116]"></div>
                    <div class="h-full w-1/3 bg-[#CE1126]"></div>
                </div>

                <div class="flex items-center justify-between border-b border-sidebar-border px-4 py-3.5">
                    <x-geo.app-logo :inverted="true" />
                    <button
                        type="button"
                        data-drawer-close
                        aria-label="Close navigation menu"
                        class="cursor-pointer rounded-md p-1.5 text-sidebar-foreground/75 transition-colors hover:bg-sidebar-accent hover:text-white"
                    >
                        <x-geo.icon name="x" class="size-5" />
                    </button>
                </div>

                <div class="border-b border-sidebar-border/70 px-4 py-2 text-[13px] font-medium text-sidebar-foreground/75">
                    {{ $workspaceName }} portal
                </div>

                <nav class="flex-1 space-y-5 overflow-y-auto px-3 py-4" aria-label="Mobile workspace navigation">
                    @foreach ($groups as $group)
                        <div class="space-y-1">
                            <p class="px-3 pb-1 text-xs font-medium text-sidebar-foreground/55">
                                {{ $group['label'] }}
                            </p>
                            <div class="space-y-0.5">
                                @foreach ($group['items'] as $item)
                                    @php
                                        $patterns = explode('|', $item['routePattern']);
                                        $isActive = request()->routeIs(...$patterns);
                                    @endphp
                                    <a
                                        href="{{ $item['href'] }}"
                                        @if ($isActive) aria-current="page" @endif
                                        @class([
                                            'flex items-center gap-3 rounded-md border-l-2 px-3 py-2 text-sm transition-colors duration-150',
                                            'border-[#FCD116] bg-sidebar-accent font-semibold text-white' => $isActive,
                                            'border-transparent font-medium text-sidebar-foreground/80 hover:bg-sidebar-accent/60 hover:text-white' => ! $isActive,
                                        ])
                                    >
                                        <x-geo.icon
                                            :name="$item['icon']"
                                            @class([
                                                'size-4 shrink-0',
                                                'text-[#FCD116]' => $isActive,
                                                'text-sidebar-foreground/65' => ! $isActive,
                                            ])
                                        />
                                        <span class="truncate">{{ $item['title'] }}</span>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </nav>

                <div class="space-y-1 border-t border-sidebar-border p-3">
                    <a
                        href="{{ route('profile.edit') }}"
                        class="flex w-full items-center gap-2.5 rounded-md px-3 py-2 text-sm font-medium text-sidebar-foreground/85 hover:bg-sidebar-accent hover:text-white"
                    >
                        <x-geo.icon name="settings" class="size-4" />
                        <span>Account settings</span>
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button
                            type="submit"
                            class="flex w-full cursor-pointer items-center gap-2.5 rounded-md px-3 py-2 text-left text-sm font-medium text-rose-300 hover:bg-sidebar-accent hover:text-rose-200"
                        >
                            <x-geo.icon name="log-out" class="size-4" />
                            <span>Sign out</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Main Area --}}
        <div class="flex min-w-0 flex-1 flex-col overflow-hidden">
            <header class="sticky top-0 z-30 flex h-14 shrink-0 items-center justify-between border-b border-border bg-card/95 px-4 backdrop-blur-xs sm:px-6 lg:px-8">
                <div class="flex min-w-0 items-center gap-3">
                    <button
                        type="button"
                        data-drawer-open
                        aria-label="Open navigation menu"
                        class="cursor-pointer rounded-md p-1.5 text-muted-foreground transition-colors hover:bg-muted hover:text-foreground lg:hidden"
                    >
                        <x-geo.icon name="menu" class="size-5" />
                    </button>

                    @if (count($breadcrumbs) > 0)
                        <nav aria-label="Breadcrumb" class="flex min-w-0 items-center gap-1.5 text-[13px] text-muted-foreground">
                            @foreach ($breadcrumbs as $idx => $crumb)
                                @if ($idx > 0)
                                    <x-geo.icon name="chevron-right" class="size-3.5 shrink-0 text-muted-foreground/50" />
                                @endif
                                @if ($idx === count($breadcrumbs) - 1)
                                    <span class="truncate font-semibold text-foreground">{{ $crumb['title'] }}</span>
                                @else
                                    <a href="{{ $crumb['href'] }}" class="truncate transition-colors hover:text-foreground hover:underline">
                                        {{ $crumb['title'] }}
                                    </a>
                                @endif
                            @endforeach
                        </nav>
                    @endif
                </div>

                <div class="flex items-center gap-2">
                    <button
                        type="button"
                        data-theme-toggle
                        aria-label="Toggle color theme"
                        title="Toggle color theme"
                        class="inline-flex size-8 cursor-pointer items-center justify-center rounded-md text-foreground transition-colors hover:bg-muted focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none"
                    >
                        <x-geo.icon name="sun" data-theme-icon="sun" class="hidden size-4 text-amber-400" />
                        <x-geo.icon name="moon" data-theme-icon="moon" class="size-4 text-primary" />
                    </button>
                </div>
            </header>

            <main class="flex-1 overflow-y-auto px-4 py-6 sm:px-6 lg:px-8">
                <div class="mx-auto w-full max-w-[1400px]">
                    @if ($toast)
                        @php
                            $isError = ($toast['type'] ?? 'success') === 'error';
                        @endphp
                        <div
                            data-toast
                            role="status"
                            @class([
                                'mb-5 flex items-center justify-between gap-3 rounded-lg border px-4 py-3 text-sm font-medium shadow-xs',
                                'border-rose-300 bg-rose-50 text-rose-900 dark:border-rose-500/40 dark:bg-rose-500/15 dark:text-rose-200' => $isError,
                                'border-teal-300 bg-teal-50 text-teal-900 dark:border-teal-500/40 dark:bg-teal-500/15 dark:text-teal-200' => ! $isError,
                            ])
                        >
                            <span>{{ $toast['message'] ?? '' }}</span>
                            <button
                                type="button"
                                data-toast-close
                                aria-label="Dismiss notification"
                                class="cursor-pointer rounded-sm p-1 opacity-70 transition-opacity hover:opacity-100"
                            >
                                <x-geo.icon name="x" class="size-4" />
                            </button>
                        </div>
                    @endif

                    {{ $slot }}
                </div>
            </main>
        </div>
    </div>

    {{-- Global Photo Lightbox Dialog --}}
    <dialog id="evidence-lightbox" class="m-auto w-full max-w-2xl rounded-lg border border-border bg-card p-4 text-card-foreground shadow-xl backdrop:bg-slate-950/75">
        <div class="mb-3 flex items-center justify-between gap-2">
            <p class="truncate text-sm font-semibold text-foreground" data-lightbox-caption></p>
            <button
                type="button"
                data-modal-close
                aria-label="Close photo preview"
                class="cursor-pointer rounded-md p-1.5 text-muted-foreground hover:bg-muted hover:text-foreground"
            >
                <x-geo.icon name="x" class="size-4" />
            </button>
        </div>
        <img src="" alt="" data-lightbox-img class="max-h-[75dvh] w-full rounded-md border border-border object-contain bg-muted" />
    </dialog>
</x-layouts.base>
