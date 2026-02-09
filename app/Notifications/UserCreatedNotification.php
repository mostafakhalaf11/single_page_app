<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class UserCreatedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public User $user;
    /**
     * Create a new notification instance.
     */
    public function __construct(User $user)
    {
        $this->user = $user;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail($notifiable)
    {
        return (new \Illuminate\Notifications\Messages\MailMessage)
            ->subject('New User Created: ' . $this->user->name)
            ->view('emails.layout', [
                'subject'  => 'New User Created: ' . $this->user->name,
                'greeting' => 'Hello Admin!',
                'body'  => 'A new user has been created with the following details:',
                'lines' => [
                    ['label' => 'Name', 'value' => $this->user->name],
                    ['label' => 'Email', 'value' => $this->user->email],
                ],
                'action'   => [
                    'label' => 'Edit User',
                    'url'   => url('/users/' . $this->user->id . '/edit'),
                ],
                'subcopy'  => 'If you have trouble, contact support. - ' . config('app.name') . ' Team',
                'subcopy_link' => [
                    'url'  => url('/'),
                    'text' => 'Contact Support',
                ],

            ]);
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'user_id' => $this->user->id,
            'user_name' => $this->user->name,
            'user_email' => $this->user->email,
            'user_type' => $this->user->type,
        ];
    }
}
