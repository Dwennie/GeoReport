<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barangay;
use App\Models\Category;
use App\Models\Report;
use App\Models\ReportUpdate;
use App\Models\User;
use App\Support\GeoCatalog;
use App\Support\GeoTransformer;
use App\Support\PlatformSettings;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class ComplaintController extends Controller
{
    public function dashboard(): View
    {
        $all = Report::with(['category', 'user', 'assignedStaff'])->latest()->get();
        $pending = $all->where('status', 'pending');

        $summaries = $all->map(fn (Report $r) => GeoTransformer::toSummary($r))->values()->all();
        $pendingSummaries = $pending->map(fn (Report $r) => GeoTransformer::toSummary($r))->values()->all();

        $resolved = $all->whereIn('status', ['resolved', 'closed']);
        $totalCount = $all->count();
        $resolvedCount = $resolved->count();
        $resolutionRate = $totalCount > 0 ? round(($resolvedCount / $totalCount) * 100) : 0;

        $categoriesBreakdown = Category::withCount('reports')
            ->orderByDesc('reports_count')
            ->get()
            ->map(fn (Category $c) => [
                'label' => $c->name,
                'value' => $c->reports_count,
            ])
            ->values()
            ->all();

        $monthlyTrend = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $monthLabel = $month->format('M');
            $submittedInMonth = $all->filter(fn (Report $r) => $r->created_at && $r->created_at->format('Y-m') === $month->format('Y-m'))->count();
            $resolvedInMonth = $resolved->filter(fn (Report $r) => $r->updated_at && $r->updated_at->format('Y-m') === $month->format('Y-m'))->count();

            $monthlyTrend[] = [
                'label' => $monthLabel,
                'submitted' => $submittedInMonth,
                'resolved' => $resolvedInMonth,
            ];
        }

        return view('admin.dashboard', [
            'allComplaintsList' => $summaries,
            'reviewQueueList' => $pendingSummaries,
            'totals' => [
                'total' => $totalCount,
                'pending' => $pending->count(),
                'assigned' => $all->where('status', 'assigned')->count(),
                'inProgress' => $all->where('status', 'in_progress')->count(),
                'resolved' => $resolvedCount,
                'resolutionRate' => $resolutionRate,
                'avgResolutionDays' => $this->averageResolutionDays($resolved),
            ],
            'categoriesBreakdown' => $categoriesBreakdown,
            'monthlyTrend' => $monthlyTrend,
        ]);
    }

    public function index(Request $request): View
    {
        GeoCatalog::ensureSeeded();

        $search = trim((string) $request->query('search', ''));
        $status = (string) $request->query('status', 'all');
        $category = (string) $request->query('category', 'all');
        $barangay = (string) $request->query('barangay', 'all');
        $priority = (string) $request->query('priority', 'all');

        $allCounts = Report::query()
            ->selectRaw('status, count(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status');

        $totalRegistry = (int) $allCounts->sum();
        $counts = [
            'total' => $totalRegistry,
            'pending' => (int) ($allCounts['pending'] ?? 0),
            'inField' => (int) ($allCounts['assigned'] ?? 0) + (int) ($allCounts['in_progress'] ?? 0),
            'resolved' => (int) ($allCounts['resolved'] ?? 0) + (int) ($allCounts['closed'] ?? 0),
        ];

        $query = Report::with(['category', 'user', 'assignedStaff'])->latest();

        if ($status !== '' && $status !== 'all') {
            $query->where('status', $status);
        }

        if ($category !== '' && $category !== 'all') {
            $query->where('category_id', (int) $category);
        }

        if ($barangay !== '' && $barangay !== 'all') {
            $query->where('barangay', $barangay);
        }

        if ($priority !== '' && $priority !== 'all') {
            $query->where('priority', $priority);
        }

        if ($search !== '') {
            $like = '%'.$search.'%';
            $query->where(function ($q) use ($like) {
                $q->where('title', 'like', $like)
                    ->orWhere('reference_number', 'like', $like)
                    ->orWhere('barangay', 'like', $like)
                    ->orWhereHas('user', fn ($u) => $u->where('name', 'like', $like));
            });
        }

        $paginator = $query->paginate(10)->withQueryString();
        $complaintsList = $paginator->getCollection()
            ->map(fn (Report $r) => GeoTransformer::toSummary($r))
            ->values()
            ->all();

        return view('admin.complaints.index', [
            'complaintsList' => $complaintsList,
            'paginator' => $paginator,
            'counts' => $counts,
            'categories' => Category::orderBy('name')->get(['id', 'name']),
            'barangays' => Barangay::orderBy('name')->pluck('name')->all(),
            'filters' => [
                'search' => $search,
                'status' => $status,
                'category' => $category,
                'barangay' => $barangay,
                'priority' => $priority,
            ],
        ]);
    }

    public function show(int $id): View
    {
        $report = Report::with(['category', 'user', 'assignedStaff', 'images', 'updates.user', 'comments.user'])
            ->findOrFail($id);

        $staffMembers = $this->activeStaffMembers();

        return view('admin.complaints.show', [
            'complaintId' => $id,
            'complaintData' => GeoTransformer::toDetail($report),
            'staffOptions' => $staffMembers,
        ]);
    }

    public function approve(Request $request, int $id): RedirectResponse
    {
        $report = Report::findOrFail($id);
        $user = $request->user();

        $oldStatus = $report->status;
        $report->status = 'approved';
        $report->is_public = true;
        $report->save();

        ReportUpdate::create([
            'report_id' => $report->id,
            'user_id' => $user->id,
            'old_status' => $oldStatus,
            'new_status' => 'approved',
            'remarks' => $request->input('remarks', 'Approved by Local Government Unit for action.'),
        ]);

        return back()
            ->with('toast', ['type' => 'success', 'message' => "Report #{$report->reference_number} approved."])
            ->with('success', "Report #{$report->reference_number} approved.");
    }

    public function reject(Request $request, int $id): RedirectResponse
    {
        $report = Report::findOrFail($id);
        $user = $request->user();

        $oldStatus = $report->status;
        $report->status = 'rejected';
        $report->is_public = false;
        $report->save();

        ReportUpdate::create([
            'report_id' => $report->id,
            'user_id' => $user->id,
            'old_status' => $oldStatus,
            'new_status' => 'rejected',
            'remarks' => $request->input('remarks', 'Report rejected: Outside LGU jurisdiction or insufficient evidence.'),
        ]);

        return back()
            ->with('toast', ['type' => 'success', 'message' => "Report #{$report->reference_number} rejected."])
            ->with('success', "Report #{$report->reference_number} rejected.");
    }

    public function assign(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'staff_id' => 'required|exists:users,id',
            'remarks' => 'nullable|string|max:500',
        ]);

        $report = Report::findOrFail($id);
        $user = $request->user();
        $staff = User::query()->findOrFail((int) $validated['staff_id']);

        if (! $staff->isStaff()) {
            return back()->with('toast', [
                'type' => 'error',
                'message' => 'Only Field Staff accounts can be assigned to reports.',
            ]);
        }

        $oldStatus = $report->status;
        $report->assigned_to = $staff->id;
        $report->status = 'assigned';
        $report->save();

        ReportUpdate::create([
            'report_id' => $report->id,
            'user_id' => $user->id,
            'old_status' => $oldStatus,
            'new_status' => 'assigned',
            'remarks' => $validated['remarks'] ?? "Assigned to {$staff->name} for ocular inspection and action.",
        ]);

        return back()
            ->with('toast', ['type' => 'success', 'message' => "Report #{$report->reference_number} assigned to {$staff->name}."])
            ->with('success', "Report #{$report->reference_number} assigned to {$staff->name}.");
    }

    public function close(Request $request, int $id): RedirectResponse
    {
        $report = Report::findOrFail($id);
        $user = $request->user();

        $oldStatus = $report->status;
        $report->status = 'closed';
        $report->resolved_at ??= now();
        $report->save();

        ReportUpdate::create([
            'report_id' => $report->id,
            'user_id' => $user->id,
            'old_status' => $oldStatus,
            'new_status' => 'closed',
            'remarks' => $request->input('remarks', 'Resolution verified and case closed by Administrator.'),
        ]);

        return back()
            ->with('toast', ['type' => 'success', 'message' => "Report #{$report->reference_number} closed."])
            ->with('success', "Report #{$report->reference_number} closed.");
    }

    public function bulkStatus(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ids' => 'required|array|min:1',
            'ids.*' => 'integer|exists:reports,id',
            'action' => 'required|in:approve,reject',
        ]);

        $user = $request->user();
        $newStatus = $validated['action'] === 'approve' ? 'approved' : 'rejected';
        $isPublic = $newStatus === 'approved';
        $remarks = $newStatus === 'approved'
            ? 'Approved by Local Government Unit via batch review.'
            : 'Rejected by Local Government Unit via batch review.';

        $reports = Report::whereIn('id', $validated['ids'])->get();

        foreach ($reports as $report) {
            $oldStatus = $report->status;
            $report->status = $newStatus;
            $report->is_public = $isPublic;
            $report->save();

            ReportUpdate::create([
                'report_id' => $report->id,
                'user_id' => $user->id,
                'old_status' => $oldStatus,
                'new_status' => $newStatus,
                'remarks' => $remarks,
            ]);
        }

        $count = $reports->count();
        $verb = $newStatus === 'approved' ? 'approved' : 'rejected';

        return back()->with('toast', [
            'type' => 'success',
            'message' => "{$count} ".($count === 1 ? 'report' : 'reports')." {$verb}.",
        ]);
    }

    public function map(Request $request): View
    {
        GeoCatalog::ensureSeeded();

        $category = (string) $request->query('category', 'all');
        $status = (string) $request->query('status', 'all');

        $allReports = Report::with('category')->latest()->get();
        $totalCount = $allReports->count();

        $filtered = $allReports->filter(function (Report $r) use ($category, $status) {
            if ($category !== '' && $category !== 'all' && (string) $r->category_id !== $category) {
                return false;
            }
            if ($status !== '' && $status !== 'all' && $r->status !== $status) {
                return false;
            }

            return true;
        });

        $points = $filtered->map(fn (Report $r) => [
            'id' => $r->id,
            'reference' => $r->reference_number,
            'title' => $r->title,
            'label' => "{$r->reference_number} — {$r->title}",
            'latitude' => (float) $r->latitude,
            'longitude' => (float) $r->longitude,
            'status' => $r->status,
            'color' => $r->category->color ?? '#0F2D4A',
            'categoryId' => $r->category_id,
            'barangay' => $r->barangay,
            'address' => $r->address,
            'submittedAt' => $r->created_at?->toISOString() ?? now()->toISOString(),
        ])->values()->all();

        return view('admin.map', [
            'mapPointsList' => $points,
            'totalCount' => $totalCount,
            'categories' => Category::orderBy('name')->get(['id', 'name']),
            'filters' => [
                'category' => $category,
                'status' => $status,
            ],
        ]);
    }

    public function assignments(): View
    {
        $staffMembers = $this->activeStaffMembers();

        $allReports = Report::with(['category', 'assignedStaff'])->latest()->get();
        $summaries = $allReports->map(fn (Report $r) => GeoTransformer::toSummary($r))->values()->all();

        return view('admin.assignments', [
            'staffList' => $staffMembers,
            'complaintsList' => $summaries,
        ]);
    }

    public function analytics(): View
    {
        $all = Report::with(['category'])->latest()->get();
        $resolved = $all->whereIn('status', ['resolved', 'closed']);
        $totalCount = $all->count();
        $resolvedCount = $resolved->count();
        $resolutionRate = $totalCount > 0 ? round(($resolvedCount / $totalCount) * 100) : 0;

        $categoriesBreakdown = Category::withCount('reports')
            ->orderByDesc('reports_count')
            ->get()
            ->map(fn (Category $c) => [
                'label' => $c->name,
                'value' => $c->reports_count,
            ])
            ->values()
            ->all();

        $monthlyTrend = [];
        for ($i = 11; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $monthLabel = $month->format('M');
            $submittedInMonth = $all->filter(fn (Report $r) => $r->created_at && $r->created_at->format('Y-m') === $month->format('Y-m'))->count();
            $resolvedInMonth = $resolved->filter(fn (Report $r) => $r->updated_at && $r->updated_at->format('Y-m') === $month->format('Y-m'))->count();

            $monthlyTrend[] = [
                'label' => $monthLabel,
                'submitted' => $submittedInMonth,
                'resolved' => $resolvedInMonth,
            ];
        }

        $byBarangay = $all->groupBy('barangay')
            ->map(fn ($group, $name) => [
                'label' => $name,
                'value' => $group->count(),
            ])
            ->sortByDesc('value')
            ->values()
            ->take(5)
            ->all();

        $byPriority = [
            ['label' => 'Low', 'value' => $all->where('priority', 'low')->count()],
            ['label' => 'Medium', 'value' => $all->where('priority', 'medium')->count()],
            ['label' => 'High', 'value' => $all->where('priority', 'high')->count()],
            ['label' => 'Urgent', 'value' => $all->where('priority', 'urgent')->count()],
        ];

        return view('admin.analytics', [
            'totals' => [
                'total' => $totalCount,
                'pending' => $all->where('status', 'pending')->count(),
                'assigned' => $all->where('status', 'assigned')->count(),
                'inProgress' => $all->where('status', 'in_progress')->count(),
                'resolved' => $resolvedCount,
                'resolutionRate' => $resolutionRate,
                'avgResolutionDays' => $this->averageResolutionDays($resolved),
            ],
            'analyticsData' => [
                'monthlyTrend' => $monthlyTrend,
                'byCategory' => $categoriesBreakdown,
                'byBarangay' => $byBarangay,
                'byPriority' => $byPriority,
            ],
        ]);
    }

    public function settings(): View
    {
        return view('admin.settings', [
            'settingsData' => PlatformSettings::all(),
        ]);
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'platformName' => 'required|string|max:120',
            'supportEmail' => 'required|email|max:120',
            'maxPhotos' => 'required|integer|min:1|max:10',
            'autoAssignRadius' => 'required|numeric|min:0.5|max:50',
            'mapLatitude' => 'required|numeric|between:-90,90',
            'mapLongitude' => 'required|numeric|between:-180,180',
            'mapZoom' => 'required|integer|min:8|max:18',
        ]);

        $payload = [
            'platformName' => trim($validated['platformName']),
            'supportEmail' => trim($validated['supportEmail']),
            'maxPhotos' => (int) $validated['maxPhotos'],
            'autoAssignRadius' => round((float) $validated['autoAssignRadius'], 2),
            'mapLatitude' => round((float) $validated['mapLatitude'], 6),
            'mapLongitude' => round((float) $validated['mapLongitude'], 6),
            'mapZoom' => (int) $validated['mapZoom'],
        ];

        PlatformSettings::save($payload);

        return back()
            ->with('toast', ['type' => 'success', 'message' => 'Platform settings saved.'])
            ->with('success', 'Platform settings saved.');
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function activeStaffMembers(): array
    {
        return array_values(
            User::query()
                ->where('status', 'active')
                ->where(function ($query) {
                    $query->where('role', 'staff')
                        ->orWhereHas('roles', fn ($q) => $q->where('name', 'staff'));
                })
                ->orderBy('name')
                ->get()
                ->map(fn (User $u) => GeoTransformer::toStaff($u))
                ->all(),
        );
    }

    /**
     * @param  Collection<int, Report>  $resolved
     */
    private function averageResolutionDays($resolved): float
    {
        $durations = $resolved
            ->filter(fn (Report $r) => $r->created_at !== null && ($r->resolved_at !== null || $r->updated_at !== null))
            ->map(function (Report $r) {
                $end = $r->resolved_at ?? $r->updated_at;

                return max(0, $r->created_at->diffInHours($end) / 24);
            });

        if ($durations->isEmpty()) {
            return 0;
        }

        return round((float) $durations->avg(), 1);
    }
}
