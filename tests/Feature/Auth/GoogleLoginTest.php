<?php

use App\Models\Category;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;
use Laravel\Socialite\Contracts\Provider;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;

function fakeGoogleUser(array $attributes = []): SocialiteUser
{
    return SocialiteUser::fake(array_merge([
        'id' => 'google-123',
        'name' => 'Budi',
        'email' => 'budi@example.com',
        'avatar' => 'https://example.com/budi.jpg',
        'verified_email' => true,
    ], $attributes));
}

function fakeGoogleProvider(?SocialiteUser $user = null): void
{
    $provider = Mockery::mock(Provider::class);
    $provider->shouldReceive('user')->andReturn($user ?? fakeGoogleUser());

    Socialite::shouldReceive('driver')->with('google')->andReturn($provider);
}

it('redirects guests from the fast entry screen to the login page', function () {
    $this->get(route('catat'))->assertRedirect(route('login'));
});

it('redirects guests from the home page to the login page', function () {
    $this->get(route('home'))->assertRedirect(route('login'));
});

it('redirects authenticated users from the home page to the fast entry screen', function () {
    $this->actingAs(User::factory()->create());

    $this->get(route('home'))->assertRedirect(route('catat'));
});

it('renders the Google sign-in screen', function () {
    $this->get(route('login'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('auth/login')
            ->where('googleRedirectUrl', route('auth.google.redirect'))
        );
});

it('redirects the user to the Google consent screen', function () {
    $provider = Mockery::mock(Provider::class);
    $provider->shouldReceive('redirect')
        ->once()
        ->andReturn(redirect('https://accounts.google.com/o/oauth2/auth'));

    Socialite::shouldReceive('driver')->with('google')->andReturn($provider);

    $this->get(route('auth.google.redirect'))
        ->assertRedirect('https://accounts.google.com/o/oauth2/auth');
});

it('creates a user with default categories on the first Google sign-in', function () {
    fakeGoogleProvider();

    $this->get(route('auth.google.callback'))->assertRedirect(route('catat'));

    $this->assertAuthenticated();

    $user = User::sole();

    expect($user->name)->toBe('Budi')
        ->and($user->email)->toBe('budi@example.com')
        ->and($user->google_id)->toBe('google-123')
        ->and($user->avatar_url)->toBe('https://example.com/budi.jpg')
        ->and($user->timezone)->toBe(config('app.timezone'))
        ->and($user->email_verified_at)->not->toBeNull()
        ->and($user->categories()->orderBy('sort_order')->pluck('name')->all())
        ->toBe(['Makan', 'Transport', 'Belanja', 'Tagihan', 'Lainnya']);
});

it('logs in an existing user without duplicating the default categories', function () {
    fakeGoogleProvider();

    $this->get(route('auth.google.callback'))->assertRedirect(route('catat'));
    $this->post(route('logout'))->assertRedirect(route('login'));
    $this->get(route('auth.google.callback'))->assertRedirect(route('catat'));

    expect(User::count())->toBe(1)
        ->and(Category::count())->toBe(5);
});

it('links Google to an existing account with the same verified email', function () {
    $user = User::factory()->create([
        'email' => 'budi@example.com',
        'google_id' => null,
        'avatar_url' => null,
    ]);

    fakeGoogleProvider();

    $this->get(route('auth.google.callback'))->assertRedirect(route('catat'));

    expect(User::count())->toBe(1)
        ->and($user->fresh()->google_id)->toBe('google-123');
});

it('does not link an unverified Google email to an existing account', function () {
    $user = User::factory()->create([
        'email' => 'budi@example.com',
        'google_id' => null,
    ]);

    fakeGoogleProvider(fakeGoogleUser(['verified_email' => false]));

    $this->get(route('auth.google.callback'))->assertRedirect(route('login'));

    $this->assertGuest();
    expect($user->fresh()->google_id)->toBeNull();
});

it('redirects back to the login page when Google authentication fails', function () {
    $provider = Mockery::mock(Provider::class);
    $provider->shouldReceive('user')->andThrow(new RuntimeException('Access denied'));

    Socialite::shouldReceive('driver')->with('google')->andReturn($provider);

    $this->get(route('auth.google.callback'))->assertRedirect(route('login'));

    $this->assertGuest();
    expect(User::count())->toBe(0);
});

it('logs the user out', function () {
    $this->actingAs(User::factory()->create())
        ->post(route('logout'))
        ->assertRedirect(route('login'));

    $this->assertGuest();
});
