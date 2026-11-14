<?php

use App\Contracts\Payment\PaymentServiceInterface;
use App\Enums\ClaimReason;
use App\Enums\ClaimStatus;
use App\Enums\PaymentStatus;
use App\Enums\SellState;
use App\Enums\UserRole;
use App\Enums\UserState;
use App\Models\EstablishmentType;
use App\Models\FoodEstablishment;
use App\Models\Offer;
use App\Models\PurchaseClaim;
use App\Models\Sell;
use App\Models\SellDetail;
use App\Models\User;
use App\Notifications\RealtimeOrderNotification;
use App\Payment\Adapters\MercadoPagoPaymentAdapter;
use Database\Seeders\EstablishmentTypeSeeder;
use Database\Seeders\PermissionSeeder;
use Illuminate\Support\Facades\Notification;

beforeEach(function () {
    Notification::fake();

    $this->seed(PermissionSeeder::class);
    $this->seed(EstablishmentTypeSeeder::class);

    $this->customer = User::factory()->withRole(UserRole::CUSTOMER->value)->create([
        'state' => UserState::ACTIVE->value,
    ]);

    $this->seller = User::factory()->withRole(UserRole::SELLER->value)->create([
        'state' => UserState::ACTIVE->value,
    ]);

    $this->admin = User::factory()->withRole(UserRole::ADMIN->value)->create([
        'state' => UserState::ACTIVE->value,
    ]);

    $establishmentType = EstablishmentType::first();

    $this->establishment = FoodEstablishment::factory()->create([
        'user_id' => $this->seller->id,
        'establishment_type_id' => $establishmentType->id,
        'name' => 'Mercado Circular Test',
    ]);

    $this->createPickedUpSellWithDetail = function (
        float $price = 2000,
        int $quantity = 2,
        array $sellOverrides = []
    ): array {
        $offer = Offer::factory()->active()->create([
            'food_establishment_id' => $this->establishment->id,
            'quantity' => 5,
            'price' => $price,
            'pickup_start_datetime' => now()->addHours(3),
            'expiration_datetime' => now()->addHours(5),
        ]);

        $sell = Sell::factory()->create(array_merge([
            'bought_by' => $this->customer->id,
            'sold_by' => $this->establishment->id,
            'state' => SellState::PICKED_UP->value,
            'payment_status' => PaymentStatus::APPROVED->value,
            'payment_id' => '99887766'.random_int(10, 99),
            'is_picked_up' => true,
            'picked_up_at' => now()->subDay(),
            'created_at' => now()->subDay(),
        ], $sellOverrides));

        SellDetail::factory()->create([
            'sell_id' => $sell->id,
            'offer_id' => $offer->id,
            'offer_quantity' => $quantity,
            'pack_name' => $offer->title,
            'pack_description' => $offer->description,
            'pack_price' => $price,
        ]);

        return [$sell, $offer];
    };

    $this->createClaim = function (Sell $sell, array $overrides = []): PurchaseClaim {
        return PurchaseClaim::create(array_merge([
            'sell_id' => $sell->id,
            'customer_id' => $sell->bought_by,
            'food_establishment_id' => $sell->sold_by,
            'reason' => ClaimReason::MISSING_ITEMS->value,
            'description' => 'Faltaron productos dentro de la bolsa sorpresa retirada.',
            'status' => ClaimStatus::PENDING->value,
            'was_picked_up_at_claim' => (bool) $sell->is_picked_up,
        ], $overrides));
    };
});

