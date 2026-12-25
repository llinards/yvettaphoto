<?php

use App\Models\Site;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Route;
use Livewire\Livewire;

use function Pest\Laravel\assertAuthenticatedAs;
use function Pest\Laravel\assertGuest;
use function Pest\Laravel\call;
use function Pest\Laravel\get;
use function Pest\Laravel\post;
use function Pest\Laravel\postJson;

it('sends guests to the login page from every admin address', function () {
    $adminRoutes = collect(Route::getRoutes()->getRoutes())
        ->filter(fn ($route) => str_starts_with($route->uri(), 'admin'));

    expect($adminRoutes)->not->toBeEmpty();

    $adminRoutes->each(function ($route) {
        $url = preg_replace('/\{[^}]+\}/', '1', $route->uri());

        call($route->methods()[0], $url)->assertRedirect('/login');
    });
});

it('opens the portfolio first for a signed-in user', function () {
    signIn();

    get('/admin')->assertRedirect(route('admin.series.index'));
});

it('opens the screens without a record of their own', function (string $route) {
    signIn();

    get(route($route))->assertSuccessful();
})->with(['admin.series.index', 'admin.posts.index', 'admin.pages.index', 'admin.home', 'admin.settings']);

it('stops saving once the user is signed out', function () {
    signIn();
    preg_match('/wire:snapshot="([^"]+)"[^>]*wire:name="admin.settings-editor"/', get(route('admin.settings'))->content(), $found);
    $save = fn () => postJson(Livewire::getUpdateUri(), ['components' => [[
        'snapshot' => html_entity_decode($found[1], ENT_QUOTES),
        'updates' => ['footer' => 'Changed'],
        'calls' => [['method' => 'save', 'params' => [], 'metadata' => []]],
    ]]], ['X-Livewire' => '1']);

    Auth::forgetGuards();
    session()->flush();
    $save()->assertUnauthorized();
    expect(Site::current()->footer)->not->toBe('Changed');

    signIn();
    $save()->assertSuccessful();
    expect(Site::current()->footer)->toBe('Changed');
});

it('signs a user in with the right password', function () {
    $user = User::factory()->create(['password' => bcrypt('correct-password')]);

    $response = post('/login', ['email' => $user->email, 'password' => 'correct-password']);

    $response->assertRedirect('/admin');
    assertAuthenticatedAs($user);
});

it('rejects invalid login details', function (string $email, string $password) {
    User::factory()->create(['email' => 'iveta@example.com', 'password' => bcrypt('correct-password')]);

    $response = post('/login', ['email' => $email, 'password' => $password]);

    $response->assertSessionHasErrors(['email']);
    assertGuest();
})->with([
    'wrong password' => ['iveta@example.com', 'wrong-password'],
    'unknown address' => ['nobody@example.com', 'correct-password'],
    'not an address' => ['not-an-email', 'short'],
]);

it('blocks further login attempts after five failures', function () {
    $user = User::factory()->create(['password' => bcrypt('correct-password')]);
    foreach (range(1, 5) as $attempt) {
        post('/login', ['email' => $user->email, 'password' => 'wrong-password']);
    }

    post('/login', ['email' => $user->email, 'password' => 'correct-password']);

    assertGuest();
});

it('signs a user out', function () {
    signIn();

    $response = post('/logout');

    $response->assertRedirect('/');
    assertGuest();
});

it('does not let visitors register', function () {
    get('/register')->assertNotFound();
    post('/register')->assertMethodNotAllowed();
});

it('emails a link that opens the new password form', function () {
    Notification::fake();
    $user = User::factory()->create();

    get('/login')->assertSee(route('password.request'));
    post('/forgot-password', ['email' => $user->email])->assertSessionHas('status');

    Notification::assertSentTo($user, function (ResetPassword $notification) use ($user) {
        get($notification->toMail($user)->actionUrl)->assertSuccessful()->assertSee($user->email);

        return true;
    });
});

it('changes the password with a valid link', function () {
    $user = User::factory()->create();

    $response = post('/reset-password', [
        'token' => Password::createToken($user),
        'email' => $user->email,
        'password' => 'a-much-longer-password',
        'password_confirmation' => 'a-much-longer-password',
    ]);

    $response->assertRedirect('/login')->assertSessionHas('status');
    expect(Hash::check('a-much-longer-password', $user->refresh()->password))->toBeTrue();
});

it('keeps the old password when the reset is not valid', function (array $changes, string $errorField) {
    $user = User::factory()->create(['password' => 'the-current-password']);

    $response = post('/reset-password', [
        'token' => Password::createToken($user),
        'email' => $user->email,
        'password' => 'a-much-longer-password',
        'password_confirmation' => 'a-much-longer-password',
        ...$changes,
    ]);

    $response->assertSessionHasErrors([$errorField]);
    expect(Hash::check('the-current-password', $user->refresh()->password))->toBeTrue();
})->with([
    'made-up token' => [['token' => 'made-up'], 'email'],
    'passwords differ' => [['password_confirmation' => 'something-else'], 'password'],
    'too short' => [['password' => 'short', 'password_confirmation' => 'short'], 'password'],
]);
