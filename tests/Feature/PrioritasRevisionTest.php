<?php

use App\Models\Concert;
use App\Models\TicketType;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

function seedRevisionRoles(): void
{
    $permissions = [
        'access-admin',
        'access-organizer',
        'access-customer',
        'purchase-ticket',
    ];

    foreach ($permissions as $permission) {
        Permission::firstOrCreate(['name' => $permission]);
    }

    $admin = Role::firstOrCreate(['name' => 'admin']);
    $admin->syncPermissions(['access-admin']);

    $organizer = Role::firstOrCreate(['name' => 'organizer']);
    $organizer->syncPermissions(['access-organizer']);

    $customer = Role::firstOrCreate(['name' => 'customer']);
    $customer->syncPermissions(['access-customer', 'purchase-ticket']);
}

test('registration rejects invalid short or long indonesian phone numbers', function () {
    seedRevisionRoles();

    $short = $this->post('/register', [
        'name' => 'Tester Pendek',
        'email' => 'short@example.com',
        'whatsapp' => '0812345',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);
    $short->assertSessionHasErrors('whatsapp');

    $long = $this->post('/register', [
        'name' => 'Tester Panjang',
        'email' => 'long@example.com',
        'whatsapp' => '081234567890123456',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);
    $long->assertSessionHasErrors('whatsapp');

    $letters = $this->post('/register', [
        'name' => 'Tester Huruf',
        'email' => 'letters@example.com',
        'whatsapp' => '0812abc67890',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);
    $letters->assertSessionHasErrors('whatsapp');
});

test('pending organizer cannot login until approved by admin', function () {
    seedRevisionRoles();

    $eo = User::factory()->create([
        'email' => 'pending.eo@example.com',
        'password' => Hash::make('password123'),
        'eo_status' => 'pending',
    ]);
    $eo->assignRole('organizer');

    $loginResponse = $this->post('/login', [
        'email' => 'pending.eo@example.com',
        'password' => 'password123',
    ]);

    $this->assertGuest();
    $loginResponse->assertSessionHasErrors('email');

    // Non-admin cannot approve EO
    $customer = User::factory()->create();
    $customer->assignRole('customer');
    $this->actingAs($customer)
        ->patch(route('admin.users.approve-eo', $eo))
        ->assertForbidden();

    // Admin approves EO
    $admin = User::factory()->create();
    $admin->assignRole('admin');
    $this->actingAs($admin)
        ->patch(route('admin.users.approve-eo', $eo))
        ->assertRedirect(route('admin.users.index'));

    expect($eo->fresh()->eo_status)->toBe('approved');

    // Approved EO can now login
    auth()->logout();
    $approvedLogin = $this->post('/login', [
        'email' => 'pending.eo@example.com',
        'password' => 'password123',
    ]);

    $this->assertAuthenticatedAs($eo->fresh());
    $approvedLogin->assertRedirect(route('dashboard', absolute: false));
});

test('customer with incomplete profile is redirected to profile edit on checkout and returned after completion', function () {
    seedRevisionRoles();

    $organizer = User::factory()->create(['eo_status' => 'approved']);
    $organizer->assignRole('organizer');

    $concert = Concert::create([
        'user_id' => $organizer->id,
        'title' => 'Konser Uji Profil',
        'slug' => 'konser-uji-profil',
        'lineup' => 'Band A',
        'description' => 'Deskripsi konser',
        'venue' => 'Stadion',
        'city' => 'Jakarta',
        'event_date' => now()->addDays(10),
        'status' => 'published',
    ]);

    $ticketType = TicketType::create([
        'concert_id' => $concert->id,
        'name' => 'Reguler',
        'price' => 150000,
        'quota' => 50,
        'max_per_order' => 4,
    ]);

    $customer = User::factory()->create([
        'whatsapp' => null,
        'identity_type' => null,
        'identity_number' => null,
    ]);
    $customer->assignRole('customer');

    // Attempt direct POST checkout without complete profile
    $response = $this->actingAs($customer)
        ->post(route('checkout.store', $concert), [
            'ticket_type_id' => $ticketType->id,
            'attendees' => ['Pembeli Satu'],
            'agree_terms' => '1',
        ]);

    $response->assertRedirect(route('profile.edit'));
    $response->assertSessionHas('profile_incomplete');

    // Complete profile -> redirects back to concert detail
    $updateResponse = $this->actingAs($customer)
        ->patch(route('profile.update'), [
            'name' => $customer->name,
            'email' => $customer->email,
            'whatsapp' => '+6281234567890',
            'identity_type' => 'KTP',
            'identity_number' => '3201010101010009',
        ]);

    $updateResponse->assertRedirect(route('concerts.show', $concert));
    expect($customer->fresh()->isProfileComplete())->toBeTrue()
        ->and($customer->fresh()->whatsapp)->toBe('081234567890');
});

test('checkout requires accepting terms and conditions', function () {
    seedRevisionRoles();

    $organizer = User::factory()->create(['eo_status' => 'approved']);
    $organizer->assignRole('organizer');

    $concert = Concert::create([
        'user_id' => $organizer->id,
        'title' => 'Konser Uji SK',
        'slug' => 'konser-uji-sk',
        'lineup' => 'Band B',
        'description' => 'Deskripsi',
        'terms_and_conditions' => "Dilarang membawa kamera profesional.\nWajib membawa KTP asli.",
        'venue' => 'Hall B',
        'city' => 'Bandung',
        'event_date' => now()->addDays(12),
        'status' => 'published',
    ]);

    $ticketType = TicketType::create([
        'concert_id' => $concert->id,
        'name' => 'VIP',
        'price' => 300000,
        'quota' => 20,
        'max_per_order' => 2,
    ]);

    $customer = User::factory()->create();
    $customer->assignRole('customer');

    // Detail page shows custom S&K
    $this->actingAs($customer)
        ->get(route('concerts.show', $concert))
        ->assertOk()
        ->assertSee('Syarat &amp; Ketentuan', false)
        ->assertSee('Dilarang membawa kamera profesional.');

    // Checkout without agree_terms fails validation
    $this->actingAs($customer)
        ->post(route('checkout.store', $concert), [
            'ticket_type_id' => $ticketType->id,
            'attendees' => ['Budi'],
        ])
        ->assertSessionHasErrors('agree_terms');

    // Checkout with agree_terms succeeds
    $this->actingAs($customer)
        ->post(route('checkout.store', $concert), [
            'ticket_type_id' => $ticketType->id,
            'attendees' => ['Budi'],
            'agree_terms' => '1',
        ])
        ->assertRedirect();
});

test('status badge renders concise labels with tooltips', function () {
    $html = view('customer.partials.status-badge', ['status' => 'pending'])->render();
    expect($html)->toContain('Menunggu')
        ->toContain('title="Menunggu pembayaran sebelum batas waktu berakhir"');

    $paidHtml = view('customer.partials.status-badge', ['status' => 'paid'])->render();
    expect($paidHtml)->toContain('Lunas');
});

test('organizer with incomplete profile must complete profile before creating a concert', function () {
    seedRevisionRoles();

    $organizer = User::factory()->create([
        'eo_status' => 'approved',
        'organization_name' => null,
        'office_address' => null,
        'eo_description' => null,
    ]);
    $organizer->assignRole('organizer');

    $this->actingAs($organizer)
        ->get(route('organizer.concerts.create'))
        ->assertRedirect(route('profile.edit'))
        ->assertSessionHas('profile_incomplete');

    $this->actingAs($organizer)
        ->patch(route('profile.update'), [
            'name' => $organizer->name,
            'email' => $organizer->email,
            'whatsapp' => '081234567890',
            'organization_name' => 'PT Harmoni Nusantara',
            'office_address' => 'Jl. Merdeka No. 1, Jakarta',
            'eo_description' => 'Event organizer konser musik.',
        ])
        ->assertRedirect(route('organizer.concerts.create'));

    expect($organizer->fresh()->isOrganizerProfileComplete())->toBeTrue();
});

test('backend rejects person names with numbers and emails without valid format', function () {
    seedRevisionRoles();

    $this->post('/register', [
        'name' => 'Budi123',
        'email' => 'budi.gmail.com',
        'whatsapp' => '081234567890',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ])->assertSessionHasErrors(['name', 'email']);

    $this->post('/register', [
        'name' => str_repeat('a', 101),
        'email' => 'longname@example.com',
        'whatsapp' => '081234567890',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ])->assertSessionHasErrors(['name']);

    $customer = User::factory()->create();
    $customer->assignRole('customer');

    $this->actingAs($customer)
        ->patch(route('profile.update'), [
            'name' => 'Andi 99',
            'email' => 'andi-invalid',
            'whatsapp' => '081234567890',
            'identity_type' => 'KTP',
            'identity_number' => '3201010101010001',
        ])
        ->assertSessionHasErrors(['name', 'email']);
});

test('responses include security hardening headers', function () {
    $response = $this->get('/');

    $response->assertOk()
        ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
        ->assertHeader('X-Content-Type-Options', 'nosniff')
        ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
});
