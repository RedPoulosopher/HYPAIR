<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\URL;

class NotificationEmailVerification extends VerifyEmail
{
    public function toMail($notifiable)
    {
        $url = $this->verificationUrl($notifiable);
        return (new MailMessage)
            ->subject('HYPAIR : Vérification de votre adresse email')
            ->view('mail.email_verification', [
                'user' => $notifiable,
                'url' => $url,
            ]);
    }
}
