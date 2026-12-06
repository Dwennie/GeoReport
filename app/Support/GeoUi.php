<?php

namespace App\Support;

use Carbon\Carbon;

class GeoUi
{
    public static function workspaceName(string $role): string
    {
        return match ($role) {
            'administrator' => 'Administration',
            'staff' => 'Field operations',
            default => 'Community',
        };
    }

    public static function homeUrl(string $role): string
    {
        return match ($role) {
            'administrator' => route('admin.dashboard'),
            'staff' => route('staff.dashboard'),
            default => route('citizen.dashboard'),
        };
    }

    /**
     * @return list<array{label: string, items: list<array{title: string, href: string, routePattern: string, icon: string}>}>
     */
    public static function navigationFor(string $role): array
    {
        return match ($role) {
            'administrator' => [
                [
                    'label' => 'Administration',
                    'items' => [
                        [
                            'title' => 'Dashboard',
                            'href' => route('admin.dashboard'),
                            'routePattern' => 'admin.dashboard',
                            'icon' => 'layout-grid',
                        ],
                        [
                            'title' => 'All reports',
                            'href' => route('admin.complaints.index'),
                            'routePattern' => 'admin.complaints.*',
                            'icon' => 'file-text',
                        ],
                        [
                            'title' => 'GIS map',
                            'href' => route('admin.map'),
                            'routePattern' => 'admin.map',
                            'icon' => 'map',
                        ],
                        [
                            'title' => 'Assignments',
                            'href' => route('admin.assignments'),
                            'routePattern' => 'admin.assignments',
                            'icon' => 'user-check',
                        ],
                    ],
                ],
                [
                    'label' => 'Configuration',
                    'items' => [
                        [
                            'title' => 'Categories',
                            'href' => route('admin.categories'),
                            'routePattern' => 'admin.categories*',
                            'icon' => 'tags',
                        ],
                        [
                            'title' => 'Barangays',
                            'href' => route('admin.barangays'),
                            'routePattern' => 'admin.barangays*',
                            'icon' => 'map-pin',
                        ],
                        [
                            'title' => 'Users',
                            'href' => route('admin.users'),
                            'routePattern' => 'admin.users*',
                            'icon' => 'users',
                        ],
                        [
                            'title' => 'Analytics',
                            'href' => route('admin.analytics'),
                            'routePattern' => 'admin.analytics',
                            'icon' => 'trending-up',
                        ],
                        [
                            'title' => 'Settings',
                            'href' => route('admin.settings'),
                            'routePattern' => 'admin.settings*',
                            'icon' => 'settings',
                        ],
                    ],
                ],
            ],
            'staff' => [
                [
                    'label' => 'Field operations',
                    'items' => [
                        [
                            'title' => 'Dashboard',
                            'href' => route('staff.dashboard'),
                            'routePattern' => 'staff.dashboard',
                            'icon' => 'layout-grid',
                        ],
                        [
                            'title' => 'Assigned reports',
                            'href' => route('staff.complaints.index'),
                            'routePattern' => 'staff.complaints.*',
                            'icon' => 'clipboard-list',
                        ],
                        [
                            'title' => 'Field map',
                            'href' => route('staff.map'),
                            'routePattern' => 'staff.map',
                            'icon' => 'map',
                        ],
                        [
                            'title' => 'History',
                            'href' => route('staff.history'),
                            'routePattern' => 'staff.history',
                            'icon' => 'history',
                        ],
                    ],
                ],
                [
                    'label' => 'Account',
                    'items' => [
                        [
                            'title' => 'Profile',
                            'href' => route('profile.edit'),
                            'routePattern' => 'profile.*',
                            'icon' => 'settings',
                        ],
                    ],
                ],
            ],
            default => [
                [
                    'label' => 'Community',
                    'items' => [
                        [
                            'title' => 'Dashboard',
                            'href' => route('citizen.dashboard'),
                            'routePattern' => 'citizen.dashboard',
                            'icon' => 'layout-grid',
                        ],
                        [
                            'title' => 'Report a concern',
                            'href' => route('citizen.complaints.create'),
                            'routePattern' => 'citizen.complaints.create',
                            'icon' => 'plus',
                        ],
                        [
                            'title' => 'My reports',
                            'href' => route('citizen.complaints.index'),
                            'routePattern' => 'citizen.complaints.index|citizen.complaints.show',
                            'icon' => 'inbox',
                        ],
                        [
                            'title' => 'Community map',
                            'href' => route('citizen.map'),
                            'routePattern' => 'citizen.map',
                            'icon' => 'map',
                        ],
                        [
                            'title' => 'Notifications',
                            'href' => route('citizen.notifications'),
                            'routePattern' => 'citizen.notifications',
                            'icon' => 'bell',
                        ],
                    ],
                ],
            ],
        };
    }

