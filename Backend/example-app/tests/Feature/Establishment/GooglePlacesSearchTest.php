<?php

use App\Enums\UserRole;
use App\Enums\UserState;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    Role::firstOrCreate(['name' => UserRole::SELLER->value, 'guard_name' => 'web']);

    $this->seller = User::factory()->create([
        'state' => UserState::REGISTERING->value,
    ]);
    $this->seller->assignRole(UserRole::SELLER->value);
});

test('places search returns 503 with clear spanish message when api key is missing', function () {
    Config::set('services.google.places_api_key', null);

    $response = $this->actingAs($this->seller)
        ->getJson('/api/places/search?query=Panaderia+Salta');

    $response->assertStatus(503)
        ->assertJsonPath('status', 'API_KEY_MISSING')
        ->assertJsonPath('error_code', 'GOOGLE_PLACES_UNAVAILABLE')
        ->assertJsonPath('results', [])
        ->assertJsonStructure(['status', 'error_code', 'message', 'results']);
});

test('places search returns 503 when google responds with request denied', function () {
    Config::set('services.google.places_api_key', 'invalid-key');

    Http::fake([
        'maps.googleapis.com/*' => Http::response([
            'error_message' => 'You must use an API key to authenticate each request.',
            'results' => [],
            'status' => 'REQUEST_DENIED',
        ], 200),
    ]);

    $response = $this->actingAs($this->seller)
        ->getJson('/api/places/search?query=Panaderia+Salta');

    $response->assertStatus(503)
        ->assertJsonPath('status', 'REQUEST_DENIED')
        ->assertJsonPath('error_code', 'GOOGLE_PLACES_UNAVAILABLE')
        ->assertJsonPath('results', []);
});

test('places search passes through ok and zero_results responses', function () {
    Config::set('services.google.places_api_key', 'valid-key');

    Http::fake([
        'maps.googleapis.com/*' => Http::sequence()
            ->push([
                'results' => [
                    ['place_id' => 'ChIJ123', 'name' => 'Panadería Salta', 'formatted_address' => 'Av. Belgrano 500'],
                ],
                'status' => 'OK',
            ], 200)
            ->push([
                'results' => [],
                'status' => 'ZERO_RESULTS',
            ], 200),
    ]);

    $this->actingAs($this->seller)
        ->getJson('/api/places/search?query=Panaderia+Salta')
        ->assertStatus(200)
        ->assertJsonPath('status', 'OK')
        ->assertJsonCount(1, 'results');

    $this->actingAs($this->seller)
        ->getJson('/api/places/search?query=ComercioInexistente')
        ->assertStatus(200)
        ->assertJsonPath('status', 'ZERO_RESULTS')
        ->assertJsonCount(0, 'results');
});