test('split payment full refund via claim sends individual sell amount instead of null to gateway and leaves sibling untouched', function () {
    $sharedPreferenceId = 'pref_split_claim_001';
    $sharedPaymentId = '5544332211';

    [$sellOne] = ($this->createPickedUpSellWithDetail)(2000, 2, [
        'preference_id' => $sharedPreferenceId,
        'payment_id' => $sharedPaymentId,
    ]);

    [$sellTwo] = ($this->createPickedUpSellWithDetail)(1500, 2, [
        'preference_id' => $sharedPreferenceId,
        'payment_id' => $sharedPaymentId,
    ]);

    $claim = ($this->createClaim)($sellOne);

    $mockPayment = Mockery::mock(PaymentServiceInterface::class);
    $mockPayment->shouldReceive('refundPayment')
        ->once()
        ->with($sharedPaymentId, 4000.0)
        ->andReturn([
            'id' => 'ref_split_claim_001',
            'status' => 'approved',
            'amount' => 4000.0,
        ]);
    $this->app->instance(PaymentServiceInterface::class, $mockPayment);

    $this->actingAs($this->admin)
        ->postJson("/api/adm/claims/{$claim->id}/resolve", [
            'decision' => 'approve',
            'resolution_notes' => 'Reembolso completo del primer turno en compra dividida.',
        ])
        ->assertStatus(200)
        ->assertJsonPath('data.status', ClaimStatus::APPROVED->value)
        ->assertJsonPath('data.refund_amount', 4000);

    $sellOne->refresh();
    $sellTwo->refresh();

    expect($sellOne->payment_status)->toBe(PaymentStatus::REFUNDED)
        ->and((float) $sellOne->refunded_amount)->toBe(4000.0)
        ->and($sellTwo->payment_status)->toBe(PaymentStatus::APPROVED)
        ->and((float) ($sellTwo->refunded_amount ?? 0))->toBe(0.0);
});

test('gateway returning rejected failed or cancelled refund status aborts approval and allows subsequent retry', function () {
    [$sell] = ($this->createPickedUpSellWithDetail)(2000, 2);
    $claim = ($this->createClaim)($sell);

    $mockPayment = Mockery::mock(PaymentServiceInterface::class);
    $mockPayment->shouldReceive('refundPayment')
        ->twice()
        ->with($sell->payment_id, null)
        ->andReturnValues([
            ['id' => 'ref_rej_001', 'status' => 'rejected', 'amount' => 0.0],
            ['id' => 'ref_ok_002', 'status' => 'approved', 'amount' => 4000.0],
        ]);
    $this->app->instance(PaymentServiceInterface::class, $mockPayment);

    $this->actingAs($this->admin)
        ->postJson("/api/adm/claims/{$claim->id}/resolve", [
            'decision' => 'approve',
            'resolution_notes' => 'Primer intento rechazado por pasarela.',
        ])
        ->assertStatus(502);

    $claim->refresh();
    $sell->refresh();

    expect($claim->status)->toBe(ClaimStatus::PENDING)
        ->and($claim->refund_amount)->toBeNull()
        ->and($sell->payment_status)->toBe(PaymentStatus::APPROVED)
        ->and((float) ($sell->refunded_amount ?? 0))->toBe(0.0);

    // Reintento limpio cuando la pasarela aprueba
    $this->actingAs($this->admin)
        ->postJson("/api/adm/claims/{$claim->id}/resolve", [
            'decision' => 'approve',
            'resolution_notes' => 'Segundo intento exitoso.',
        ])
        ->assertStatus(200)
        ->assertJsonPath('data.status', ClaimStatus::APPROVED->value)
        ->assertJsonPath('data.gateway_refund_id', 'ref_ok_002');

    expect($sell->fresh()->payment_status)->toBe(PaymentStatus::REFUNDED);
});

