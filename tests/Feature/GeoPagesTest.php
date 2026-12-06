<?php

use App\Models\Category;
use App\Models\Report;
use App\Models\User;

test('guests are redirected to login from every workspace', function (string $path) {
    $this->get($path)->assertRedirect(route('login'));
})->with([
    ['/citizen/dashboard'],
    ['/staff/dashboard'],
    ['/admin/dashboard'],
]);

test('citizens see citizen pages and are redirected away from staff or admin workspaces', function (string $routeName, string $view) {
    $user = User::factory()->create(['role' => 'citizen']);
    $this->actingAs($user);

    $this->get(route($routeName))->assertOk()->assertViewIs($view);
})->with([
    ['citizen.dashboard', 'citizen.dashboard'],
    ['citizen.complaints.index', 'citizen.complaints.index'],
    ['citizen.complaints.create', 'citizen.complaints.create'],
    ['citizen.map', 'citizen.map'],
    ['citizen.notifications', 'citizen.notifications'],
]);

test('citizens cannot access admin or staff routes', function (string $path) {
    $user = User::factory()->create(['role' => 'citizen']);
    $this->actingAs($user);

    $this->get($path)->assertRedirect(route('citizen.dashboard', absolute: false));
})->with([
    ['/admin/dashboard'],
    ['/staff/dashboard'],
]);

test('staff members see the staff pages', function (string $routeName, string $view) {
    $user = User::factory()->create(['role' => 'staff']);
    $this->actingAs($user);

    $this->get(route($routeName))->assertOk()->assertViewIs($view);
})->with([
    ['staff.dashboard', 'staff.dashboard'],
    ['staff.complaints.index', 'staff.complaints.index'],
    ['staff.map', 'staff.map'],
    ['staff.history', 'staff.history'],
]);

test('administrators see the administrator pages', function (string $routeName, string $view) {
    $user = User::factory()->create(['role' => 'administrator']);
    $this->actingAs($user);

    $this->get(route($routeName))->assertOk()->assertViewIs($view);
})->with([
    ['admin.dashboard', 'admin.dashboard'],
    ['admin.complaints.index', 'admin.complaints.index'],
    ['admin.map', 'admin.map'],
    ['admin.assignments', 'admin.assignments'],
    ['admin.categories', 'admin.categories'],
    ['admin.barangays', 'admin.barangays'],
    ['admin.users', 'admin.users'],
    ['admin.analytics', 'admin.analytics'],
    ['admin.settings', 'admin.settings'],
]);

test('complaint detail routes load live database records for each authorized role', function () {
    $citizen = User::factory()->create(['role' => 'citizen']);
    $staff = User::factory()->create(['role' => 'staff']);
    $admin = User::factory()->create(['role' => 'administrator']);

    $category = Category::create([
        'name' => 'Roads & Infrastructure',
        'slug' => 'roads-infrastructure',
        'color' => '#EA580C',
        'is_active' => true,
    ]);

    $report = Report::create([
        'user_id' => $citizen->id,
        'assigned_to' => $staff->id,
        'category_id' => $category->id,
        'title' => 'Damaged culvert in Moto Sur',
        'barangay' => 'Moto Sur (Pob.)',
        'address' => 'National Highway, Moto Sur',
        'description' => 'Concrete culvert cover collapsed along the roadside shoulder.',
        'latitude' => 9.7997,
        'longitude' => 123.7925,
        'priority' => 'high',
        'status' => 'assigned',
        'is_public' => true,
        'incident_date' => now(),
    ]);

    $this->actingAs($citizen)
        ->get("/citizen/complaints/{$report->id}")
        ->assertOk()
        ->assertViewIs('citizen.complaints.show')
        ->assertViewHas('complaintId', $report->id);

    $this->actingAs($staff)
        ->get("/staff/complaints/{$report->id}")
        ->assertOk()
        ->assertViewIs('staff.complaints.show')
        ->assertViewHas('complaintId', $report->id);

    $this->actingAs($admin)
        ->get("/admin/complaints/{$report->id}")
        ->assertOk()
        ->assertViewIs('admin.complaints.show')
        ->assertViewHas('complaintId', $report->id);
});
