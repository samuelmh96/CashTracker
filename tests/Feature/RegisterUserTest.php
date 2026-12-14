<?php

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Notification;
use App\Notifications\VerifyEmail;
use Illuminate\Support\Facades\URL;


uses(RefreshDatabase::class);

it('shows registration screen', function () {
    $response = $this->get(route('register'));

    $response->assertOk();
    $response->assertStatus(200);
    $response->assertSee('Registrarse');
    $response->assertSee('Registrarme');
    $response->assertSeeInOrder(['Registrarse', 'Registrarme']);
});

it('registers a new user as unverified and dispatches the registered event', function () {

    Event::fake();

    $response = $this->post(route('register.store'), [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => 'password',
        'password_confirmation' => 'password'
    ]);

    $response->assertRedirect(route('verification.notice'));

    $user = User::where('email', 'test@example.com')->first();
    expect($user)->not()->toBeNull();
    expect($user->name)->toBe('Test User');
    expect($user->email)->toBe('test@example.com');
    expect($user->hasVerifiedEmail())->toBeFalse();

    Event::assertDispatched(Registered::class);
});

it('should validate required fields when the request body is empty', function () {
    $response = $this->post(route('register.store'), []);

    $response->assertSessionHasErrors(['name', 'email', 'password']);

    $response->assertSessionHasErrors([
        'name' => 'El nombre es obligatorio.',
        'email' => 'El correo electrónico es obligatorio.',
        'password' => 'La contraseña es obligatoria.',
    ]);
});

it('factory duplicate email addresses', function () {
    User::factory()->create([
        'email' => 'test@example.com'
    ]);

    $response = $this->post(route('register.store'), [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => 'password',
        'password_confirmation' => 'password'
    ]);

    $response->assertRedirect();
    $response->assertSessionHasErrors([
        'email' => 'El correo electrónico ya está en uso.',
    ]);
});

it('sends the verification email notification after registration', function () {

    Notification::fake();

    $this->post(route('register.store'), [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => 'password',
        'password_confirmation' => 'password'
    ]);

    $user = User::where('email', 'test@example.com')->first();

    Notification::assertSentTo($user, VerifyEmail::class);
});

it('verifies the user email from the signed verification link', function () {
    $user = User::factory()->unverified()->create(); // Create an unverified user

    $verificationUrl = URL::temporarySignedRoute(
        'verification.verify',
        now()->addMinutes(60),
        [
            'id' => $user->id,
            'hash' => sha1($user->email),
        ]
    ); // Generate a signed verification URL

    $response = $this->actingAs($user)->get($verificationUrl); // Simulate the user clicking the verification link

    $response->assertRedirect(route('dashboard')); // Assert that the user is redirected to the dashboard after verification

    expect($user->hasVerifiedEmail())->toBeTrue(); // Assert that the user's email is now verified
});

it('does not allow an unverified user to access the dashboard', function () {
    $user = User::factory()->unverified()->create(); // Create an unverified user

    $response = $this->actingAs($user)->get(route('dashboard')); // Simulate the user trying to access the dashboard

    $response->assertRedirect(route('verification.notice')); // Assert that the user is redirected to the verification notice page
});

it('allows a verified user to access the dashboard', function () {
    $user = User::factory()->create([
        'email_verified_at' => now(),
    ]);// Create a verified user

    $response = $this->actingAs($user)->get(route('dashboard')); // Simulate the verified user accessing the dashboard

    $response->assertOk(); // Assert that the user can access the dashboard
});
