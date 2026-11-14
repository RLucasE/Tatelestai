<?php

use App\Enums\PaymentStatus;
use App\Enums\SellState;
use App\Enums\UserRole;
use App\Enums\UserState;
use App\Events\PurchaseCompleted;
use App\Events\SellerActivated;
use App\Events\SellerDeactivated;
use App\Events\SellerDenied;
use App\Models\EstablishmentType;
use App\Models\FoodEstablishment;
use App\Models\Offer;
use App\Models\Sell;
use App\Models\SellDetail;
use App\Models\User;
use Database\Seeders\EstablishmentTypeSeeder;
use Database\Seeders\PermissionSeeder;
use Illuminate\Support\Facades\Mail;

beforeEach(function () {
    $this->seed(PermissionSeeder::class);
    $this->seed(EstablishmentTypeSeeder::class);
});

test('domain email events each have exactly one registered listener per handler', function () {
    $dispatcher = app('events');

    $purchaseListeners = $dispatcher->getRawListeners()[PurchaseCompleted::class] ?? [];
    $activatedListeners = $dispatcher->getRawListeners()[SellerActivated::class] ?? [];
    $deactivatedListeners = $dispatcher->getRawListeners()[SellerDeactivated::class] ?? [];
    $deniedListeners = $dispatcher->getRawListeners()[SellerDenied::class] ?? [];

    expect($purchaseListeners)->toHaveCount(2)
        ->and($activatedListeners)->toHaveCount(1)
        ->and($deactivatedListeners)->toHaveCount(1)
        ->and($deniedListeners)->toHaveCount(1);
});

test('updating only phone on active establishment saves phone without forcing re-verification', function () {
    $type = EstablishmentType::first();
    $seller = User::factory()->withRole(UserRole::SELLER->value)->create([
        'state' => UserState::ACTIVE->value,
    ]);
    $establishment = FoodEstablishment::factory()->create([
        'user_id' => $seller->id,
        'establishment_type_id' => $type->id,
        'name' => 'Panadería Central',
        'address' => 'Av. Principal 100',
        'phone' => '+54 11 1111-1111',
        'verification_status' => 'approved',
    ]);

    $response = $this->actingAs($seller)->putJson('/api/my-establishment', [
        'name' => 'Panadería Central',
        'address' => 'Av. Principal 100',
        'establishment_type_id' => $type->id,
        'phone' => '+54 387 555-9999',
        'latitude' => -24.789,
        'longitude' => -65.412,
    ]);

    $response->assertStatus(200)
        ->assertJsonPath('requires_verification', false)
        ->assertJsonPath('establishment.phone', '+54 387 555-9999');

    $seller->refresh();
    $establishment->refresh();

    expect($seller->state)->toBe(UserState::ACTIVE->value)
        ->and($establishment->verification_status)->toBe('approved')
        ->and($establishment->phone)->toBe('+54 387 555-9999');
});

test('updating critical establishment identity requires re-verification and moves status to pending', function () {
    $type = EstablishmentType::first();
    $seller = User::factory()->withRole(UserRole::SELLER->value)->create([
        'state' => UserState::ACTIVE->value,
    ]);
    $establishment = FoodEstablishment::factory()->create([
        'user_id' => $seller->id,
        'establishment_type_id' => $type->id,
        'name' => 'Panadería Central',
        'address' => 'Av. Principal 100',
        'verification_status' => 'approved',
    ]);

    $response = $this->actingAs($seller)->putJson('/api/my-establishment', [
        'name' => 'Panadería Renovada',
        'address' => 'Av. Principal 100',
        'establishment_type_id' => $type->id,
        'phone' => '+54 387 555-0000',
    ]);

    $response->assertStatus(200)
        ->assertJsonPath('requires_verification', true)
        ->assertJsonPath('establishment.verification_status', 'pending');

    $seller->refresh();
    $establishment->refresh();

    expect($seller->state)->toBe(UserState::WAITING_FOR_CONFIRMATION->value)
        ->and($establishment->verification_status)->toBe('pending');
});

test('rejected seller receives denied_confirmation state and can restart onboarding', function () {
    Mail::fake();

    $admin = User::factory()->withRole(UserRole::ADMIN->value)->create([
        'state' => UserState::ACTIVE->value,
    ]);
    $seller = User::factory()->withRole(UserRole::SELLER->value)->create([
        'state' => UserState::WAITING_FOR_CONFIRMATION->value,
    ]);
    $establishment = FoodEstablishment::factory()->create([
        'user_id' => $seller->id,
        'verification_status' => 'pending',
    ]);

    $this->actingAs($admin)
        ->patchJson("/api/adm/establishments/{$establishment->id}/reject", [
            'reason' => 'Falta foto nítida de habilitación comercial',
        ])
        ->assertStatus(200);

    $seller->refresh();
    expect($seller->state)->toBe(UserState::DENIED_CONFIRMATION->value);

    // El vendedor rechazado puede consultar su resumen de rechazo y reiniciar su registro
    $this->actingAs($seller)
        ->getJson('/api/seller/verification-summary')
        ->assertStatus(200)
        ->assertJsonPath('verification_status', 'rejected');

    $this->actingAs($seller)
        ->postJson('/api/cancel-seller-registration')
        ->assertStatus(200);

    expect($seller->fresh()->state)->toBe(UserState::SELECTING->value);
});

test('admin user detail, admin offers, and seller packs expose real aggregated stats', function () {
    $admin = User::factory()->withRole(UserRole::ADMIN->value)->create(['state' => UserState::ACTIVE->value]);
    $seller = User::factory()->withRole(UserRole::SELLER->value)->create(['state' => UserState::ACTIVE->value]);
    $customer = User::factory()->withRole(UserRole::CUSTOMER->value)->create(['state' => UserState::ACTIVE->value]);
    $est = FoodEstablishment::factory()->create(['user_id' => $seller->id]);
    $offer = Offer::factory()->active()->create([
        'food_establishment_id' => $est->id,
        'price' => 2500,
        'quantity' => 3,
    ]);

    $sell = Sell::factory()->create([
        'bought_by' => $customer->id,
        'sold_by' => $est->id,
        'state' => SellState::PENDING->value,
        'payment_status' => PaymentStatus::APPROVED->value,
        'gross_amount' => 5000,
    ]);
    SellDetail::factory()->create([
        'sell_id' => $sell->id,
        'offer_id' => $offer->id,
        'offer_quantity' => 2,
        'pack_price' => 2500,
    ]);

    // Seller /my-packs devuelve sold_quantity real
    $this->actingAs($seller)
        ->getJson('/api/my-packs')
        ->assertStatus(200)
        ->assertJsonPath('data.0.sold_quantity', 2);

    // Admin user detail devuelve created_at y estadísticas reales para seller y customer
    $this->actingAs($admin)
        ->getJson("/api/users/{$seller->id}")
        ->assertStatus(200)
        ->assertJsonPath('offers_count', 1)
        ->assertJsonPath('active_offers_count', 1)
        ->assertJsonPath('sells_count', 1)
        ->assertJsonPath('total_revenue', 5000);

    $this->actingAs($admin)
        ->getJson("/api/users/{$customer->id}")
        ->assertStatus(200)
        ->assertJsonPath('purchases_count', 1)
        ->assertJsonPath('total_spent', 5000);

    // Admin offers incluye establishment y sold_quantity
    $this->actingAs($admin)
        ->getJson("/api/user/{$seller->id}/offers")
        ->assertStatus(200)
        ->assertJsonPath('data.0.establishment.id', $est->id)
        ->assertJsonPath('data.0.sold_quantity', 2);
});
