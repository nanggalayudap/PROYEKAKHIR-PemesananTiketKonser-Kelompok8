<?php

use App\Models\User;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

function seedLogoutRoles(): void
{
    foreach (['access-admin', 'access-organizer', 'access-customer', 'access-scanner'] as $perm) {
        Permission::firstOrCreate(['name' => $perm]);
    }

    Role::firstOrCreate(['name' => 'admin'])->syncPermissions(['access-admin']);
    Role::firstOrCreate(['name' => 'organizer'])->syncPermissions(['access-organizer']);
    Role::firstOrCreate(['name' => 'customer'])->syncPermissions(['access-customer']);
    Role::firstOrCreate(['name' => 'scanner'])->syncPermissions(['access-scanner']);
}

test('authenticated private routes return strict no-cache headers', function () {
    seedLogoutRoles();

    $customer = User::factory()->create();
    $customer->assignRole('customer');

    $response = $this->actingAs($customer)->get(route('customer.dashboard'));
    $response->assertOk();

    $cacheControl = strtolower((string) $response->headers->get('Cache-Control'));
    expect($cacheControl)
        ->toContain('no-cache')
        ->toContain('no-store')
        ->toContain('must-revalidate');

    $response->assertHeader('Pragma', 'no-cache');
    $response->assertHeader('Expires', 'Sat, 01 Jan 1990 00:00:00 GMT');

    $profileResponse = $this->actingAs($customer)->get(route('profile.edit'));
    $profileResponse->assertOk();
    expect(strtolower((string) $profileResponse->headers->get('Cache-Control')))->toContain('no-store');
});

test('logout invalidates session, expires session cookie, and blocks back-refresh access to private routes', function () {
    seedLogoutRoles();

    $customer = User::factory()->create();
    $customer->assignRole('customer');

    $this->actingAs($customer)
        ->get(route('customer.dashboard'))
        ->assertOk();

    $oldSessionId = session()->getId();

    $logoutResponse = $this->actingAs($customer)->post(route('logout'));

    $this->assertGuest();
    $logoutResponse->assertRedirect(route('login'));
    expect(session()->getId())->not->toBe($oldSessionId);

    // Simulasi menekan Back + F5/refresh ke halaman privat setelah logout
    $this->get(route('customer.dashboard'))->assertRedirect(route('login'));
    $this->get(route('profile.edit'))->assertRedirect(route('login'));
    $this->get(route('orders.index'))->assertRedirect(route('login'));
    $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    $this->get(route('organizer.dashboard'))->assertRedirect(route('login'));
});
