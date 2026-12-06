@props([
    'title' => 'Account settings',
])

@php
    $breadcrumbs = [
        ['title' => 'Dashboard', 'href' => route('dashboard')],
        ['title' => 'Settings', 'href' => route('profile.edit')],
    ];

    $navItems = [
        ['title' => 'Profile', 'href' => route('profile.edit'), 'active' => request()->routeIs('profile.edit')],
        ['title' => 'Security', 'href' => route('security.edit'), 'active' => request()->routeIs('security.edit')],
        ['title' => 'Appearance', 'href' => route('appearance.edit'), 'active' => request()->routeIs('appearance.edit')],
    ];
@endphp

<x-layouts.app :title="$title" :breadcrumbs="$breadcrumbs">
    <div class="space-y-6">
        <x-geo.page-header
            title="Account settings"
            description="Manage your profile details, security credentials, and display theme."
        />

        <div class="flex flex-col gap-6 lg:flex-row lg:gap-8">
            <aside class="w-full shrink-0 lg:w-52">
                <nav aria-label="Settings sections" class="flex flex-row gap-1 overflow-x-auto lg:flex-col">
                    @foreach ($navItems as $item)
                        <a
                            href="{{ $item['href'] }}"
                            @if ($item['active']) aria-current="page" @endif
                            @class([
                                'rounded-md px-3 py-2 text-sm font-medium whitespace-nowrap transition-colors duration-150',
                                'bg-primary text-primary-foreground' => $item['active'],
                                'text-muted-foreground hover:bg-muted hover:text-foreground' => ! $item['active'],
                            ])
                        >
                            {{ $item['title'] }}
                        </a>
                    @endforeach
                </nav>
            </aside>

            <div class="max-w-2xl flex-1">
                {{ $slot }}
            </div>
        </div>
    </div>
</x-layouts.app>