    /**
     * @return array{label: string, badge: string, dot: string, pin: string, step: int}
     */
    public static function statusMeta(string $status): array
    {
        return self::allStatusMeta()[$status] ?? [
            'label' => ucfirst(str_replace('_', ' ', $status)),
            'badge' => 'border-border text-foreground',
            'dot' => 'bg-muted-foreground',
            'pin' => '#64748b',
            'step' => 0,
        ];
    }

    /**
     * @return array<string, array{label: string, badge: string, dot: string, pin: string, step: int}>
     */
    public static function allStatusMeta(): array
    {
        return [
            'pending' => [
                'label' => 'Pending review',
                'badge' => 'border-amber-300 bg-amber-50 text-amber-900 dark:border-amber-500/40 dark:bg-amber-500/15 dark:text-amber-200',
                'dot' => 'bg-amber-600 dark:bg-amber-400',
                'pin' => '#b45309',
                'step' => 1,
            ],
            'approved' => [
                'label' => 'Approved',
                'badge' => 'border-sky-300 bg-sky-50 text-sky-900 dark:border-sky-500/40 dark:bg-sky-500/15 dark:text-sky-200',
                'dot' => 'bg-sky-600 dark:bg-sky-400',
                'pin' => '#0369a1',
                'step' => 2,
            ],
            'assigned' => [
                'label' => 'Assigned',
                'badge' => 'border-indigo-300 bg-indigo-50 text-indigo-900 dark:border-indigo-500/40 dark:bg-indigo-500/15 dark:text-indigo-200',
                'dot' => 'bg-indigo-600 dark:bg-indigo-400',
                'pin' => '#4338ca',
                'step' => 3,
            ],
            'in_progress' => [
                'label' => 'Under investigation',
                'badge' => 'border-cyan-300 bg-cyan-50 text-cyan-900 dark:border-cyan-500/40 dark:bg-cyan-500/15 dark:text-cyan-200',
                'dot' => 'bg-cyan-700 dark:bg-cyan-400',
                'pin' => '#0e7490',
                'step' => 4,
            ],
            'resolved' => [
                'label' => 'Resolved',
                'badge' => 'border-teal-300 bg-teal-50 text-teal-900 dark:border-teal-500/40 dark:bg-teal-500/15 dark:text-teal-200',
                'dot' => 'bg-teal-700 dark:bg-teal-400',
                'pin' => '#0f766e',
                'step' => 5,
            ],
            'closed' => [
                'label' => 'Closed',
                'badge' => 'border-slate-300 bg-slate-100 text-slate-800 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-200',
                'dot' => 'bg-slate-500 dark:bg-slate-400',
                'pin' => '#64748b',
                'step' => 6,
            ],
            'rejected' => [
                'label' => 'Rejected',
                'badge' => 'border-rose-300 bg-rose-50 text-rose-900 dark:border-rose-500/40 dark:bg-rose-500/15 dark:text-rose-200',
                'dot' => 'bg-rose-600 dark:bg-rose-400',
                'pin' => '#be123c',
                'step' => 0,
            ],
        ];
    }

