<?php

use App\Models\Concert;
use App\Models\Order;
use App\Models\Ticket;
use App\Models\TicketType;
use App\Models\User;
use App\Services\MidtransService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;

beforeEach(function () {
    foreach (['admin', 'organizer', 'scanner', 'customer'] as $roleName) {
        Role::firstOrCreate(['name' => $roleName]);
    }

    config(['midtrans.server_key' => 'SB-Mid-server-test-key']);
});

function createPendingOrder(int $quota = 10, int $qty = 2, bool $expired = false): array
{
    $organizer = User::factory()->create();
    $organizer->assignRole('organizer');

    $customer = User::factory()->create();
    $customer->assignRole('customer');

    $concert = Concert::create([
        'user_id' => $organizer->id,
        'title' => 'Konser Midtrans '.uniqid(),
        'slug' => 'konser-midtrans-'.uniqid(),
        'lineup' => 'Band X',
        'description' => 'Konser uji Midtrans.',
        'venue' => 'ICE BSD',
        'city' => 'Tangerang',
        'event_date' => now()->addDays(10),
        'status' => 'published',
    ]);

    $ticketType = TicketType::create([
        'concert_id' => $concert->id,
        'name' => 'Festival',
        'price' => 100000,
        'quota' => $quota - $qty,
        'max_per_order' => 5,
    ]);

    $order = Order::create([
        'user_id' => $customer->id,
        'concert_id' => $concert->id,
        'order_code' => 'ORD-'.strtoupper(uniqid()),
        'midtrans_order_id' => 'ORD-MID-'.strtoupper(uniqid()),
        'total_price' => 100000 * $qty,
        'status' => 'pending',
        'expires_at' => $expired ? now()->subMinute() : now()->addMinutes(60),
    ]);

    for ($i = 0; $i < $qty; $i++) {
        Ticket::create([
            'order_id' => $order->id,
            'ticket_type_id' => $ticketType->id,
            'attendee_name' => 'Penonton '.($i + 1),
        ]);
    }

    return [$customer, $order, $ticketType];
}

test('customer cannot request snap token for another customers order (IDOR)', function () {
    [, $order] = createPendingOrder();

    $otherCustomer = User::factory()->create();
    $otherCustomer->assignRole('customer');

    $this->actingAs($otherCustomer)
        ->postJson(route('orders.snap-token', $order))
        ->assertForbidden();
});

test('expired order restores quota and rejects snap token request', function () {
    [$customer, $order, $ticketType] = createPendingOrder(quota: 10, qty: 2, expired: true);

    $this->actingAs($customer)
        ->postJson(route('orders.snap-token', $order))
        ->assertStatus(422);

    expect($order->fresh()->status)->toBe('expired');
    expect($ticketType->fresh()->quota)->toBe(10);
});

test('midtrans webhook rejects invalid signature and mismatched gross amount', function () {
    [, $order] = createPendingOrder();

    $this->postJson(route('midtrans.notification'), [
        'order_id' => $order->midtrans_order_id,
        'status_code' => '200',
        'gross_amount' => '200000.00',
        'signature_key' => 'invalid-signature',
        'transaction_status' => 'settlement',
    ])->assertForbidden();

    $validSig = hash('sha512', $order->midtrans_order_id.'200'.'999999.00'.'SB-Mid-server-test-key');

    $this->postJson(route('midtrans.notification'), [
        'order_id' => $order->midtrans_order_id,
        'status_code' => '200',
        'gross_amount' => '999999.00',
        'signature_key' => $validSig,
        'transaction_status' => 'settlement',
    ])->assertStatus(422);
});

test('midtrans webhook settlement marks order paid idempotently', function () {
    [, $order] = createPendingOrder(quota: 10, qty: 2);

    $grossAmount = '200000.00';
    $signature = hash('sha512', $order->midtrans_order_id.'200'.$grossAmount.'SB-Mid-server-test-key');

    $payload = [
        'order_id' => $order->midtrans_order_id,
        'status_code' => '200',
        'gross_amount' => $grossAmount,
        'signature_key' => $signature,
        'transaction_status' => 'settlement',
        'payment_type' => 'qris',
    ];

    $this->postJson(route('midtrans.notification'), $payload)
        ->assertOk()
        ->assertJson(['status' => 'paid']);

    $this->postJson(route('midtrans.notification'), $payload)
        ->assertOk()
        ->assertJson(['status' => 'paid']);

    $fresh = $order->fresh('tickets');
    expect($fresh->status)->toBe('paid');
    expect($fresh->payment_type)->toBe('qris');
    expect($fresh->paid_at)->not->toBeNull();
    expect($fresh->tickets)->toHaveCount(2);
    expect($fresh->tickets->first()->ticket_code)->toStartWith('EVT-');
});

test('midtrans webhook expire marks order expired and restores quota only once', function () {
    [, $order, $ticketType] = createPendingOrder(quota: 10, qty: 3);

    $grossAmount = '300000.00';
    $signature = hash('sha512', $order->midtrans_order_id.'202'.$grossAmount.'SB-Mid-server-test-key');

    $payload = [
        'order_id' => $order->midtrans_order_id,
        'status_code' => '202',
        'gross_amount' => $grossAmount,
        'signature_key' => $signature,
        'transaction_status' => 'expire',
    ];

    $this->postJson(route('midtrans.notification'), $payload)
        ->assertOk()
        ->assertJson(['status' => 'expired']);

    $this->postJson(route('midtrans.notification'), $payload)
        ->assertOk()
        ->assertJson(['status' => 'expired']);

    expect($order->fresh()->status)->toBe('expired');
    expect($ticketType->fresh()->quota)->toBe(10);
});

