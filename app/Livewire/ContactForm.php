<?php

namespace App\Livewire;

use App\Mail\Contact;
use App\Models\Site;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;
use Spatie\Honeypot\Http\Livewire\Concerns\HoneypotData;
use Spatie\Honeypot\Http\Livewire\Concerns\UsesSpamProtection;
use Throwable;

class ContactForm extends Component
{
    use UsesSpamProtection;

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
        $this->protectAgainstSpam();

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

        $address = Site::current()->contact_email;

        try {
            Mail::to($address)->send(new Contact($this->name, $this->email, $this->message));
        } catch (Throwable $exception) {
            report($exception);
            $this->addError('form', "The message could not be sent. Please write to {$address} instead.");

            return;
        }

        $this->reset('name', 'email', 'message');
        $this->isSent = true;
    }

    public function render(): View
    {
        return view('livewire.contact-form', ['site' => Site::current()]);
    }
}