    /**
     * @return array{label: string, badge: string, dot: string}
     */
    public static function priorityMeta(string $priority): array
    {
        return self::allPriorityMeta()[$priority] ?? [
            'label' => ucfirst($priority),
            'badge' => 'border-border text-foreground',
            'dot' => 'bg-muted-foreground',
        ];
    }

    /**
     * @return array<string, array{label: string, badge: string, dot: string}>
     */
    public static function allPriorityMeta(): array
    {
        return [
            'low' => [
                'label' => 'Low',
                'badge' => 'border-border bg-muted/50 text-muted-foreground',
                'dot' => 'bg-slate-400',
            ],
            'medium' => [
                'label' => 'Medium',
                'badge' => 'border-sky-300 bg-sky-50/70 text-sky-900 dark:border-sky-500/40 dark:bg-sky-500/10 dark:text-sky-200',
                'dot' => 'bg-sky-600 dark:bg-sky-400',
            ],
            'high' => [
                'label' => 'High',
                'badge' => 'border-amber-300 bg-amber-50/70 text-amber-900 dark:border-amber-500/40 dark:bg-amber-500/10 dark:text-amber-200',
                'dot' => 'bg-amber-600 dark:bg-amber-400',
            ],
            'urgent' => [
                'label' => 'Urgent',
                'badge' => 'border-rose-300 bg-rose-50/80 text-rose-900 dark:border-rose-500/40 dark:bg-rose-500/15 dark:text-rose-200',
                'dot' => 'bg-rose-600 dark:bg-rose-400',
            ],
        ];
    }

    /**
     * @return array{label: string, badge: string}
     */
    public static function roleMeta(string $role): array
    {
        return self::allRoleMeta()[$role] ?? [
            'label' => ucfirst($role),
            'badge' => 'border-border bg-muted text-foreground/80',
        ];
    }

    /**
     * @return array<string, array{label: string, badge: string}>
     */
    public static function allRoleMeta(): array
    {
        return [
            'administrator' => [
                'label' => 'Administrator',
                'badge' => 'border-primary/30 bg-primary/10 text-primary dark:border-primary/40 dark:bg-primary/15 dark:text-primary',
            ],
            'staff' => [
                'label' => 'Staff',
                'badge' => 'border-teal-300 bg-teal-50 text-teal-900 dark:border-teal-500/40 dark:bg-teal-500/15 dark:text-teal-200',
            ],
            'citizen' => [
                'label' => 'Citizen',
                'badge' => 'border-border bg-muted text-foreground/80',
            ],
        ];
    }

    /**
     * @return list<string>
     */
    public static function complaintLifecycle(): array
    {
        return ['pending', 'approved', 'assigned', 'in_progress', 'resolved', 'closed'];
    }

    /**
     * @return list<string>
     */
    public static function complaintStatuses(): array
    {
        return ['pending', 'approved', 'assigned', 'in_progress', 'resolved', 'closed', 'rejected'];
    }

    public static function formatDate(?string $iso): string
    {
        if (! $iso) {
            return '—';
        }

        try {
            return Carbon::parse($iso)->format('M j, Y');
        } catch (\Throwable) {
            return '—';
        }
    }

    public static function formatDateTime(?string $iso): string
    {
        if (! $iso) {
            return '—';
        }

        try {
            return Carbon::parse($iso)->format('M j, Y, g:i A');
        } catch (\Throwable) {
            return '—';
        }
    }

    public static function formatRelative(?string $iso): string
    {
        if (! $iso) {
            return '—';
        }

        try {
            return Carbon::parse($iso)->diffForHumans();
        } catch (\Throwable) {
            return '—';
        }
    }

    public static function formatCoordinates(float $lat, float $lng): string
    {
        return number_format($lat, 5).', '.number_format($lng, 5);
    }
}
