@php
    use App\Support\GeoUi;

    $breadcrumbs = [
        ['title' => 'Dashboard', 'href' => route('admin.dashboard')],
        ['title' => 'User accounts', 'href' => route('admin.users')],
    ];
@endphp

<x-layouts.app title="User accounts" :breadcrumbs="$breadcrumbs">
    <div class="space-y-6">
        <x-geo.page-header
            title="User accounts"
            description="Manage resident, field staff, and administrator roles across the Loon GeoReport platform."
        >
            <x-slot:actions>
                <button
                    type="button"
                    data-modal-open="create-user-modal"
                    class="inline-flex h-9 cursor-pointer items-center gap-2 rounded-md bg-primary px-4 text-sm font-medium text-primary-foreground shadow-xs transition-colors hover:bg-primary/90"
                >
                    <x-geo.icon name="plus" class="size-4" />
                    <span>Add account</span>
                </button>
            </x-slot:actions>
        </x-geo.page-header>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <x-geo.stat-card label="Total accounts" :value="number_format($counts['total'] ?? 0)" hint="All registered users" icon="users" />
            <x-geo.stat-card label="Citizens" :value="number_format($counts['citizen'] ?? 0)" hint="Public reporters" icon="user-check" />
            <x-geo.stat-card label="Field staff" :value="number_format($counts['staff'] ?? 0)" hint="Dispatched responders" icon="hard-hat" />
            <x-geo.stat-card label="Administrators" :value="number_format($counts['administrator'] ?? 0)" hint="Municipal operators" icon="shield-check" />
        </div>

        <section class="rounded-lg border border-border bg-card text-card-foreground shadow-[0_1px_2px_rgba(15,45,74,0.04)]">
            <div class="px-5 py-4">
                <h2 class="font-display text-base font-semibold tracking-[-0.015em] text-foreground">Account directory</h2>
                <p class="mt-1 text-[13px] text-muted-foreground">Adjust role assignments, assigned barangays, or account standing.</p>
            </div>

            <div class="space-y-4 px-5 pb-5">
                <form method="GET" action="{{ route('admin.users') }}" class="flex flex-col gap-2.5 sm:flex-row sm:items-center">
                    <div class="relative flex-1 sm:max-w-xs">
                        <x-geo.icon name="search" class="pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2 text-muted-foreground" />
                        <input
                            type="search"
                            name="search"
                            value="{{ $filters['search'] ?? '' }}"
                            placeholder="Search name, email, or barangay"
                            class="flex h-9 w-full rounded-md border border-input bg-card py-1.5 pr-3 pl-9 text-sm text-foreground shadow-xs placeholder:text-muted-foreground/80 focus-visible:border-primary focus-visible:ring-2 focus-visible:ring-primary/25 focus-visible:outline-none"
                        />
                    </div>
                    <select
                        name="role"
                        aria-label="Filter by role"
                        onchange="this.form.submit()"
                        class="flex h-9 w-full rounded-md border border-input bg-card px-3 py-1.5 text-sm text-foreground shadow-xs focus-visible:border-primary focus-visible:ring-2 focus-visible:ring-primary/25 focus-visible:outline-none sm:w-44"
                    >
                        <option value="all" @selected(($filters['role'] ?? 'all') === 'all')>All roles</option>
                        @foreach (GeoUi::allRoleMeta() as $rKey => $rMeta)
                            <option value="{{ $rKey }}" @selected(($filters['role'] ?? 'all') === $rKey)>{{ $rMeta['label'] }}</option>
                        @endforeach
                    </select>
                    <button
                        type="submit"
                        class="inline-flex h-9 cursor-pointer items-center justify-center rounded-md border border-input bg-card px-3.5 text-sm font-medium text-foreground shadow-xs hover:bg-muted"
                    >
                        Filter
                    </button>
                    @if (($filters['search'] ?? '') !== '' || ($filters['role'] ?? 'all') !== 'all')
                        <a
                            href="{{ route('admin.users') }}"
                            class="inline-flex h-9 items-center justify-center rounded-md px-2.5 text-sm font-medium text-muted-foreground hover:bg-muted hover:text-foreground"
                        >
                            Reset
                        </a>
                    @endif
                </form>

                @if (empty($usersList))
                    <x-geo.empty-state
                        icon="users"
                        title="No matching accounts"
                        description="Try another search query or role filter."
                    />
                @else
                    <div class="overflow-x-auto rounded-md border border-border">
                        <table class="w-full text-left text-sm">
                            <thead class="border-b border-border bg-muted/40 text-xs font-medium text-muted-foreground">
                                <tr>
                                    <th class="px-4 py-2.5">User</th>
                                    <th class="px-4 py-2.5">Role</th>
                                    <th class="hidden px-4 py-2.5 md:table-cell">Barangay</th>
                                    <th class="hidden px-4 py-2.5 sm:table-cell">Status</th>
                                    <th class="hidden px-4 py-2.5 lg:table-cell">Joined</th>
                                    <th class="px-4 py-2.5 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-border/70">
                                @foreach ($usersList as $u)
                                    @php
                                        $rMeta = GeoUi::roleMeta($u['role']);
                                    @endphp
                                    <tr class="transition-colors hover:bg-muted/30">
                                        <td class="px-4 py-3">
                                            <div class="min-w-0">
                                                <p class="font-medium text-foreground">{{ $u['name'] }}</p>
                                                <p class="truncate text-xs text-muted-foreground">{{ $u['email'] }}</p>
                                            </div>
                                        </td>
                                        <td class="px-4 py-3">
                                            <span class="inline-flex items-center rounded-md border px-2 py-0.5 text-xs font-medium {{ $rMeta['badge'] }}">
                                                {{ $rMeta['label'] }}
                                            </span>
                                        </td>
                                        <td class="hidden px-4 py-3 text-[13px] text-muted-foreground md:table-cell">
                                            {{ $u['barangay'] ?: '—' }}
                                        </td>
                                        <td class="hidden px-4 py-3 sm:table-cell">
                                            <span @class([
                                                'inline-flex items-center gap-1.5 rounded-full border px-2.5 py-0.5 text-xs font-medium',
                                                'border-emerald-200 bg-emerald-50 text-emerald-800 dark:border-emerald-800/70 dark:bg-emerald-950/60 dark:text-emerald-200' => $u['status'] === 'active',
                                                'border-rose-200 bg-rose-50 text-rose-800 dark:border-rose-800/70 dark:bg-rose-950/60 dark:text-rose-200' => $u['status'] !== 'active',
                                            ])>
                                                <span class="size-1.5 rounded-full {{ $u['status'] === 'active' ? 'bg-emerald-600' : 'bg-rose-600' }}"></span>
                                                {{ ucfirst($u['status']) }}
                                            </span>
                                        </td>
                                        <td class="hidden px-4 py-3 text-[13px] tabular-nums text-muted-foreground lg:table-cell">
                                            {{ GeoUi::formatDate($u['joinedAt']) }}
                                        </td>
                                        <td class="px-4 py-3 text-right">
                                            <div class="inline-flex items-center justify-end gap-1.5">
                                                @if ($u['role'] === 'citizen')
                                                    <form method="POST" action="{{ route('admin.users.role', $u['id']) }}">
                                                        @csrf
                                                        @method('PATCH')
                                                        <input type="hidden" name="role" value="staff" />
                                                        <button
                                                            type="submit"
                                                            class="inline-flex h-8 cursor-pointer items-center rounded-md border border-input bg-card px-2.5 text-xs font-medium text-foreground shadow-xs transition-colors hover:bg-muted"
                                                        >
                                                            Promote to Staff
                                                        </button>
                                                    </form>
                                                @endif
                                                <button
                                                    type="button"
                                                    data-edit-user
                                                    data-role-url="{{ route('admin.users.role', $u['id']) }}"
                                                    data-name="{{ $u['name'] }}"
                                                    data-email="{{ $u['email'] }}"
                                                    data-role="{{ $u['role'] }}"
                                                    data-barangay="{{ $u['barangay'] ?? 'Moto Sur (Pob.)' }}"
                                                    data-status="{{ $u['status'] }}"
                                                    class="inline-flex h-8 cursor-pointer items-center gap-1.5 rounded-md border border-input bg-card px-2.5 text-xs font-medium text-foreground shadow-xs transition-colors hover:bg-muted"
                                                >
                                                    <x-geo.icon name="user-cog" class="size-3.5" />
                                                    <span>Edit</span>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </section>
    </div>

    {{-- Create User Modal --}}
    <dialog
        id="create-user-modal"
        class="m-auto w-[calc(100%-2rem)] max-w-md rounded-xl border border-border bg-card p-6 text-card-foreground shadow-xl backdrop:bg-black/55"
    >
        <div class="flex items-start justify-between gap-4">
            <div>
                <h2 class="font-display text-lg font-semibold text-foreground">Create user account</h2>
                <p class="mt-1 text-sm text-muted-foreground">Provision a citizen, field staff, or administrator account.</p>
            </div>
            <button type="button" data-modal-close aria-label="Close dialog" class="inline-flex size-8 cursor-pointer items-center justify-center rounded-md text-muted-foreground hover:bg-muted hover:text-foreground">
                <x-geo.icon name="x" class="size-4" />
            </button>
        </div>

        <form method="POST" action="{{ route('admin.users.store') }}" class="mt-5 space-y-4">
            @csrf

            <div class="space-y-1.5">
                <label for="new-user-name" class="text-sm font-medium text-foreground">Full name</label>
                <input
                    id="new-user-name"
                    type="text"
                    name="name"
                    required
                    placeholder="Juan Dela Cruz"
                    class="flex h-9 w-full rounded-md border border-input bg-card px-3 py-1.5 text-sm text-foreground shadow-xs focus-visible:border-primary focus-visible:ring-2 focus-visible:ring-primary/25 focus-visible:outline-none"
                />
            </div>

            <div class="space-y-1.5">
                <label for="new-user-email" class="text-sm font-medium text-foreground">Email address</label>
                <input
                    id="new-user-email"
                    type="email"
                    name="email"
                    required
                    placeholder="staff@loon.gov.ph"
                    class="flex h-9 w-full rounded-md border border-input bg-card px-3 py-1.5 text-sm text-foreground shadow-xs focus-visible:border-primary focus-visible:ring-2 focus-visible:ring-primary/25 focus-visible:outline-none"
                />
            </div>

            <div class="grid gap-3 sm:grid-cols-2">
                <div class="space-y-1.5">
                    <label for="new-user-role" class="text-sm font-medium text-foreground">Role</label>
                    <select
                        id="new-user-role"
                        name="role"
                        class="flex h-9 w-full rounded-md border border-input bg-card px-3 py-1.5 text-sm text-foreground shadow-xs focus-visible:border-primary focus-visible:ring-2 focus-visible:ring-primary/25 focus-visible:outline-none"
                    >
                        @foreach (GeoUi::allRoleMeta() as $rKey => $rMeta)
                            <option value="{{ $rKey }}">{{ $rMeta['label'] }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="space-y-1.5">
                    <label for="new-user-barangay" class="text-sm font-medium text-foreground">Barangay</label>
                    <select
                        id="new-user-barangay"
                        name="barangay"
                        class="flex h-9 w-full rounded-md border border-input bg-card px-3 py-1.5 text-sm text-foreground shadow-xs focus-visible:border-primary focus-visible:ring-2 focus-visible:ring-primary/25 focus-visible:outline-none"
                    >
                        @foreach ($barangayOptions ?? [] as $brgy)
                            <option value="{{ $brgy->name }}">{{ $brgy->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="space-y-1.5">
                <label for="new-user-password" class="text-sm font-medium text-foreground">Temporary password</label>
                <input
                    id="new-user-password"
                    type="password"
                    name="password"
                    required
                    minlength="8"
                    placeholder="Minimum 8 characters"
                    class="flex h-9 w-full rounded-md border border-input bg-card px-3 py-1.5 text-sm text-foreground shadow-xs focus-visible:border-primary focus-visible:ring-2 focus-visible:ring-primary/25 focus-visible:outline-none"
                />
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button" data-modal-close class="inline-flex h-9 cursor-pointer items-center rounded-md border border-input bg-card px-4 text-sm font-medium text-foreground hover:bg-muted">
                    Cancel
                </button>
                <button type="submit" class="inline-flex h-9 cursor-pointer items-center rounded-md bg-primary px-4 text-sm font-medium text-primary-foreground hover:bg-primary/90">
                    Create account
                </button>
            </div>
        </form>
    </dialog>

    {{-- Edit Role & Status Modal --}}
    <dialog
        id="edit-user-role-modal"
        class="m-auto w-[calc(100%-2rem)] max-w-md rounded-xl border border-border bg-card p-6 text-card-foreground shadow-xl backdrop:bg-black/55"
    >
        <div class="flex items-start justify-between gap-4">
            <div>
                <h2 class="font-display text-lg font-semibold text-foreground">Update account access</h2>
                <p data-user-label class="mt-1 text-sm text-muted-foreground">Account details</p>
            </div>
            <button type="button" data-modal-close aria-label="Close dialog" class="inline-flex size-8 cursor-pointer items-center justify-center rounded-md text-muted-foreground hover:bg-muted hover:text-foreground">
                <x-geo.icon name="x" class="size-4" />
            </button>
        </div>

        <form method="POST" action="" class="mt-5 space-y-4">
            @csrf
            @method('PATCH')

            <div class="space-y-1.5">
                <label for="edit-user-role" class="text-sm font-medium text-foreground">Role</label>
                <select
                    id="edit-user-role"
                    name="role"
                    class="flex h-9 w-full rounded-md border border-input bg-card px-3 py-1.5 text-sm text-foreground shadow-xs focus-visible:border-primary focus-visible:ring-2 focus-visible:ring-primary/25 focus-visible:outline-none"
                >
                    @foreach (GeoUi::allRoleMeta() as $rKey => $rMeta)
                        <option value="{{ $rKey }}">{{ $rMeta['label'] }}</option>
                    @endforeach
                </select>
            </div>

            <div class="space-y-1.5">
                <label for="edit-user-barangay" class="text-sm font-medium text-foreground">Assigned barangay</label>
                <select
                    id="edit-user-barangay"
                    name="barangay"
                    class="flex h-9 w-full rounded-md border border-input bg-card px-3 py-1.5 text-sm text-foreground shadow-xs focus-visible:border-primary focus-visible:ring-2 focus-visible:ring-primary/25 focus-visible:outline-none"
                >
                    @foreach ($barangayOptions ?? [] as $brgy)
                        <option value="{{ $brgy->name }}">{{ $brgy->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="space-y-1.5">
                <label for="edit-user-status" class="text-sm font-medium text-foreground">Account status</label>
                <select
                    id="edit-user-status"
                    name="status"
                    class="flex h-9 w-full rounded-md border border-input bg-card px-3 py-1.5 text-sm text-foreground shadow-xs focus-visible:border-primary focus-visible:ring-2 focus-visible:ring-primary/25 focus-visible:outline-none"
                >
                    <option value="active">Active</option>
                    <option value="suspended">Suspended</option>
                </select>
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button" data-modal-close class="inline-flex h-9 cursor-pointer items-center rounded-md border border-input bg-card px-4 text-sm font-medium text-foreground hover:bg-muted">
                    Cancel
                </button>
                <button type="submit" class="inline-flex h-9 cursor-pointer items-center rounded-md bg-primary px-4 text-sm font-medium text-primary-foreground hover:bg-primary/90">
                    Save changes
                </button>
            </div>
        </form>
    </dialog>
</x-layouts.app>