test('claim refund validates amount bounds and refuses non approved payments without hitting gateway', function () {
    [$sell] = ($this->createPickedUpSellWithDetail)(2000, 2); // $4000
    $claim = ($this->createClaim)($sell, ['status' => ClaimStatus::UNDER_REVIEW->value]);

    $mockPayment = Mockery::mock(PaymentServiceInterface::class);
    $mockPayment->shouldNotReceive('refundPayment');
    $this->app->instance(PaymentServiceInterface::class, $mockPayment);

    // Monto cero o negativo rechazado por FormRequest
    $this->actingAs($this->admin)
        ->postJson("/api/adm/claims/{$claim->id}/resolve", [
            'decision' => 'approve',
            'refund_amount' => 0,
        ])
        ->assertStatus(422)
        ->assertJsonValidationErrors(['refund_amount']);

    // Monto superior al bruto de la compra rechazado por regla de negocio
    $this->actingAs($this->admin)
        ->postJson("/api/adm/claims/{$claim->id}/resolve", [
            'decision' => 'approve',
            'refund_amount' => 4000.01,
        ])
        ->assertStatus(422);

    // Venta cuyo pago no está en estado APPROVED
    [$refundedSell] = ($this->createPickedUpSellWithDetail)(2000, 1, [
        'payment_status' => PaymentStatus::REFUNDED->value,
        'refunded_amount' => 2000,
    ]);
    $claimOnRefunded = ($this->createClaim)($refundedSell);

    $this->actingAs($this->admin)
        ->postJson("/api/adm/claims/{$claimOnRefunded->id}/resolve", [
            'decision' => 'approve',
        ])
        ->assertStatus(422);
});

test('under review claim can be approved with explicit full amount and cannot be resolved twice', function () {
    [$sell] = ($this->createPickedUpSellWithDetail)(2000, 2); // $4000
    $claim = ($this->createClaim)($sell, ['status' => ClaimStatus::UNDER_REVIEW->value]);

    $mockPayment = Mockery::mock(PaymentServiceInterface::class);
    $mockPayment->shouldReceive('refundPayment')
        ->once()
        ->with($sell->payment_id, null)
        ->andReturn([
            'id' => 'ref_explicit_full',
            'status' => 'approved',
            'amount' => 4000.0,
        ]);
    $this->app->instance(PaymentServiceInterface::class, $mockPayment);

    $this->actingAs($this->admin)
        ->postJson("/api/adm/claims/{$claim->id}/resolve", [
            'decision' => 'approve',
            'refund_amount' => 4000,
            'resolution_notes' => 'Reembolso del 100% desde estado En revisión.',
        ])
        ->assertStatus(200)
        ->assertJsonPath('data.status', ClaimStatus::APPROVED->value)
        ->assertJsonPath('data.refund_amount', 4000);

    $sell->refresh();
    expect($sell->payment_status)->toBe(PaymentStatus::REFUNDED);

    Notification::assertSentTo($this->customer, RealtimeOrderNotification::class, function ($notification) {
        return $notification->eventType === 'claim_approved'
            && ($notification->meta['is_partial'] ?? null) === false
            && $notification->actionUrl === '/customer/history';
    });

    // Doble resolución rechazada por whitelist
    $this->actingAs($this->admin)
        ->postJson("/api/adm/claims/{$claim->id}/resolve", [
            'decision' => 'approve',
        ])
        ->assertStatus(409);
});

test('partial refund adopts gateway reported amount and sends partial notification metadata', function () {
    [$sell] = ($this->createPickedUpSellWithDetail)(2500, 2, [
        'state' => SellState::EXPIRED->value,
        'is_picked_up' => false,
        'picked_up_at' => null,
        'max_pickup_datetime' => now()->subDay(),
    ]); // $5000
    $claim = ($this->createClaim)($sell, ['was_picked_up_at_claim' => false]);

    $mockPayment = Mockery::mock(PaymentServiceInterface::class);
    $mockPayment->shouldReceive('refundPayment')
        ->once()
        ->with($sell->payment_id, 2500.0)
        ->andReturn([
            'id' => 'ref_partial_adjusted',
            'status' => 'approved',
            'amount' => 2450.0,
        ]);
    $this->app->instance(PaymentServiceInterface::class, $mockPayment);

    $this->actingAs($this->admin)
        ->postJson("/api/adm/claims/{$claim->id}/resolve", [
            'decision' => 'approve',
            'refund_amount' => 2500,
            'resolution_notes' => 'Reembolso parcial por diferencia de contenido.',
        ])
        ->assertStatus(200)
        ->assertJsonPath('data.refund_amount', 2450);

    $sell->refresh();
    expect($sell->payment_status)->toBe(PaymentStatus::PARTIALLY_REFUNDED)
        ->and((float) $sell->refunded_amount)->toBe(2450.0)
        ->and($sell->state)->toBe(SellState::EXPIRED);

    Notification::assertSentTo($this->customer, RealtimeOrderNotification::class, function ($notification) {
        return $notification->eventType === 'claim_approved'
            && ($notification->meta['is_partial'] ?? null) === true
            && $notification->actionUrl === '/customer/purchases';
    });
});

