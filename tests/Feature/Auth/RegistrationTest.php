<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

test('registration screen can be rendered', function () {
    $response = $this->get('/register');

    $response->assertStatus(200);
});

test('organizer registration screen can be rendered with admin contact person', function () {
    $response = $this->get('/register/organizer');

    $response->assertStatus(200)
        ->assertSee('Hubungi CP Admin');
});

test('customers can register and are logged in', function () {
    $response = $this->post('/register', [
        'name' => 'Budi Santoso',
        'username' => 'budi_santoso',
        'email' => 'budi@example.com',
        'whatsapp' => '+62 812-3456-7890',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('dashboard', absolute: false));

    $user = User::where('email', 'budi@example.com')->firstOrFail();
    expect($user->username)->toBe('budi_santoso')
        ->and($user->whatsapp)->toBe('081234567890')
        ->and(Hash::check('password123', $user->password))->toBeTrue()
        ->and($user->hasRole('customer'))->toBeTrue()
        ->and($user->hasRole('admin'))->toBeFalse();
});

test('event organizers can register separately with pending status and are redirected to login', function () {
    $response = $this->post('/register/organizer', [
        'name' => 'Siti Rahma',
        'organization_name' => 'PT Harmoni Musik',
        'username' => 'harmoni_eo',
        'email' => 'official@harmoni.com',
        'whatsapp' => '081987654321',
        'office_address' => 'Jl. Sudirman No. 10, Jakarta',
        'eo_description' => 'Penyelenggara konser musik indie dan pop.',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);

    $this->assertGuest();
    $response->assertRedirect(route('login', absolute: false));
    $response->assertSessionHas('status');

    $user = User::where('email', 'official@harmoni.com')->firstOrFail();
    expect($user->hasRole('organizer'))->toBeTrue()
        ->and($user->eo_status)->toBe('pending')
        ->and($user->organization_name)->toBe('PT Harmoni Musik')
        ->and($user->isApprovedOrganizer())->toBeFalse();
});
