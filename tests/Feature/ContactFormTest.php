<?php

use App\Livewire\ContactForm;
use App\Mail\Contact;
use App\Models\Site;
use Database\Seeders\SiteContentSeeder;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;
use Spatie\Honeypot\EncryptedTime;

use function Pest\Laravel\get;
use function Pest\Laravel\post;
use function Pest\Laravel\seed;

/**
 * The form as a visitor leaves it after a few seconds of writing.
 *
 * @param  array<string, string>  $changes
 */
function contactForm(array $changes = []): Testable
{
    return Livewire::test(ContactForm::class)->set([
        'name' => 'Anna Berzina',
        'email' => 'anna@example.com',
        'message' => 'Is "Uncontrolled" available as a print?',
        'trap.valid_from' => (string) EncryptedTime::create(now()->subSecond()),
        ...$changes,
    ]);
}

function visitFrom(string $ip): void
{
    app()->rebinding('request', fn (Application $app, Request $request) => $request->server->set('REMOTE_ADDR', $ip));
}

it('sends the message to the site mailbox and thanks the visitor', function () {
    Mail::fake();

    contactForm()->call('send')->assertHasNoErrors()->assertSee('Thank you! Your message has been sent.')->assertDontSee('<form', false);

    Mail::assertSent(Contact::class, 'info@yvettaphoto.com');
    Mail::assertSentCount(1);
});

it('sends the message to the address from the settings', function () {
    Mail::fake();
    Site::current()->update(['contact_email' => 'studio@example.com']);

    contactForm()->call('send');

    Mail::assertSent(Contact::class, 'studio@example.com');
});

it('puts the visitor details in the message, escapes them and answers to the visitor', function () {
    $mail = new Contact('Anna Berzina', 'anna@example.com', "Hello \"Iveta\"\n<script>alert(1)</script>");

    $mail->assertHasSubject('Jauna ziņa no yvettaphoto.com: Anna Berzina');
    $mail->assertHasReplyTo('anna@example.com', 'Anna Berzina');
    $mail->assertSeeInHtml('Anna Berzina');
    $mail->assertSeeInHtml('anna@example.com');
    $mail->assertSeeInHtml("Hello &quot;Iveta&quot;<br />\n&lt;script&gt;", false);
    $mail->assertDontSeeInHtml('<script>', false);
    $mail->assertSeeInText('Hello "Iveta"');
});

it('explains what is missing or wrong and keeps the rest', function (array $changes, string $field, string $explanation) {
    Mail::fake();

    contactForm($changes)->call('send')
        ->assertHasErrors([$field => $explanation])
        ->assertSee($explanation)
        ->assertSet('message', $changes['message'] ?? 'Is "Uncontrolled" available as a print?');

    Mail::assertNothingSent();
})->with([
    'no name' => [['name' => ''], 'name', 'Please write your name.'],
    'no email' => [['email' => ''], 'email', 'Please write your email address, so Iveta can answer.'],
    'invalid email' => [['email' => 'not-an-address'], 'email', 'This email address does not look right.'],
    'no message' => [['message' => ''], 'message', 'Please write a message.'],
    'endless message' => [['message' => str_repeat('a', 5001)], 'message', 'Please keep the message under 5000 characters.'],
]);

it('tells the visitor when sending fails and keeps the message', function () {
    Mail::shouldReceive('to')->andThrow(new RuntimeException('Mail server is down'));

    contactForm()->call('send')
        ->assertSee('The message could not be sent. Please use the email address on this page instead.')
        ->assertSet('message', 'Is "Uncontrolled" available as a print?');
});

it('includes the spam trap in the form', function () {
    fakePhotoDisks();
    seed(SiteContentSeeder::class);

    get('/contact-me')->assertSeeLivewire(ContactForm::class)->assertSee('name="valid_from"', false)->assertSee('name="my_name_', false);
});

it('drops messages caught by the spam trap, logs why and tells a person what to do', function (Closure $changes) {
    Mail::fake();
    Log::spy();

    contactForm($changes())->call('send')
        ->assertSee('Please wait a few seconds and send it again, or use the email address on this page.')
        ->assertSet('message', 'Is "Uncontrolled" available as a print?');

    Mail::assertNothingSent();
    Log::shouldHaveReceived('notice')->once()->with('Contact form message blocked', ['reason' => 'spam trap', 'ip' => '127.0.0.1']);
})->with([
    'trap field filled in' => [fn () => ['trap.my_name' => 'Bot']],
    'trap fields missing' => [fn () => ['trap.valid_from' => null]],
    'sent too quickly' => [fn () => ['trap.valid_from' => (string) EncryptedTime::create(now()->addSeconds(3))]],
    'time stamp forged' => [fn () => ['trap.valid_from' => 'forged']],
]);

it('lets one visitor send five messages in an hour', function () {
    Mail::fake();
    Log::spy();

    foreach (range(1, 5) as $ignored) {
        contactForm()->call('send')->assertHasNoErrors();
    }

    contactForm()->call('send')->assertSee('You have sent several messages already. Please try again in an hour, or use the email address on this page.');
    Mail::assertSentCount(5);
    Log::shouldHaveReceived('notice')->once()->with('Contact form message blocked', ['reason' => 'too many messages', 'ip' => '127.0.0.1']);

    visitFrom('203.0.113.7');
    contactForm()->call('send')->assertHasNoErrors();
    Mail::assertSentCount(6);

    visitFrom('127.0.0.1');
    $this->travel(61)->minutes();
    contactForm()->call('send')->assertHasNoErrors();
    Mail::assertSentCount(7);
});

it('does not count messages that still need a correction', function () {
    Mail::fake();

    foreach (range(1, 6) as $ignored) {
        contactForm(['email' => 'not-an-address'])->call('send')->assertHasErrors('email');
    }

    contactForm()->call('send')->assertHasNoErrors();
    Mail::assertSentCount(1);
});

it('keeps the email address out of the page source but readable without scripts', function () {
    fakePhotoDisks();
    seed(SiteContentSeeder::class);

    get('/contact-me')->assertDontSee('info@yvettaphoto.com')->assertSee('info [at] yvettaphoto.com')->assertSee('data-mailto="'.base64_encode('info@yvettaphoto.com').'"', false);
    get('/purchase')->assertDontSee('info@yvettaphoto.com')->assertSee('data-mailto="'.base64_encode('info@yvettaphoto.com').'">here</a>', false);
});

it('no longer accepts messages sent straight to the old address without the form', function () {
    Mail::fake();

    post('/send-email', ['name' => 'Bot', 'email' => 'bot@example.com', 'body' => 'Buy now'])->assertMethodNotAllowed();

    Mail::assertNothingSent();
});
