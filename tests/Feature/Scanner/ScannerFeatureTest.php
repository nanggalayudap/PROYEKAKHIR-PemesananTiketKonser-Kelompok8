<?php

use App\Models\Concert;
use App\Models\Order;
use App\Models\ScannerAccessCode;
use App\Models\Ticket;
use App\Models\TicketScan;
use App\Models\TicketType;
use App\Models\User;
use Spatie\Permission\Models\Role;

function createOrganizerWithConcert(): array
{
    Role::firstOrCreate(['name' => 'organizer']);
    Role::firstOrCreate(['name' => 'customer']);
    Role::firstOrCreate(['name' => 'scanner']);

    $organizer = User::factory()->create();
    $organizer->assignRole('organizer');

    $concert = Concert::create([
        'user_id' => $organizer->id,
        'title' => 'Konser Nusantara ' . uniqid(),
        'slug' => 'konser-nusantara-' . uniqid(),
        'lineup' => 'Band A, Band B',
        'description' => 'Deskripsi konser.',
        'venue' => 'Stadion Utama',
        'city' => 'Jakarta',
        'event_date' => now()->addDays(10),
        'status' => 'published',
    ]);

    $ticketType = TicketType::create([
        'concert_id' => $concert->id,
        'name' => 'VIP',
        'price' => 500000,
        'quota' => 100,
        'max_per_order' => 5,
    ]);

    return [$organizer, $concert, $ticketType];
}

function createTicketForConcert(Concert $concert, TicketType $ticketType, array $orderOverrides = [], array $ticketOverrides = []): Ticket
{
    $customer = User::factory()->create();
    $customer->assignRole('customer');

    $order = Order::create(array_merge([
        'user_id' => $customer->id,
        'concert_id' => $concert->id,
        'order_code' => 'ORD-' . strtoupper(uniqid()),
        'total_price' => $ticketType->price,
        'status' => 'paid',
    ], $orderOverrides));

    return Ticket::create(array_merge([
        'order_id' => $order->id,
        'ticket_type_id' => $ticketType->id,
        'ticket_code' => 'TIX-' . strtoupper(uniqid()),
        'attendee_name' => 'Penonton Test',
        'status' => 'active',
        'is_checked_in' => false,
    ], $ticketOverrides));
}

function createScannerForOrganizer(User $organizer, string $code = null): array
{
    Role::firstOrCreate(['name' => 'scanner']);

    $scanner = User::factory()->create([
        'organizer_id' => $organizer->id,
        'username' => 'scanner_' . uniqid(),
        'is_active' => true,
    ]);
    $scanner->assignRole('scanner');

    $accessCode = ScannerAccessCode::create([
        'organizer_id' => $organizer->id,
        'scanner_id' => $scanner->id,
        'code' => $code ?? ('SCN-' . strtoupper(uniqid())),
        'is_active' => true,
    ]);

    return [$scanner, $accessCode];
}

test('eo can create scanner account and access code', function () {
    [$organizer] = createOrganizerWithConcert();

    $response = $this->actingAs($organizer)->post(route('organizer.scanners.store'), [
        'name' => 'Petugas Gate 1',
        'username' => 'gate_satu',
        'email' => 'gate1@eventra.test',
        'whatsapp' => '08123456789',
        'generate_code' => '1',
    ]);

    $response->assertRedirect(route('organizer.scanners.index'));
    $response->assertSessionHas('success');

    $scanner = User::where('email', 'gate1@eventra.test')->firstOrFail();
    expect($scanner->organizer_id)->toBe($organizer->id)
        ->and($scanner->hasRole('scanner'))->toBeTrue()
        ->and(ScannerAccessCode::where('scanner_id', $scanner->id)->exists())->toBeTrue();
});

test('scanner can login using access code and cannot login with another eo code', function () {
    [$organizerA] = createOrganizerWithConcert();
    [$organizerB] = createOrganizerWithConcert();
    [$scannerA, $codeA] = createScannerForOrganizer($organizerA, 'SCN-VALID1');
    [, $codeB] = createScannerForOrganizer($organizerB, 'SCN-OTHER2');

    // Gagal pakai kode milik EO lain
    $failResponse = $this->post(route('scanner.login.store'), [
        'identifier' => $scannerA->username,
        'access_code' => $codeB->code,
    ]);
    $failResponse->assertSessionHasErrors('access_code');
    $this->assertGuest();

    // Berhasil pakai kode milik EO sendiri
    $okResponse = $this->post(route('scanner.login.store'), [
        'identifier' => $scannerA->username,
        'access_code' => $codeA->code,
    ]);
    $okResponse->assertRedirect(route('scanner.dashboard'));
    $this->assertAuthenticatedAs($scannerA);
});

