<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Enums\UserState;
use App\Events\PurchaseCompleted;
use App\Models\EstablishmentType;
use App\Models\FoodEstablishment;
use App\Models\Offer;
use App\Models\User;
use Carbon\Carbon;
use Database\Seeders\EstablishmentTypeSeeder;
use Database\Seeders\PermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Event;
use PHPUnit\Framework\Attributes\Test;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;
use Tests\TestCase;

class CustomerSellControllerTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected User $customer;

    protected User $seller;

    protected FoodEstablishment $establishment;

    protected Offer $offer;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(PermissionSeeder::class);
        $this->seed(EstablishmentTypeSeeder::class);

        $this->customer = User::factory()->withRole(UserRole::CUSTOMER->value)->create([
            'state' => UserState::ACTIVE->value,
        ]);

        $this->seller = User::factory()->withRole(UserRole::SELLER->value)->create([
            'state' => UserState::ACTIVE->value,
        ]);

        $establishmentType = EstablishmentType::inRandomOrder()->first();

        $this->establishment = FoodEstablishment::factory()->create([
            'user_id' => $this->seller->id,
            'establishment_type_id' => $establishmentType->id,
        ]);

        $this->offer = Offer::factory()->active()->create([
            'food_establishment_id' => $this->establishment->id,
            'quantity' => 10,
            'expiration_datetime' => now()->addDays(5),
            'price' => 2000,
            'minimum_value' => 6000,
        ]);
    }

    /**
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    #[Test]
    public function it_can_prepare_buy_offers_successfully(): void
    {
        $this->actingAs($this->customer);

        $requestData = [
            'food_establishment_id' => $this->establishment->id,
            'offers' => [
                [
                    'id' => $this->offer->id,
                    'quantity' => 2,
                ],
            ],
        ];

        $response = $this->postJson('/api/customer/pack-reservations/prepare', $requestData);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'message',
                'data' => [
                    'purchase_token',
                    'offers',
                    'total_offers',
                    'food_establishment_id',
                    'expires_at',
                ],
            ])
            ->assertJson([
                'message' => 'Purchase preparation completed successfully',
                'data' => [
                    'total_offers' => 1,
                    'food_establishment_id' => $this->establishment->id,
                ],
            ]);

        $purchaseToken = $response->json('data.purchase_token');
        $this->assertNotNull($purchaseToken);
        $this->assertTrue(session()->has('purchase_'.$purchaseToken));

        $sessionData = session()->get('purchase_'.$purchaseToken);
        $this->assertArrayHasKey('preparePurchaseDTO', $sessionData);
        $this->assertArrayHasKey('expires_at', $sessionData);
        $this->assertEquals($this->establishment->id, $sessionData['preparePurchaseDTO']->food_establishment_id);
        $this->assertCount(1, $sessionData['preparePurchaseDTO']->offers);
    }

    #[Test]
    public function it_can_buy_offers_successfully(): void
    {
        Event::fake([PurchaseCompleted::class]);

        $this->actingAs($this->customer);

        // Primero preparar la compra
        $requestData = [
            'food_establishment_id' => $this->establishment->id,
            'offers' => [
                [
                    'id' => $this->offer->id,
                    'quantity' => 2,
                ],
            ],
        ];

        $prepareResponse = $this->postJson('/api/customer/pack-reservations/prepare', $requestData);
        $purchaseToken = $prepareResponse->json('data.purchase_token');

        // Ahora realizar la compra
        $buyResponse = $this->postJson('/api/customer/pack-reservations/confirm', [
            'purchase_token' => $purchaseToken,
        ]);

        $buyResponse->assertStatus(200)
            ->assertJson([
                'message' => 'Compra realizada con éxito',
            ])
            ->assertJsonStructure([
                'message',
                'data' => [
                    'food_establishment_id',
                    'offers',
                ],
            ]);

        // Verificar que se creó la venta en la base de datos
        $this->assertDatabaseHas('sells', [
            'bought_by' => $this->customer->id,
            'sold_by' => $this->establishment->id,
        ]);

        // Verificar que se crearon los detalles de venta
        $this->assertDatabaseHas('sell_details', [
            'offer_id' => $this->offer->id,
        ]);

        // Verificar que se disparó el evento de dominio PurchaseCompleted
        Event::assertDispatched(PurchaseCompleted::class, function ($event) {
            return $event->sell->bought_by === $this->customer->id
                && $event->sell->sold_by === $this->establishment->id;
        });
    }

    #[Test]
    public function it_sets_max_pickup_datetime_to_closest_offer_expiration(): void
    {
        Carbon::setTestNow(now());

        $this->actingAs($this->customer);

        $closestExpiration = now()->copy()->addHours(6);
        $farExpiration = now()->copy()->addDay();

        $closestOffer = Offer::factory()->active()->create([
            'food_establishment_id' => $this->establishment->id,
            'expiration_datetime' => $closestExpiration,
            'quantity' => 5,
        ]);

        $farOffer = Offer::factory()->active()->create([
            'food_establishment_id' => $this->establishment->id,
            'quantity' => 5,
            'expiration_datetime' => $farExpiration,
        ]);

        $requestData = [
            'food_establishment_id' => $this->establishment->id,
            'offers' => [
                ['id' => $closestOffer->id, 'quantity' => 2],
                ['id' => $farOffer->id, 'quantity' => 1],
            ],
        ];

        $response = $this->postJson('/api/customer/pack-reservations/prepare', $requestData);

        $purchaseToken = $response->json('data.purchase_token');

        // Realizar la compra
        $buyResponse = $this->postJson('/api/customer/pack-reservations/confirm', [
            'purchase_token' => $purchaseToken,
        ]);

        $buyResponse->assertStatus(200);

        $this->assertDatabaseHas('sells', [
            'bought_by' => $this->customer->id,
            'sold_by' => $this->establishment->id,
            'max_pickup_datetime' => $closestExpiration->toDateTimeString(),
        ]);

        Carbon::setTestNow();
    }

    #[Test]
    public function it_fails_to_buy_offers_with_invalid_token(): void
    {
        $this->actingAs($this->customer);

        $response = $this->postJson('/api/customer/pack-reservations/confirm', [
            'purchase_token' => 'invalid_token_123',
        ]);

        $response->assertStatus(400)
            ->assertJson([
                'error' => 'Token de compra inválido o expirado',
            ]);

        // Verificar que no se creó ninguna venta
        $this->assertDatabaseMissing('sells', [
            'bought_by' => $this->customer->id,
        ]);
    }

    #[Test]
    public function it_fails_to_buy_offers_without_token(): void
    {
        $this->actingAs($this->customer);

        $response = $this->postJson('/api/customer/pack-reservations/confirm', []);

        $response->assertStatus(400)
            ->assertJson([
                'error' => 'Token de compra inválido o expirado',
            ]);
    }

    #[Test]
    public function it_fails_to_buy_offers_with_expired_token(): void
    {
        $this->actingAs($this->customer);

        // Preparar la compra
        $requestData = [
            'food_establishment_id' => $this->establishment->id,
            'offers' => [
                [
                    'id' => $this->offer->id,
                    'quantity' => 2,
                ],
            ],
        ];

        $prepareResponse = $this->postJson('/api/customer/pack-reservations/prepare', $requestData);
        $purchaseToken = $prepareResponse->json('data.purchase_token');

        // Modificar manualmente la sesión para que expire
        $sessionData = session()->get('purchase_'.$purchaseToken);
        $sessionData['expires_at'] = now()->subMinutes(10); // Expirado hace 10 minutos
        session()->put('purchase_'.$purchaseToken, $sessionData);

        // Intentar comprar con token expirado
        $buyResponse = $this->postJson('/api/customer/pack-reservations/confirm', [
            'purchase_token' => $purchaseToken,
        ]);

        $buyResponse->assertStatus(400)
            ->assertJson([
                'error' => 'El tiempo para confirmar la compra ha expirado',
            ]);

        // Verificar que no se creó ninguna venta
        $this->assertDatabaseMissing('sells', [
            'bought_by' => $this->customer->id,
        ]);

        // Verificar que el token fue eliminado de la sesión
        $this->assertFalse(session()->has('purchase_'.$purchaseToken));
    }

    #[Test]
    public function it_can_get_purchase_code_for_customer(): void
    {
        $this->actingAs($this->customer);

        // Crear una venta con código de retiro
        $pickupCode = 'ABC123-DEF456';
        $sell = \App\Models\Sell::factory()->create([
            'bought_by' => $this->customer->id,
            'sold_by' => $this->establishment->id,
            'pickup_code' => $pickupCode,
        ]);

        // Crear detalles de venta
        \App\Models\SellDetail::factory()->create([
            'sell_id' => $sell->id,
            'offer_id' => $this->offer->id,
            'offer_quantity' => 2,
            'pack_price' => 400,
            'pack_name' => 'Test Pack',
            'pack_description' => 'Test Description',
        ]);

        // Obtener el código de retiro
        $response = $this->getJson("/api/customer/pack-reservations/{$sell->id}/pickup-code");

        $response->assertStatus(200)
            ->assertJsonStructure([
                'message',
                'data' => [
                    'sell_id',
                    'pickup_code',
                    'establishment',
                    'created_at',
                ],
            ])
            ->assertJson([
                'message' => 'Código de retiro obtenido exitosamente',
                'data' => [
                    'pickup_code' => $pickupCode,
                ],
            ]);
    }

    #[Test]
    public function it_fails_to_get_purchase_code_for_non_existent_sell(): void
    {
        $this->actingAs($this->customer);

        $response = $this->getJson('/api/customer/pack-reservations/99999/pickup-code');

        $response->assertStatus(404)
            ->assertJson([
                'error' => 'Compra no encontrada',
            ]);
    }

    #[Test]
    public function it_fails_to_get_purchase_code_for_different_customer(): void
    {
        $this->actingAs($this->customer);

        // Crear otro customer
        $anotherCustomer = User::factory()->withRole(UserRole::CUSTOMER->value)->create([
            'state' => UserState::ACTIVE->value,
        ]);

        // Crear una venta para el otro customer
        $pickupCode = 'XYZ789-UVW012';
        $sell = \App\Models\Sell::factory()->create([
            'bought_by' => $anotherCustomer->id,
            'sold_by' => $this->establishment->id,
            'pickup_code' => $pickupCode,
        ]);

        // Intentar obtener el código con el customer original
        $response = $this->getJson("/api/customer/pack-reservations/{$sell->id}/pickup-code");

        $response->assertStatus(403)
            ->assertJson([
                'error' => 'Compra no encontrada',
            ]);
    }

    #[Test]
    public function it_fails_to_get_purchase_code_without_authentication(): void
    {
        $sell = \App\Models\Sell::factory()->create([
            'bought_by' => $this->customer->id,
            'sold_by' => $this->establishment->id,
            'pickup_code' => 'TEST-CODE-123',
        ]);

        $response = $this->getJson("/api/customer/pack-reservations/{$sell->id}/pickup-code");

        $response->assertStatus(401);
    }

    #[Test]
    public function it_can_get_customer_purchase_history(): void
    {
        $this->actingAs($this->customer);

        $sell1 = \App\Models\Sell::factory()->create([
            'bought_by' => $this->customer->id,
            'sold_by' => $this->establishment->id,
            'pickup_code' => 'CODE-001-ABC',
            'state' => \App\Enums\SellState::PICKED_UP->value,
            'is_picked_up' => true,
            'created_at' => now()->subDays(5),
        ]);

        $sell2 = \App\Models\Sell::factory()->create([
            'bought_by' => $this->customer->id,
            'sold_by' => $this->establishment->id,
            'pickup_code' => 'CODE-002-DEF',
            'is_picked_up' => false,
            'created_at' => now()->subDays(2),
        ]);

        $sell3 = \App\Models\Sell::factory()->create([
            'bought_by' => $this->customer->id,
            'sold_by' => $this->establishment->id,
            'pickup_code' => 'CODE-003-GHI',
            'state' => \App\Enums\SellState::PICKED_UP->value,
            'is_picked_up' => true,
            'created_at' => now()->subDay(),
        ]);

        \App\Models\SellDetail::factory()->create([
            'sell_id' => $sell1->id,
            'offer_id' => $this->offer->id,
            'offer_quantity' => 2,
            'pack_price' => 250,
            'pack_name' => 'Pack 1',
            'pack_description' => 'Description 1',
        ]);

        \App\Models\SellDetail::factory()->create([
            'sell_id' => $sell2->id,
            'offer_id' => $this->offer->id,
            'offer_quantity' => 3,
            'pack_price' => 250,
            'pack_name' => 'Pack 2',
            'pack_description' => 'Description 2',
        ]);

        \App\Models\SellDetail::factory()->create([
            'sell_id' => $sell3->id,
            'offer_id' => $this->offer->id,
            'offer_quantity' => 1,
            'pack_price' => 300,
            'pack_name' => 'Pack 3',
            'pack_description' => 'Description 3',
        ]);

        $anotherCustomer = User::factory()->withRole(UserRole::CUSTOMER->value)->create([
            'state' => UserState::ACTIVE->value,
        ]);

        \App\Models\Sell::factory()->create([
            'bought_by' => $anotherCustomer->id,
            'sold_by' => $this->establishment->id,
            'pickup_code' => 'CODE-004-JKL',
        ]);

        $response = $this->getJson('/api/customer/pack-reservations/history');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'message',
                'data' => [
                    '*' => [
                        'sell_id',
                        'is_picked_up',
                        'created_at',
                        'establishment' => [
                            'id',
                            'name',
                            'address',
                        ],
                        'offers' => [
                            '*' => [
                                'offer_id',
                                'offer_quantity',
                                'pack_name',
                                'pack_description',
                                'pack_price',
                            ],
                        ],
                    ],
                ],
            ])
            ->assertJson([
                'message' => 'Historial de compras obtenido exitosamente',
            ]);

        $responseData = $response->json('data');
        $this->assertCount(2, $responseData);

        $this->assertEquals($sell3->id, $responseData[0]['sell_id']);
        $this->assertEquals($sell1->id, $responseData[1]['sell_id']);

        $this->assertArrayNotHasKey('pickup_code', $responseData[0]);
    }

    #[Test]
    public function it_orders_history_by_picked_up_at_descending(): void
    {
        $this->actingAs($this->customer);

        $olderCreatedButLatestPickedUp = \App\Models\Sell::factory()->create([
            'bought_by' => $this->customer->id,
            'sold_by' => $this->establishment->id,
            'state' => \App\Enums\SellState::PICKED_UP->value,
            'is_picked_up' => true,
            'picked_up_at' => now()->subMinutes(5),
            'created_at' => now()->subHours(4),
            'pickup_code' => 'HIST-ORDER-1',
        ]);

        $newerCreatedButEarlierPickedUp = \App\Models\Sell::factory()->create([
            'bought_by' => $this->customer->id,
            'sold_by' => $this->establishment->id,
            'state' => \App\Enums\SellState::PICKED_UP->value,
            'is_picked_up' => true,
            'picked_up_at' => now()->subHour(),
            'created_at' => now()->subHours(2),
            'pickup_code' => 'HIST-ORDER-2',
        ]);

        $response = $this->getJson('/api/customer/pack-reservations/history');

        $response->assertStatus(200);
        $ids = collect($response->json('data'))->pluck('sell_id')->all();

        $this->assertSame([
            $olderCreatedButLatestPickedUp->id,
            $newerCreatedButEarlierPickedUp->id,
        ], $ids);
    }

    #[Test]
    public function it_returns_empty_array_when_customer_has_no_purchases(): void
    {
        $this->actingAs($this->customer);

        $response = $this->getJson('/api/customer/pack-reservations/history');

        $response->assertStatus(200)
            ->assertJson([
                'message' => 'Historial de compras obtenido exitosamente',
                'data' => [],
            ]);
    }

    #[Test]
    public function it_creates_single_sell_when_buying_multiple_offers_with_same_pickup_schedule(): void
    {
        Event::fake([PurchaseCompleted::class]);
        $this->actingAs($this->customer);

        $pickupStart = now()->addHours(2)->startOfMinute();
        $pickupEnd = now()->addHours(4)->startOfMinute();

        $offer1 = Offer::factory()->active()->create([
            'food_establishment_id' => $this->establishment->id,
            'pickup_start_datetime' => $pickupStart,
            'expiration_datetime' => $pickupEnd,
            'quantity' => 5,
            'price' => 2000,
        ]);

        $offer2 = Offer::factory()->active()->create([
            'food_establishment_id' => $this->establishment->id,
            'pickup_start_datetime' => $pickupStart,
            'expiration_datetime' => $pickupEnd,
            'quantity' => 5,
            'price' => 3000,
        ]);

        $prepareResponse = $this->postJson('/api/customer/pack-reservations/prepare', [
            'food_establishment_id' => $this->establishment->id,
            'offers' => [
                ['id' => $offer1->id, 'quantity' => 1],
                ['id' => $offer2->id, 'quantity' => 2],
            ],
        ]);

        $purchaseToken = $prepareResponse->json('data.purchase_token');

        $buyResponse = $this->postJson('/api/customer/pack-reservations/confirm', [
            'purchase_token' => $purchaseToken,
        ]);

        $buyResponse->assertStatus(200)
            ->assertJsonPath('data.sells_count', 1)
            ->assertJsonCount(1, 'data.sells');

        $this->assertNotNull($buyResponse->json('data.sell_id'));
        $this->assertNotNull($buyResponse->json('data.pickup_code'));
        $this->assertEquals(1, \App\Models\Sell::where('bought_by', $this->customer->id)->count());
    }

    #[Test]
    public function it_splits_into_multiple_sells_with_independent_pickup_codes_when_offers_have_different_pickup_schedules(): void
    {
        Event::fake([PurchaseCompleted::class]);
        $this->actingAs($this->customer);

        $lunchStart = now()->addHours(2)->startOfMinute();
        $lunchEnd = now()->addHours(4)->startOfMinute();

        $dinnerStart = now()->addHours(8)->startOfMinute();
        $dinnerEnd = now()->addHours(10)->startOfMinute();

        $lunchOffer = Offer::factory()->active()->create([
            'food_establishment_id' => $this->establishment->id,
            'title' => 'Pack Almuerzo',
            'pickup_start_datetime' => $lunchStart,
            'expiration_datetime' => $lunchEnd,
            'quantity' => 5,
            'price' => 2500,
        ]);

        $dinnerOffer = Offer::factory()->active()->create([
            'food_establishment_id' => $this->establishment->id,
            'title' => 'Pack Cena',
            'pickup_start_datetime' => $dinnerStart,
            'expiration_datetime' => $dinnerEnd,
            'quantity' => 5,
            'price' => 3500,
        ]);

        $prepareResponse = $this->postJson('/api/customer/pack-reservations/prepare', [
            'food_establishment_id' => $this->establishment->id,
            'offers' => [
                ['id' => $lunchOffer->id, 'quantity' => 1],
                ['id' => $dinnerOffer->id, 'quantity' => 2],
            ],
        ]);

        $purchaseToken = $prepareResponse->json('data.purchase_token');

        $buyResponse = $this->postJson('/api/customer/pack-reservations/confirm', [
            'purchase_token' => $purchaseToken,
        ]);

        $buyResponse->assertStatus(200)
            ->assertJsonPath('data.sells_count', 2)
            ->assertJsonCount(2, 'data.sells');

        $sellsData = $buyResponse->json('data.sells');
        $this->assertNotEquals($sellsData[0]['pickup_code'], $sellsData[1]['pickup_code']);
        $this->assertNotEquals($sellsData[0]['sell_id'], $sellsData[1]['sell_id']);

        $sellsInDb = \App\Models\Sell::where('bought_by', $this->customer->id)->orderBy('id')->get();
        $this->assertCount(2, $sellsInDb);
        $this->assertNotEquals($sellsInDb[0]->pickup_code, $sellsInDb[1]->pickup_code);

        $maxPickupDates = $sellsInDb->map(fn ($s) => $s->max_pickup_datetime->toDateTimeString())->toArray();
        $this->assertContains($lunchEnd->toDateTimeString(), $maxPickupDates);
        $this->assertContains($dinnerEnd->toDateTimeString(), $maxPickupDates);

        Event::assertDispatchedTimes(PurchaseCompleted::class, 2);
    }
}