test('customer check-status endpoint enforces ownership and auto-activates eticket when settled', function () {
    [$customer, $order] = createPendingOrder(quota: 10, qty: 2);

    $otherCustomer = User::factory()->create();
    $otherCustomer->assignRole('customer');

    $this->actingAs($otherCustomer)
        ->postJson(route('orders.check-status', $order))
        ->assertForbidden();

    $fakeMidtrans = new class extends MidtransService
    {
        protected function fetchTransactionStatus(string $midtransOrderId): object
        {
            return (object) [
                'transaction_status' => 'settlement',
                'fraud_status' => 'accept',
                'payment_type' => 'bank_transfer',
            ];
        }
    };

    $this->app->instance(MidtransService::class, $fakeMidtrans);

    $this->actingAs($customer)
        ->postJson(route('orders.check-status', $order))
        ->assertOk()
        ->assertJson([
            'status' => 'paid',
            'paid' => true,
            'redirect_url' => route('orders.eticket', $order),
        ]);

    expect($order->fresh()->status)->toBe('paid');
    expect($order->fresh()->payment_type)->toBe('bank_transfer');
});

test('checkout sets 15 minute expiry and only expired orders can be deleted', function () {
    $organizer = User::factory()->create();
    $organizer->assignRole('organizer');

    $customer = User::factory()->create();
    $customer->assignRole('customer');

    $concert = Concert::create([
        'user_id' => $organizer->id,
        'title' => 'Konser 15 Menit',
        'slug' => 'konser-15-menit-'.uniqid(),
        'lineup' => 'Band Z',
        'description' => 'Konser test.',
        'venue' => 'Hall B',
        'city' => 'Bandung',
        'event_date' => now()->addDays(7),
        'status' => 'published',
    ]);

    $ticketType = TicketType::create([
        'concert_id' => $concert->id,
        'name' => 'VIP',
        'price' => 250000,
        'quota' => 20,
        'max_per_order' => 4,
    ]);

    $this->actingAs($customer)
        ->post(route('checkout.store', $concert), [
            'ticket_type_id' => $ticketType->id,
            'attendees' => ['Budi'],
            'agree_terms' => '1',
        ])
        ->assertRedirect();

    $order = Order::where('user_id', $customer->id)->firstOrFail();
    $minutesUntilExpiry = now()->diffInMinutes($order->expires_at, false);

    expect($minutesUntilExpiry)->toBeGreaterThanOrEqual(14)->toBeLessThanOrEqual(15);

    // Pending aktif tidak boleh dihapus
    $this->actingAs($customer)->delete(route('orders.destroy', $order))->assertStatus(422);

    // Expired boleh dihapus
    $order->update(['expires_at' => now()->subMinute()]);
    $this->actingAs($customer)->delete(route('orders.destroy', $order))->assertRedirect(route('orders.index'));
    expect(Order::find($order->id))->toBeNull();
});

test('check-status falls back to validated snap callback when midtrans status api throws 403', function () {
    [$customer, $order] = createPendingOrder(quota: 10, qty: 2);

    $fakeMidtrans = new class extends MidtransService
    {
        protected function fetchTransactionStatus(string $midtransOrderId): object
        {
            throw new Exception('Midtrans Error (403): {"error":"Access denied"}');
        }
    };

    $this->app->instance(MidtransService::class, $fakeMidtrans);

    // Mismatched order_id must be ignored
    $this->actingAs($customer)
        ->postJson(route('orders.check-status', $order), [
            'snap_result' => [
                'order_id' => 'WRONG-ORDER-ID',
                'transaction_status' => 'settlement',
                'gross_amount' => '200000.00',
            ],
        ])
        ->assertOk()
        ->assertJson(['status' => 'pending', 'paid' => false]);

    // Valid snap_result matching order_id and gross_amount marks order paid
    $this->actingAs($customer)
        ->postJson(route('orders.check-status', $order), [
            'snap_result' => [
                'order_id' => $order->midtrans_order_id,
                'transaction_status' => 'settlement',
                'gross_amount' => '200000.00',
                'payment_type' => 'qris',
            ],
        ])
        ->assertOk()
        ->assertJson([
            'status' => 'paid',
            'paid' => true,
            'redirect_url' => route('orders.eticket', $order),
        ]);

    expect($order->fresh()->status)->toBe('paid');
    expect($order->fresh()->payment_type)->toBe('qris');
});

test('snap token requires identity card upload and privacy policy agreement', function () {
    Storage::fake('public');
    [$customer, $order] = createPendingOrder(quota: 10, qty: 1);

    $this->actingAs($customer)
        ->postJson(route('orders.snap-token', $order), [])
        ->assertStatus(422)
        ->assertJsonValidationErrors(['identity_card', 'privacy_policy']);

    $fakeMidtrans = new class extends MidtransService
    {
        public function createSnapToken(Order $order): array
        {
            return [
                'snap_token' => 'snap-test-token',
                'midtrans_order_id' => $order->order_code.'-12345',
            ];
        }
    };

    $this->app->instance(MidtransService::class, $fakeMidtrans);

    $this->actingAs($customer)
        ->post(route('orders.snap-token', $order), [
            'identity_card' => UploadedFile::fake()->image('ktp.jpg'),
            'privacy_policy' => '1',
        ], ['Accept' => 'application/json'])
        ->assertOk()
        ->assertJson(['snap_token' => 'snap-test-token']);

    expect($order->fresh()->identity_card)->toStartWith('data:image/');
    expect(config('midtrans.enabled_payments'))->toBe([
        'bca_va',
        'bni_va',
        'bri_va',
        'echannel',
        'permata_va',
        'other_va',
        'indomaret',
        'alfamart',
    ]);
});
