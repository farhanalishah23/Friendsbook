<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewNewsletterSubscriberNotification extends Notification
{
    use Queueable;

    protected $phone;

    public function __construct($phone)
    {
        $this->phone = $phone;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'source' => 'newsletter_subscription',
            'message' => "New newsletter subscription: {$this->phone}",
            'phone' => $this->phone,
        ];
    }
}
