<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class TenantOnboardingMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $tenantUrl,
        public string $email,
        public string $password,
    ) {
    }

    public function build(): self
    {
        return $this->subject('Your workspace is ready')
            ->view('emails.tenants.onboarding');
    }
}