test('claim approval on sell without gateway payment_id succeeds without invoking payment service', function () {
    [$sell] = ($this->createPickedUpSellWithDetail)(1800, 1, [
        'payment_id' => null,
    ]);
    $claim = ($this->createClaim)($sell);

    $mockPayment = Mockery::mock(PaymentServiceInterface::class);
    $mockPayment->shouldNotReceive('refundPayment');
    $this->app->instance(PaymentServiceInterface::class, $mockPayment);

    $this->actingAs($this->admin)
        ->postJson("/api/adm/claims/{$claim->id}/resolve", [
            'decision' => 'approve',
            'resolution_notes' => 'Reembolso interno sin payment_id externo.',
        ])
        ->assertStatus(200)
        ->assertJsonPath('data.status', ClaimStatus::APPROVED->value)
        ->assertJsonPath('data.refund_amount', 1800)
        ->assertJsonPath('data.gateway_refund_id', null);

    $sell->refresh();
    expect($sell->payment_status)->toBe(PaymentStatus::REFUNDED)
        ->and((float) $sell->refunded_amount)->toBe(1800.0);
});

test('customer and seller cancellations in split preference refund only individual sell amount to gateway', function () {
    $sharedPreferenceId = 'pref_split_cancel_001';
    $sharedPaymentId = '7766554433';

    [$sellOne] = ($this->createPickedUpSellWithDetail)(1500, 2, [
        'state' => SellState::CONFIRMED->value,
        'is_picked_up' => false,
        'picked_up_at' => null,
        'max_pickup_datetime' => now()->addHours(5),
        'preference_id' => $sharedPreferenceId,
        'payment_id' => $sharedPaymentId,
        'created_at' => now(),
    ]); // $3000

    [$sellTwo] = ($this->createPickedUpSellWithDetail)(1000, 2, [
        'state' => SellState::CONFIRMED->value,
        'is_picked_up' => false,
        'picked_up_at' => null,
        'max_pickup_datetime' => now()->addHours(6),
        'preference_id' => $sharedPreferenceId,
        'payment_id' => $sharedPaymentId,
        'created_at' => now(),
    ]); // $2000

    $mockPayment = Mockery::mock(PaymentServiceInterface::class);
    $mockPayment->shouldReceive('refundPayment')
        ->once()
        ->with($sharedPaymentId, 3000.0)
        ->andReturn(['id' => 'ref_cust_split', 'status' => 'approved', 'amount' => 3000.0]);
    $mockPayment->shouldReceive('refundPayment')
        ->once()
        ->with($sharedPaymentId, 2000.0)
        ->andReturn(['id' => 'ref_seller_split', 'status' => 'approved', 'amount' => 2000.0]);
    $this->app->instance(PaymentServiceInterface::class, $mockPayment);

    // 1. Cliente cancela el primer turno
    $this->actingAs($this->customer)
        ->postJson("/api/customer/pack-reservations/{$sellOne->id}/cancel")
        ->assertStatus(200);

    expect($sellOne->fresh()->state)->toBe(SellState::CANCELLED)
        ->and($sellOne->fresh()->payment_status)->toBe(PaymentStatus::REFUNDED)
        ->and((float) $sellOne->fresh()->refunded_amount)->toBe(3000.0)
        ->and($sellTwo->fresh()->state)->toBe(SellState::CONFIRMED)
        ->and($sellTwo->fresh()->payment_status)->toBe(PaymentStatus::APPROVED);

    // 2. Comercio cancela el segundo turno
    $this->actingAs($this->seller)
        ->postJson("/api/seller/sells/{$sellTwo->id}/cancel", [
            'reason' => 'Sin stock disponible para el segundo turno.',
        ])
        ->assertStatus(200);

    expect($sellTwo->fresh()->state)->toBe(SellState::CANCELLED)
        ->and($sellTwo->fresh()->payment_status)->toBe(PaymentStatus::REFUNDED)
        ->and((float) $sellTwo->fresh()->refunded_amount)->toBe(2000.0);
});

