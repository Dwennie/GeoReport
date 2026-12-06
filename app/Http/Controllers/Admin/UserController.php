<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barangay;
use App\Models\User;
use App\Support\GeoCatalog;
use App\Support\GeoTransformer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        GeoCatalog::ensureSeeded();

        $search = trim((string) $request->query('search', ''));
        $role = (string) $request->query('role', 'all');

        $allUsers = User::latest()
            ->get()
            ->map(fn (User $u) => GeoTransformer::toUser($u));

        $counts = [
            'total' => $allUsers->count(),
            'citizen' => $allUsers->where('role', 'citizen')->count(),
            'staff' => $allUsers->where('role', 'staff')->count(),
            'administrator' => $allUsers->where('role', 'administrator')->count(),
        ];

        $filtered = $allUsers->filter(function (array $user) use ($search, $role) {
            if ($role !== '' && $role !== 'all' && $user['role'] !== $role) {
                return false;
            }
            if ($search !== '') {
                $needle = mb_strtolower($search);

                return str_contains(mb_strtolower($user['name']), $needle)
                    || str_contains(mb_strtolower($user['email']), $needle)
                    || str_contains(mb_strtolower($user['barangay']), $needle);
            }

            return true;
        })->values()->all();

        $barangayOptions = Barangay::orderBy('name')->get(['name', 'district']);

        return view('admin.users', [
            'usersList' => $filtered,
            'counts' => $counts,
            'barangayOptions' => $barangayOptions,
            'filters' => [
                'search' => $search,
                'role' => $role,
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|lowercase|email|max:255|unique:users,email',
            'password' => ['required', 'string', Password::defaults()],
            'role' => 'required|in:citizen,staff,administrator',
            'barangay' => 'nullable|string|max:120',
            'status' => 'nullable|in:active,inactive',
        ]);

        $user = User::create([
            'name' => trim($validated['name']),
            'email' => $validated['email'],
            'password' => $validated['password'],
            'barangay' => filled($validated['barangay'] ?? null)
                ? trim((string) $validated['barangay'])
                : 'Moto Sur (Pob.)',
            'role' => $validated['role'],
            'status' => $validated['status'] ?? 'active',
            'email_verified_at' => now(),
        ]);

        $this->syncSpatieRole($user, $validated['role']);

        $roleLabel = $this->formatRoleLabel($user->role);

        return back()->with('toast', [
            'type' => 'success',
            'message' => "Created {$roleLabel} account for {$user->name}.",
        ]);
    }

    public function updateRole(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'role' => 'required|in:citizen,staff,administrator',
            'status' => 'sometimes|in:active,inactive',
            'barangay' => 'nullable|string|max:120',
        ]);

        $currentUser = $request->user();

        if ($currentUser && $currentUser->id === $user->id) {
            if ($validated['role'] !== 'administrator') {
                return back()->with('toast', [
                    'type' => 'error',
                    'message' => 'You cannot downgrade your own administrator role.',
                ]);
            }

            if (($validated['status'] ?? $user->status) === 'inactive') {
                return back()->with('toast', [
                    'type' => 'error',
                    'message' => 'You cannot deactivate your own account.',
                ]);
            }
        }

        $user->role = $validated['role'];

        if (array_key_exists('status', $validated)) {
            $user->status = $validated['status'];
        }

        if (array_key_exists('barangay', $validated) && filled($validated['barangay'])) {
            $user->barangay = trim((string) $validated['barangay']);
        }

        $user->save();

        $this->syncSpatieRole($user, $user->role);

        $roleLabel = $this->formatRoleLabel($user->role);

        return back()->with('toast', [
            'type' => 'success',
            'message' => "{$user->name} is now assigned the {$roleLabel} role.",
        ]);
    }

    private function syncSpatieRole(User $user, string $roleName): void
    {
        try {
            $role = Role::firstOrCreate([
                'name' => $roleName,
                'guard_name' => 'web',
            ]);
            $user->syncRoles([$role]);
        } catch (\Throwable) {
            // Keep column role authoritative if permission tables are unavailable
        }
    }

    private function formatRoleLabel(string $role): string
    {
        return match ($role) {
            'administrator' => 'Administrator',
            'staff' => 'Field Staff',
            default => 'Citizen',
        };
    }
}
