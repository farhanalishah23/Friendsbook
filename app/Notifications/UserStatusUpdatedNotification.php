<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class UserStatusUpdatedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $user;

    // Constructor to accept the new status
    public function __construct($user)
    {
        $this->user = $user;
    }

    // Define the delivery channels
    public function via($notifiable)
    {
        return ['mail', 'database'];  // We are using the mail channel
    }

    // Define the email structure
    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Account Status Updated')
            ->greeting("Hello! {$this->user->name}.")
            ->line("Your account status has been updated to (" . formatLabel($this->user->fields->status) . ").")
            ->action('View Account', route('feed'))  // Add a link to the profile or account page
            ->line('Thank you for using our application!');
    }

    // Optionally, you can also add a database notification (unnecessary here, but can be useful for both).
    public function toDatabase($notifiable)
    {
        return [
            'status' => $this->user->fields->status,
            'message' => "Your account status has been updated to (" . formatLabel($this->user->fields->status) . ").",
            'source' => 'user_account_status_updated'
        ];
    }
}
