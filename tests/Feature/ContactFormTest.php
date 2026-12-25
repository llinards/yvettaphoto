<?php

use App\Livewire\ContactForm;
use App\Mail\Contact;
use App\Models\Site;
use Database\Seeders\SiteContentSeeder;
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
        ->assertSee('The message could not be sent. Please write to info@yvettaphoto.com instead.')
        ->assertSet('message', 'Is "Uncontrolled" available as a print?');
});

it('includes the spam trap in the form', function () {
    fakePhotoDisks();
    seed(SiteContentSeeder::class);

    get('/contact-me')->assertSeeLivewire(ContactForm::class)->assertSee('name="valid_from"', false)->assertSee('name="my_name_', false);
});

it('drops messages caught by the spam trap', function (Closure $changes) {
    Mail::fake();

    contactForm($changes())->call('send')->assertForbidden();

    Mail::assertNothingSent();
})->with([
    'trap field filled in' => [fn () => ['trap.my_name' => 'Bot']],
    'sent too quickly' => [fn () => ['trap.valid_from' => (string) EncryptedTime::create(now()->addSeconds(3))]],
    'time stamp forged' => [fn () => ['trap.valid_from' => 'forged']],
]);

it('no longer accepts messages sent straight to the old address without the form', function () {
    Mail::fake();

    post('/send-email', ['name' => 'Bot', 'email' => 'bot@example.com', 'body' => 'Buy now'])->assertMethodNotAllowed();

    Mail::assertNothingSent();
});
