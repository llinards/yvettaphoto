<?php

namespace App\Livewire;

use App\Mail\Contact;
use App\Models\Site;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Component;
use Spatie\Honeypot\Exceptions\SpamException;
use Spatie\Honeypot\Http\Livewire\Concerns\HoneypotData;
use Spatie\Honeypot\SpamProtection;
use Throwable;

class ContactForm extends Component
{
    private const int MESSAGES_PER_HOUR = 5;

    public string $name = '';

    public string $email = '';

    public string $message = '';

    public bool $isSent = false;

    public HoneypotData $trap;

    public function mount(): void
    {
        $this->trap = new HoneypotData;
    }

    public function send(): void
    {
        if ($this->isCaughtByTrap()) {
            $this->block('spam trap', 'The message could not be sent. Please wait a few seconds and send it again, or use the email address on this page.');

            return;
        }

        $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'message' => ['required', 'string', 'max:5000'],
        ], [
            'name.required' => 'Please write your name.',
            'email.required' => 'Please write your email address, so Iveta can answer.',
            'email.email' => 'This email address does not look right.',
            'message.required' => 'Please write a message.',
            'message.max' => 'Please keep the message under 5000 characters.',
        ]);

        if (RateLimiter::increment('contact-form:'.request()->ip(), decaySeconds: 3600) > self::MESSAGES_PER_HOUR) {
            $this->block('too many messages', 'You have sent several messages already. Please try again in an hour, or use the email address on this page.');

            return;
        }

        try {
            Mail::to(Site::current()->contact_email)->send(new Contact($this->name, $this->email, $this->message));
        } catch (Throwable $exception) {
            report($exception);
            $this->addError('form', 'The message could not be sent. Please use the email address on this page instead.');

            return;
        }

        $this->reset('name', 'email', 'message');
        $this->isSent = true;
    }

    private function isCaughtByTrap(): bool
    {
        try {
            app(SpamProtection::class)->check($this->trap->toArray());
        } catch (SpamException) {
            return true;
        }

        return false;
    }

    /**
     * People can be caught too, so they always read what to do next.
     */
    private function block(string $reason, string $explanation): void
    {
        Log::notice('Contact form message blocked', ['reason' => $reason, 'ip' => request()->ip()]);
        $this->addError('form', $explanation);
    }

    public function render(): View
    {
        return view('livewire.contact-form', ['site' => Site::current()]);
    }
}