test('mercadopago webhook marks single sell refunded and skips blanket refund when preference has split sells', function () {
    [$singleSell] = ($this->createPickedUpSellWithDetail)(2200, 1, [
        'state' => SellState::CONFIRMED->value,
        'payment_status' => PaymentStatus::APPROVED->value,
        'payment_id' => 'mp_wh_single_01',
        'is_picked_up' => false,
        'picked_up_at' => null,
    ]);

    [$splitSellOne] = ($this->createPickedUpSellWithDetail)(1000, 1, [
        'state' => SellState::CONFIRMED->value,
        'payment_status' => PaymentStatus::APPROVED->value,
        'preference_id' => 'pref_wh_split_02',
        'payment_id' => 'mp_wh_split_02',
        'is_picked_up' => false,
        'picked_up_at' => null,
    ]);

    [$splitSellTwo] = ($this->createPickedUpSellWithDetail)(1000, 1, [
        'state' => SellState::CONFIRMED->value,
        'payment_status' => PaymentStatus::APPROVED->value,
        'preference_id' => 'pref_wh_split_02',
        'payment_id' => 'mp_wh_split_02',
        'is_picked_up' => false,
        'picked_up_at' => null,
    ]);

    $mockPayment = Mockery::mock(PaymentServiceInterface::class);
    $mockPayment->shouldReceive('getPaymentDetails')
        ->once()
        ->with('mp_wh_single_01')
        ->andReturn([
            'status' => 'refunded',
            'external_reference' => (string) $singleSell->id,
            'payment_method_id' => 'visa',
        ]);
    $mockPayment->shouldReceive('getPaymentDetails')
        ->once()
        ->with('mp_wh_split_02')
        ->andReturn([
            'status' => 'refunded',
            'external_reference' => (string) $splitSellOne->id,
            'payment_method_id' => 'visa',
        ]);
    $this->app->instance(PaymentServiceInterface::class, $mockPayment);

    $this->postJson('/api/webhooks/mercadopago', [
        'type' => 'payment',
        'data' => ['id' => 'mp_wh_single_01'],
    ])->assertStatus(200);

    $this->postJson('/api/webhooks/mercadopago', [
        'type' => 'payment',
        'data' => ['id' => 'mp_wh_split_02'],
    ])->assertStatus(200);

    $singleSell->refresh();
    expect($singleSell->payment_status)->toBe(PaymentStatus::REFUNDED)
        ->and((float) $singleSell->refunded_amount)->toBe(2200.0)
        ->and($singleSell->refunded_at)->not->toBeNull();

    expect($splitSellOne->fresh()->payment_status)->toBe(PaymentStatus::APPROVED)
        ->and($splitSellTwo->fresh()->payment_status)->toBe(PaymentStatus::APPROVED);
});

test('mercadopago adapter refundPayment returns approved mock response for mock or non numeric payment ids', function () {
    $adapter = app(MercadoPagoPaymentAdapter::class);

    $partialResult = $adapter->refundPayment('mock_pay_abc', 1250.50);
    $fullResult = $adapter->refundPayment('non_numeric_pay_id', null);

    expect($partialResult['status'])->toBe('approved')
        ->and($partialResult['id'])->toStartWith('ref_mock_')
        ->and($partialResult['amount'])->toBe(1250.5)
        ->and($fullResult['status'])->toBe('approved')
        ->and($fullResult['id'])->toStartWith('ref_mock_')
        ->and($fullResult['amount'])->toBe(0.0);
});
