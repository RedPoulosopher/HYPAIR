<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;

class NotificationResetPassword extends ResetPassword
{
    public function toMail($notifiable)
    {
        $url = route("password.reset",["token"=>$this->token, "email"=>$notifiable->email]);

        return (new MailMessage)
            ->subject('Invitation à rejoindre la plateforme')
            ->view('mail.reset_password', [
                'user' => $notifiable,
                'url' => $url,
            ]);
    }
}