test('scanner cannot access eo dashboard', function () {
    [$organizer] = createOrganizerWithConcert();
    [$scanner] = createScannerForOrganizer($organizer);

    $this->actingAs($scanner)
        ->get(route('organizer.dashboard'))
        ->assertStatus(403);

    $this->actingAs($scanner)
        ->get(route('organizer.scanners.index'))
        ->assertStatus(403);
});

test('scanner can validate valid ticket via api', function () {
    [$organizer, $concert, $ticketType] = createOrganizerWithConcert();
    [$scanner] = createScannerForOrganizer($organizer);
    $ticket = createTicketForConcert($concert, $ticketType);

    $response = $this->actingAs($scanner)->postJson(route('scanner.api.validate'), [
        'ticket_code' => $ticket->ticket_code,
    ]);

    $response->assertStatus(200)
        ->assertJson([
            'status' => 'valid',
            'valid' => true,
            'ticket' => [
                'ticket_code' => $ticket->ticket_code,
                'concert_title' => $concert->title,
                'ticket_type' => 'VIP',
            ],
        ]);

    $ticket->refresh();
    expect($ticket->is_checked_in)->toBeTrue()
        ->and($ticket->checked_in_by)->toBe($scanner->id);
});

test('scanner cannot use already checked-in ticket or two scanners simultaneously', function () {
    [$organizer, $concert, $ticketType] = createOrganizerWithConcert();
    [$scanner1] = createScannerForOrganizer($organizer);
    [$scanner2] = createScannerForOrganizer($organizer);
    $ticket = createTicketForConcert($concert, $ticketType);

    // Scanner 1 berhasil
    $this->actingAs($scanner1)->postJson(route('scanner.api.validate'), [
        'ticket_code' => $ticket->ticket_code,
    ])->assertStatus(200)->assertJson(['status' => 'valid']);

    // Scanner 2 mencoba tiket yang sama -> ditolak sebagai already_used
    $this->actingAs($scanner2)->postJson(route('scanner.api.validate'), [
        'ticket_code' => $ticket->ticket_code,
    ])->assertStatus(422)->assertJson([
        'status' => 'already_used',
        'valid' => false,
    ]);

    expect($ticket->fresh()->checked_in_by)->toBe($scanner1->id);
});

test('scanner cannot validate cancelled ticket or invalid code', function () {
    [$organizer, $concert, $ticketType] = createOrganizerWithConcert();
    [$scanner] = createScannerForOrganizer($organizer);

    $cancelledTicket = createTicketForConcert($concert, $ticketType, [], ['status' => 'cancelled']);

    $this->actingAs($scanner)->postJson(route('scanner.api.validate'), [
        'ticket_code' => $cancelledTicket->ticket_code,
    ])->assertStatus(422)->assertJson([
        'status' => 'cancelled',
        'valid' => false,
    ]);

    $this->actingAs($scanner)->postJson(route('scanner.api.validate'), [
        'ticket_code' => 'KODE-TIDAK-ADA-999',
    ])->assertStatus(404)->assertJson([
        'status' => 'invalid',
        'valid' => false,
    ]);
});

test('scanner cannot validate ticket belonging to another eo', function () {
    [$organizerA] = createOrganizerWithConcert();
    [$organizerB, $concertB, $ticketTypeB] = createOrganizerWithConcert();
    [$scannerA] = createScannerForOrganizer($organizerA);
    $ticketB = createTicketForConcert($concertB, $ticketTypeB);

    $this->actingAs($scannerA)->postJson(route('scanner.api.validate'), [
        'ticket_code' => $ticketB->ticket_code,
    ])->assertStatus(403)->assertJson([
        'status' => 'wrong_event',
        'valid' => false,
    ]);

    expect($ticketB->fresh()->is_checked_in)->toBeFalse();
});

test('eo can view scanner scan history on management page', function () {
    [$organizer, $concert, $ticketType] = createOrganizerWithConcert();
    [$scanner] = createScannerForOrganizer($organizer);
    $ticket = createTicketForConcert($concert, $ticketType);

    $this->actingAs($scanner)->postJson(route('scanner.api.validate'), [
        'ticket_code' => $ticket->ticket_code,
    ])->assertStatus(200);

    $response = $this->actingAs($organizer)->get(route('organizer.scanners.index'));
    $response->assertStatus(200)
        ->assertSee($scanner->name)
        ->assertSee($concert->title)
        ->assertSee($ticket->ticket_code);

    expect(TicketScan::where('organizer_id', $organizer->id)->count())->toBe(1);
});
