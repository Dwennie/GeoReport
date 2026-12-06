<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Models\ReportComment;
use App\Models\ReportImage;
use App\Models\ReportUpdate;
use App\Support\GeoTransformer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ComplaintController extends Controller
{
    public function dashboard(Request $request): View
    {
        $user = $request->user();

        $assigned = Report::where('assigned_to', $user->id)
            ->with(['category', 'user'])
            ->latest()
            ->get();

        $summaries = $assigned->map(fn (Report $r) => GeoTransformer::toSummary($r))->values()->all();

        return view('staff.dashboard', [
            'assignedComplaintsList' => $summaries,
            'staffStats' => [
                'total' => $assigned->count(),
                'newAssignments' => $assigned->where('status', 'assigned')->count(),
                'inProgress' => $assigned->where('status', 'in_progress')->count(),
                'resolved' => $assigned->whereIn('status', ['resolved', 'closed'])->count(),
                'urgent' => $assigned->where('priority', 'urgent')->count(),
            ],
        ]);
    }

    public function index(Request $request): View
    {
        $user = $request->user();
        $search = trim((string) $request->query('search', ''));
        $status = (string) $request->query('status', 'all');

        $allCounts = Report::where('assigned_to', $user->id)
            ->selectRaw('status, count(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status');

        $counts = [
            'total' => (int) $allCounts->sum(),
            'assigned' => (int) ($allCounts['assigned'] ?? 0),
            'inProgress' => (int) ($allCounts['in_progress'] ?? 0),
            'resolved' => (int) ($allCounts['resolved'] ?? 0) + (int) ($allCounts['closed'] ?? 0),
        ];

        $query = Report::where('assigned_to', $user->id)
            ->with(['category', 'user'])
            ->latest();

        if ($status !== '' && $status !== 'all') {
            $query->where('status', $status);
        }

        if ($search !== '') {
            $like = '%'.$search.'%';
            $query->where(function ($q) use ($like) {
                $q->where('title', 'like', $like)
                    ->orWhere('reference_number', 'like', $like)
                    ->orWhere('barangay', 'like', $like);
            });
        }

        $paginator = $query->paginate(8)->withQueryString();
        $summaries = $paginator->getCollection()
            ->map(fn (Report $r) => GeoTransformer::toSummary($r))
            ->values()
            ->all();

        return view('staff.complaints.index', [
            'assignedComplaintsList' => $summaries,
            'paginator' => $paginator,
            'counts' => $counts,
            'filters' => [
                'search' => $search,
                'status' => $status,
            ],
        ]);
    }

    public function show(Request $request, int $id): View
    {
        $report = Report::where('assigned_to', $request->user()->id)
            ->with(['category', 'user', 'assignedStaff', 'images', 'updates.user', 'comments.user'])
            ->findOrFail($id);

        return view('staff.complaints.show', [
            'complaintId' => $id,
            'complaintData' => GeoTransformer::toDetail($report),
        ]);
    }

    public function updateStatus(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'status' => 'required|in:assigned,in_progress,resolved,closed',
            'remarks' => 'nullable|string|max:500',
            'photos' => 'nullable|array|max:5',
            'photos.*' => 'image|mimes:jpg,jpeg,png,webp,gif|max:10240',
        ]);

        $user = $request->user();
        $report = Report::where('assigned_to', $user->id)->findOrFail($id);
        $oldStatus = $report->status;
        $newStatus = $validated['status'];

        $report->status = $newStatus;
        if ($newStatus === 'resolved') {
            $report->resolved_at = now();
        }
        $report->save();

        $statusLabel = ucfirst(str_replace('_', ' ', $newStatus));

        ReportUpdate::create([
            'report_id' => $report->id,
            'user_id' => $user->id,
            'old_status' => $oldStatus,
            'new_status' => $newStatus,
            'remarks' => $validated['remarks'] ?? "Status updated by field staff to {$statusLabel}.",
        ]);

        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                $path = $photo->store('reports/resolution', 'public');
                ReportImage::create([
                    'report_id' => $report->id,
                    'image_path' => $path,
                    'original_filename' => $photo->getClientOriginalName(),
                    'kind' => 'resolution',
                    'uploaded_by' => $user->id,
                ]);
            }
        }

        return back()
            ->with('toast', [
                'type' => 'success',
                'message' => "Report #{$report->reference_number} marked as {$statusLabel}.",
            ])
            ->with('success', "Complaint status updated to {$statusLabel}.");
    }

    public function addNote(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'comment' => 'required|string|min:3|max:2000',
            'is_internal' => 'nullable|boolean',
        ]);

        $user = $request->user();
        $report = Report::where('assigned_to', $user->id)->findOrFail($id);

        ReportComment::create([
            'report_id' => $report->id,
            'user_id' => $user->id,
            'comment' => trim($validated['comment']),
            'is_internal' => $request->boolean('is_internal'),
        ]);

        return back()
            ->with('toast', ['type' => 'success', 'message' => 'Case note saved.'])
            ->with('success', 'Case note recorded.');
    }

    public function map(Request $request): View
    {
        $user = $request->user();
        $status = (string) $request->query('status', 'all');

        $assigned = Report::where('assigned_to', $user->id)
            ->with('category')
            ->latest()
            ->get();

        $totalCount = $assigned->count();

        $filtered = $assigned->filter(function (Report $r) use ($status) {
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
            'barangay' => $r->barangay,
            'address' => $r->address,
        ])->values()->all();

        return view('staff.map', [
            'mapPointsList' => $points,
            'totalCount' => $totalCount,
            'filters' => [
                'status' => $status,
            ],
        ]);
    }

    public function history(Request $request): View
    {
        $user = $request->user();
        $search = trim((string) $request->query('search', ''));

        $baseQuery = Report::where('assigned_to', $user->id)
            ->whereIn('status', ['resolved', 'closed']);

        $totalCompleted = (clone $baseQuery)->count();

        $query = (clone $baseQuery)
            ->with(['category', 'user'])
            ->latest('resolved_at');

        if ($search !== '') {
            $like = '%'.$search.'%';
            $query->where(function ($q) use ($like) {
                $q->where('title', 'like', $like)
                    ->orWhere('reference_number', 'like', $like)
                    ->orWhere('barangay', 'like', $like);
            });
        }

        $paginator = $query->paginate(8)->withQueryString();
        $summaries = $paginator->getCollection()
            ->map(fn (Report $r) => GeoTransformer::toSummary($r))
            ->values()
            ->all();

        return view('staff.history', [
            'resolvedComplaintsList' => $summaries,
            'paginator' => $paginator,
            'totalCompleted' => $totalCompleted,
            'search' => $search,
        ]);
    }
}
