<?php

use App\Models\parfum;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('login screen can be rendered', function () {
    $response = $this->get('/login');

    $response->assertOk();
    $response->assertSee('Welcome back');
    $response->assertSee('Continue with Google');
});

test('user can login with valid credentials', function () {
    $user = User::factory()->create([
        'email' => 'test@example.app',
        'password' => 'logintest123',
    ]);

    $response = $this->post('/login', [
        'email' => 'test@example.app',
        'password' => 'logintest123',
    ]);

    $response->assertRedirect('/');
    $this->assertAuthenticatedAs($user);
});

test('user cannot login with invalid password', function () {
    User::factory()->create([
        'email' => 'test@example.app',
        'password' => 'logintest123',
    ]);

    $response = $this->from('/login')->post('/login', [
        'email' => 'test@example.app',
        'password' => 'wrong-password',
    ]);

    $response->assertRedirect('/login');
    $response->assertSessionHasErrors('email');
    $this->assertGuest();
});

test('authenticated user can see dashboard', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get('/');

    $response->assertOk();
    $response->assertSee('Admin Dashboard');
});

test('authenticated user can create parfum via http request', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post('/parfums', [
        'name' => 'Bleu Noir',
        'brand' => 'Maison Test',
        'category' => 'Luxury',
        'price' => 250000,
        'stock' => 12,
        'description' => 'Fresh and elegant scent',
    ]);

    $response->assertRedirect('/parfums');

    $this->assertDatabaseHas('parfums', [
        'name' => 'Bleu Noir',
        'brand' => 'Maison Test',
        'category' => 'Luxury',
    ]);
});

test('authenticated user can update parfum via http request', function () {
    $user = User::factory()->create();
    $parfum = parfum::create([
        'name' => 'Classic',
        'brand' => 'Maison Test',
        'category' => 'Daily',
        'price' => 100000,
        'stock' => 5,
        'description' => 'Initial',
    ]);

    $response = $this->actingAs($user)->put("/parfums/{$parfum->id}", [
        'name' => 'Classic Intense',
        'brand' => 'Maison Test',
        'category' => 'Daily',
        'price' => 150000,
        'stock' => 8,
        'description' => 'Updated',
    ]);

    $response->assertRedirect('/parfums');

    $this->assertDatabaseHas('parfums', [
        'id' => $parfum->id,
        'name' => 'Classic Intense',
        'stock' => 8,
    ]);
});

test('authenticated user can delete parfum via http request', function () {
    $user = User::factory()->create();
    $parfum = parfum::create([
        'name' => 'Classic',
        'brand' => 'Maison Test',
        'category' => 'Daily',
        'price' => 100000,
        'stock' => 5,
        'description' => 'Initial',
    ]);

    $response = $this->actingAs($user)->delete("/parfums/{$parfum->id}");

    $response->assertRedirect('/parfums');
    $this->assertDatabaseMissing('parfums', [
        'id' => $parfum->id,
    ]);
});
