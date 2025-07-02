<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class UserDepositSubmittedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $amount;
    protected $user;
    /**
     * Create a new notification instance.
     */
    public function __construct($amount, $user)
    {
        $this->amount = $amount;
        $this->user = $user;
    }

    /**
     * Get the notification's delivery channels.
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('New Deposit Submitted')
            ->line("A user has submitted a deposit request.")
            ->line('User: ' . $this->user->name)
            ->line('Email: ' . $this->user->email)
            ->line('Amount: ' . formatAmount($this->amount))
            ->action('View Deposits', route('admin.transactions.index'))
            ->line('Please review it in the admin panel.');
    }

    /**
     * Get the array representation of the notification (for database).
     */
    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'user_deposit',
            'amount' => $this->amount,
            'user_id' => auth()->id(),
            'user_name' => $this->user->name,
            'user_email' => $this->user->email,
            'message' => 'A new deposit request has been submitted.',
            'url' => route('admin.transactions.index'),
        ];
    }
}
