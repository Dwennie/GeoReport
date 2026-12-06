<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Support\GeoCatalog;
use App\Support\GeoTransformer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(Request $request): View
    {
        GeoCatalog::ensureSeeded();

        $search = trim((string) $request->query('search', ''));
        $status = (string) $request->query('status', 'all');

        $allCategories = Category::withCount('reports')
            ->orderBy('name')
            ->get()
            ->map(fn (Category $c) => GeoTransformer::toCategory($c));

        $filtered = $allCategories->filter(function (array $cat) use ($search, $status) {
            if ($status === 'active' && ! $cat['isActive']) {
                return false;
            }
            if ($status === 'inactive' && $cat['isActive']) {
                return false;
            }
            if ($search !== '') {
                $needle = mb_strtolower($search);

                return str_contains(mb_strtolower($cat['name']), $needle)
                    || str_contains(mb_strtolower($cat['slug']), $needle)
                    || str_contains(mb_strtolower($cat['description'] ?? ''), $needle);
            }

            return true;
        })->values()->all();

        $activeCount = $allCategories->where('isActive', true)->count();

        return view('admin.categories', [
            'categoriesList' => $filtered,
            'totalCount' => $allCategories->count(),
            'activeCount' => $activeCount,
            'inactiveCount' => $allCategories->count() - $activeCount,
            'totalReports' => (int) $allCategories->sum('complaintCount'),
            'filters' => [
                'search' => $search,
                'status' => $status,
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:120|unique:categories,name',
            'description' => 'nullable|string|max:500',
            'color' => ['required', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'is_active' => 'boolean',
        ]);

        $category = Category::create([
            'name' => trim($validated['name']),
            'slug' => GeoCatalog::uniqueCategorySlug($validated['name']),
            'description' => trim((string) ($validated['description'] ?? '')),
            'icon' => 'Tags',
            'color' => strtoupper($validated['color']),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('toast', [
            'type' => 'success',
            'message' => "Category \"{$category->name}\" created.",
        ]);
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $validated = $request->validate([
            'name' => "required|string|max:120|unique:categories,name,{$category->id}",
            'description' => 'nullable|string|max:500',
            'color' => ['required', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'is_active' => 'boolean',
        ]);

        $newName = trim($validated['name']);
        if ($category->name !== $newName) {
            $category->slug = GeoCatalog::uniqueCategorySlug($newName, $category->id);
        }

        $category->name = $newName;
        $category->description = trim((string) ($validated['description'] ?? ''));
        $category->color = strtoupper($validated['color']);
        $category->is_active = $request->boolean('is_active');
        $category->save();

        return back()->with('toast', [
            'type' => 'success',
            'message' => "Category \"{$category->name}\" updated.",
        ]);
    }

    public function toggle(Category $category): RedirectResponse
    {
        $category->is_active = ! $category->is_active;
        $category->save();

        $state = $category->is_active ? 'activated' : 'deactivated';

        return back()->with('toast', [
            'type' => 'success',
            'message' => "Category \"{$category->name}\" {$state}.",
        ]);
    }

    public function destroy(Category $category): RedirectResponse
    {
        $reportCount = $category->reports()->count();
        if ($reportCount > 0) {
            return back()->with('toast', [
                'type' => 'error',
                'message' => "Cannot delete \"{$category->name}\" while {$reportCount} report(s) use it. Deactivate it instead.",
            ]);
        }

        $name = $category->name;
        $category->delete();

        return back()->with('toast', [
            'type' => 'success',
            'message' => "Category \"{$name}\" deleted.",
        ]);
    }

    public function seedDefaults(): RedirectResponse
    {
        $added = GeoCatalog::syncDefaultCategories();

        return back()->with('toast', [
            'type' => 'success',
            'message' => $added > 0
                ? "Restored {$added} default municipal category(ies)."
                : 'All standard municipal categories are already configured.',
        ]);
    }
}
