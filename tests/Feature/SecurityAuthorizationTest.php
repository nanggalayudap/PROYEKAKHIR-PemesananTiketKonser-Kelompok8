<?php

use App\Models\Concert;
use App\Models\Order;
use App\Models\ScannerAccessCode;
use App\Models\Ticket;
use App\Models\TicketType;
use App\Models\User;
use Spatie\Permission\Models\Role;

beforeEach(function () {
    foreach (['admin', 'organizer', 'scanner', 'customer'] as $roleName) {
        Role::firstOrCreate(['name' => $roleName]);
    }
});

function makeConcertForOrganizer(User $organizer, string $title = 'Konser Test'): array
{
    $concert = Concert::create([
        'user_id' => $organizer->id,
        'title' => $title,
        'slug' => 'konser-'.uniqid(),
        'lineup' => 'Artist A',
        'description' => 'Deskripsi konser aman.',
        'venue' => 'Hall A',
        'city' => 'Surabaya',
        'event_date' => now()->addDays(14),
        'status' => 'published',
    ]);

    $ticketType = TicketType::create([
        'concert_id' => $concert->id,
        'name' => 'Reguler',
        'price' => 150000,
        'quota' => 50,
        'max_per_order' => 4,
    ]);

    return [$concert, $ticketType];
}

test('customer cannot access, pay, view eticket, or delete another customers order (IDOR)', function () {
    $organizer = User::factory()->create();
    $organizer->assignRole('organizer');
    [$concert] = makeConcertForOrganizer($organizer);

    $customerA = User::factory()->create();
    $customerA->assignRole('customer');

    $customerB = User::factory()->create();
    $customerB->assignRole('customer');

    $orderA = Order::create([
        'user_id' => $customerA->id,
        'concert_id' => $concert->id,
        'order_code' => 'ORD-'.uniqid(),
        'total_price' => 150000,
        'status' => 'paid',
        'expires_at' => now()->addHour(),
    ]);

    $this->actingAs($customerB)->get(route('orders.show', $orderA))->assertForbidden();
    $this->actingAs($customerB)->get(route('orders.payment', $orderA))->assertForbidden();
    $this->actingAs($customerB)->get(route('orders.eticket', $orderA))->assertForbidden();
    $this->actingAs($customerB)->delete(route('orders.destroy', $orderA))->assertForbidden();
});

test('organizer cannot access or modify another organizers concert, ticket type, order, or scanner (IDOR)', function () {
    $organizerA = User::factory()->create();
    $organizerA->assignRole('organizer');
    [$concertA, $ticketTypeA] = makeConcertForOrganizer($organizerA);

    $organizerB = User::factory()->create();
    $organizerB->assignRole('organizer');

    $customer = User::factory()->create();
    $customer->assignRole('customer');

    $orderA = Order::create([
        'user_id' => $customer->id,
        'concert_id' => $concertA->id,
        'order_code' => 'ORD-'.uniqid(),
        'total_price' => 150000,
        'status' => 'waiting_verification',
        'expires_at' => now()->addHour(),
    ]);

    $scannerA = User::factory()->create([
        'organizer_id' => $organizerA->id,
        'is_active' => true,
    ]);
    $scannerA->assignRole('scanner');

    $codeA = ScannerAccessCode::create([
        'organizer_id' => $organizerA->id,
        'scanner_id' => $scannerA->id,
        'code' => 'SCN-TEST01',
        'is_active' => true,
    ]);

    $this->actingAs($organizerB)->get(route('organizer.concerts.show', $concertA))->assertForbidden();
    $this->actingAs($organizerB)->get(route('organizer.concerts.edit', $concertA))->assertForbidden();
    $this->actingAs($organizerB)->delete(route('organizer.concerts.destroy', $concertA))->assertForbidden();
    $this->actingAs($organizerB)->get(route('organizer.ticket-types.index', $concertA))->assertForbidden();
    $this->actingAs($organizerB)->delete(route('organizer.ticket-types.destroy', [$concertA, $ticketTypeA]))->assertForbidden();
    $this->actingAs($organizerB)->patch(route('organizer.scanners.toggle-status', $scannerA))->assertForbidden();
    $this->actingAs($organizerB)->patch(route('organizer.scanner-codes.toggle', $codeA))->assertForbidden();
});

