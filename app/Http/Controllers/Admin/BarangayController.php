<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barangay;
use App\Models\Report;
use App\Models\User;
use App\Support\GeoCatalog;
use App\Support\GeoTransformer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;

class BarangayController extends Controller
{
    public function index(Request $request): View
    {
        GeoCatalog::ensureSeeded();

        $search = trim((string) $request->query('search', ''));
        $sector = (string) $request->query('sector', 'all');

        $reportCounts = Report::query()
            ->selectRaw('barangay, count(*) as aggregate')
            ->groupBy('barangay')
            ->pluck('aggregate', 'barangay')
            ->map(fn ($v) => (int) $v)
            ->all();

        $geoMeta = GeoCatalog::officialBarangaysMeta();

        $allBarangays = Barangay::orderBy('name')
            ->get()
            ->map(fn (Barangay $b) => GeoTransformer::toBarangay($b, $reportCounts, $geoMeta));

        $availableSectors = collect(GeoCatalog::sectors())
            ->merge($allBarangays->pluck('district')->filter())
            ->unique()
            ->values()
            ->all();

        $filtered = $allBarangays->filter(function (array $item) use ($search, $sector) {
            if ($sector !== '' && $sector !== 'all' && ($item['district'] ?? '') !== $sector) {
                return false;
            }
            if ($search !== '') {
                $needle = mb_strtolower($search);
                $haystacks = [
                    mb_strtolower((string) ($item['name'] ?? '')),
                    mb_strtolower((string) ($item['district'] ?? '')),
                    mb_strtolower((string) ($item['psgcCode'] ?? '')),
                ];

                return collect($haystacks)->contains(fn ($h) => str_contains($h, $needle));
            }

            return true;
        })->values();

        $perPage = 15;
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $pagedItems = $filtered->slice(($currentPage - 1) * $perPage, $perPage)->values()->all();
        $paginator = new LengthAwarePaginator(
            $pagedItems,
            $filtered->count(),
            $perPage,
            $currentPage,
            ['path' => $request->url(), 'query' => $request->query()],
        );

        return view('admin.barangays', [
            'barangaysList' => $pagedItems,
            'paginator' => $paginator,
            'totalBarangays' => $allBarangays->count(),
            'totalLandArea' => (float) $allBarangays->sum('areaSqKm'),
            'totalReports' => (int) $allBarangays->sum('complaintCount'),
            'sectorsList' => $availableSectors,
            'filters' => [
                'search' => $search,
                'sector' => $sector,
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:120|unique:barangays,name',
            'district' => 'required|string|max:100',
        ]);

        $barangay = Barangay::create([
            'name' => trim($validated['name']),
            'district' => trim($validated['district']),
        ]);

        return back()->with('toast', [
            'type' => 'success',
            'message' => "Barangay \"{$barangay->name}\" added to the registry.",
        ]);
    }

    public function update(Request $request, Barangay $barangay): RedirectResponse
    {
        $validated = $request->validate([
            'name' => "required|string|max:120|unique:barangays,name,{$barangay->id}",
            'district' => 'required|string|max:100',
        ]);

        $oldName = $barangay->name;
        $newName = trim($validated['name']);

        $barangay->update([
            'name' => $newName,
            'district' => trim($validated['district']),
        ]);

        if ($oldName !== $newName) {
            Report::where('barangay', $oldName)->update(['barangay' => $newName]);
            User::where('barangay', $oldName)->update(['barangay' => $newName]);
        }

        return back()->with('toast', [
            'type' => 'success',
            'message' => "Barangay \"{$barangay->name}\" updated.",
        ]);
    }

    public function destroy(Barangay $barangay): RedirectResponse
    {
        $reportCount = Report::where('barangay', $barangay->name)->count();
        if ($reportCount > 0) {
            return back()->with('toast', [
                'type' => 'error',
                'message' => "Cannot delete Barangay \"{$barangay->name}\" because {$reportCount} report(s) reference it.",
            ]);
        }

        $name = $barangay->name;
        $barangay->delete();

        return back()->with('toast', [
            'type' => 'success',
            'message' => "Barangay \"{$name}\" removed from the registry.",
        ]);
    }

    public function sync(): RedirectResponse
    {
        $count = GeoCatalog::syncOfficialBarangays(true);

        return back()->with('toast', [
            'type' => 'success',
            'message' => "Synced all {$count} official PSA Barangays of Loon, Bohol.",
        ]);
    }
}
