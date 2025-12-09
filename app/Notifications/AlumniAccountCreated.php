<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AlumniAccountCreated extends Notification
{
    use Queueable;

    protected $password;

    /**
     * Create a new notification instance.
     */
    public function __construct(string $password)
    {
        $this->password = $password;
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
    public function toMail(object $notifiable): MailMessage
    {
        $loginUrl = url('\login');

        return (new MailMessage)
            ->subject('Youe Alumni Account is Ready')
            ->greeting("Hello {$notifiable->name},")
            ->line('Your alumni accout has been created and approved.')
            ->line("Email: {$notifiable->email}")
            ->line("Temporary password: {$this->password}")
            ->action('Login and change password', $loginUrl)
            ->line('Please change your password afetr logging in.');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
