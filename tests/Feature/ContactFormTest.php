<?php

use App\Mail\Contact;
use App\Models\Site;
use Database\Seeders\SiteContentSeeder;
use Illuminate\Support\Facades\Mail;
use Spatie\Honeypot\EncryptedTime;

use function Pest\Laravel\get;
use function Pest\Laravel\post;
use function Pest\Laravel\seed;

/**
 * @param  array<string, string>  $overrides
 * @return array<string, string>
 */
function contactMessage(array $overrides = []): array
{
    return [
        'name' => 'Anna Berzina',
        'email' => 'anna@example.com',
        'body' => 'Is "Uncontrolled" available as a print?',
        'my_name_abc' => '',
        'valid_from' => (string) EncryptedTime::create(now()->subSecond()),
        ...$overrides,
    ];
}

it('sends the message to the site mailbox', function () {
    Mail::fake();

    $response = post('/send-email', contactMessage());

    $response->assertSessionHas('success', 'Thanks! Your  e-mail has been sent!');
    Mail::assertSent(Contact::class, 'info@yvettaphoto.com');
    Mail::assertSentCount(1);
});

it('sends the message to the address from the settings', function () {
    Mail::fake();
    Site::current()->update(['contact_email' => 'studio@example.com']);

    post('/send-email', contactMessage());

    Mail::assertSent(Contact::class, 'studio@example.com');
});

it('puts the visitor details in the message and escapes them', function () {
    $mail = new Contact('Anna Berzina', 'anna@example.com', '<script>alert(1)</script>');

    $mail->assertHasSubject('Jauna ziņa no yvettaphoto.com');
    $mail->assertSeeInHtml('Anna Berzina');
    $mail->assertSeeInHtml('anna@example.com');
    $mail->assertDontSeeInHtml('<script>', false);
});

it('explains which fields are missing', function () {
    Mail::fake();

    $response = post('/send-email', contactMessage(['name' => '', 'email' => '', 'body' => '']));

    $response->assertSessionHasErrors([
        'name' => 'Your name is required!',
        'email' => 'Your e-mail is required!',
        'body' => 'Your message is required!',
    ]);
    Mail::assertNothingSent();
});

it('rejects an invalid email address', function () {
    Mail::fake();

    post('/send-email', contactMessage(['email' => 'not-an-address']))
        ->assertSessionHasErrors(['email' => 'Your e-mail is not valid!']);

    Mail::assertNothingSent();
});

it('tells the visitor when sending fails', function () {
    Mail::shouldReceive('to')->andThrow(new RuntimeException('Mail server is down'));

    post('/send-email', contactMessage())->assertSessionHas('error', 'Error!');
});

it('includes the spam trap in the form', function () {
    fakePhotoDisks();
    seed(SiteContentSeeder::class);

    get('/contact-me')->assertSee('name="valid_from"', false)->assertSee('name="my_name_', false);
});

it('drops messages caught by the spam trap', function (Closure $overrides) {
    Mail::fake();

    post('/send-email', contactMessage($overrides()));

    Mail::assertNothingSent();
})->with([
    'trap field filled in' => [fn () => ['my_name_abc' => 'Bot']],
    'sent too quickly' => [fn () => ['valid_from' => (string) EncryptedTime::create(now()->addSeconds(3))]],
    'time stamp forged' => [fn () => ['valid_from' => 'forged']],
]);

it('drops messages that leave out the spam trap fields')->todo(note: 'Known gap, fixed with the contact form rebuild.');