test('roles cannot access endpoints outside their privilege boundary (BFLA)', function () {
    $customer = User::factory()->create();
    $customer->assignRole('customer');

    $organizer = User::factory()->create();
    $organizer->assignRole('organizer');

    $this->actingAs($customer)->get(route('admin.dashboard'))->assertForbidden();
    $this->actingAs($customer)->get(route('organizer.dashboard'))->assertForbidden();
    $this->actingAs($customer)->get(route('scanner.dashboard'))->assertForbidden();

    $this->actingAs($organizer)->get(route('admin.dashboard'))->assertForbidden();
    $this->actingAs($organizer)->get(route('orders.index'))->assertForbidden();
});

test('catalog escapes xss payloads in concert title', function () {
    $organizer = User::factory()->create();
    $organizer->assignRole('organizer');

    makeConcertForOrganizer($organizer, '<script>alert("xss")</script>Live');

    $response = $this->get(route('concerts.index'));

    $response->assertOk();
    $response->assertDontSee('<script>alert("xss")</script>', false);
    $response->assertSee('&lt;script&gt;alert(&quot;xss&quot;)&lt;/script&gt;', false);
});

test('scanner login is rate limited against brute force attempts', function () {
    for ($i = 0; $i < 5; $i++) {
        $this->post(route('scanner.login.store'), [
            'identifier' => 'unknown-scanner',
            'access_code' => 'WRONG-CODE',
        ])->assertSessionHasErrors();
    }

    $this->post(route('scanner.login.store'), [
        'identifier' => 'unknown-scanner',
        'access_code' => 'WRONG-CODE',
    ])->assertStatus(429);
});

test('customer dashboard route redirects to home beranda', function () {
    $customer = User::factory()->create();
    $customer->assignRole('customer');

    $this->actingAs($customer)
        ->get(route('dashboard'))
        ->assertRedirect(route('home'));
});

test('admin and organizer can filter attendees and revenue per concert without cross-eo access', function () {
    $admin = User::factory()->create();
    $admin->assignRole('admin');

    $organizerA = User::factory()->create();
    $organizerA->assignRole('organizer');
    [$concertA, $ticketTypeA] = makeConcertForOrganizer($organizerA, 'Konser Alpha');

    $organizerB = User::factory()->create();
    $organizerB->assignRole('organizer');
    [$concertB] = makeConcertForOrganizer($organizerB, 'Konser Beta');

    $customer = User::factory()->create();
    $customer->assignRole('customer');

    $order = Order::create([
        'user_id' => $customer->id,
        'concert_id' => $concertA->id,
        'order_code' => 'ORD-ATT001',
        'total_price' => 150000,
        'identity_card' => 'data:image/png;base64,iVBORw0KGgo=',
        'status' => 'paid',
        'expires_at' => now()->addMinutes(15),
    ]);

    Ticket::create([
        'order_id' => $order->id,
        'ticket_type_id' => $ticketTypeA->id,
        'attendee_name' => 'Penonton Alpha',
    ]);

    // EO A can view attendees & identity for Concert A, but cannot view Concert B
    $this->actingAs($organizerA)
        ->get(route('organizer.attendees.index', ['concert_id' => $concertA->id]))
        ->assertOk()
        ->assertSee('Penonton Alpha')
        ->assertSee('150.000')
        ->assertSee('Lihat Identitas');

    $this->actingAs($organizerA)
        ->get(route('organizer.attendees.index', ['concert_id' => $concertB->id]))
        ->assertNotFound();

    // Admin can filter orders & view concert attendees
    $this->actingAs($admin)
        ->get(route('admin.orders.index', ['concert_id' => $concertA->id]))
        ->assertOk()
        ->assertSee('ORD-ATT001');

    $this->actingAs($admin)
        ->get(route('admin.concerts.show', $concertA))
        ->assertOk()
        ->assertSee('Penonton Alpha');

    // Customer cannot access organizer attendees
    $this->actingAs($customer)
        ->get(route('organizer.attendees.index'))
        ->assertForbidden();
});
