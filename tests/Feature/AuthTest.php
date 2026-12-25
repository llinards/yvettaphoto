<?php

use App\User;
use Illuminate\Support\Facades\Route;

use function Pest\Laravel\assertAuthenticatedAs;
use function Pest\Laravel\assertGuest;
use function Pest\Laravel\call;
use function Pest\Laravel\get;
use function Pest\Laravel\post;

it('sends guests to the login page from every admin address', function () {
  $adminRoutes = collect(Route::getRoutes()->getRoutes())
    ->filter(fn ($route) => str_starts_with($route->uri(), 'admin'));

  expect($adminRoutes)->not->toBeEmpty();

  $adminRoutes->each(function ($route) {
    $url = preg_replace('/\{[^}]+\}/', '1', $route->uri());

    call($route->methods()[0], $url)->assertRedirect('/login');
  });
});

it('shows the dashboard to a signed-in user', function () {
  signIn();

  get('/admin')->assertSuccessful();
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
  post('/register')->assertNotFound();
});
