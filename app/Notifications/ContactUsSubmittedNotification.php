<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Messages\DatabaseMessage;

class ContactUsSubmittedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $contactData;

    public function __construct($contactData)
    {
        $this->contactData = $contactData;
    }

    public function via($notifiable)
    {
        return ['mail']; // Store the notification in the database
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('New Contact Us Form Submission')
            ->greeting('Hello Admin,')
            ->line('You have received a new message from the Contact Us form.')
            ->line('**Name:** ' . $this->contactData['name'])
            ->line('**Email:** ' . $this->contactData['email'])
            ->line('**Phone:** ' . $this->contactData['phone'])
            ->line('**Subject:** ' . ($this->contactData['subject'] ?? 'N/A'))
            ->line('**Message:**')
            ->line(nl2br(e($this->contactData['message'])))
            ->salutation('Regards, ' . config('app.name'));
    }
}
