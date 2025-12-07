<?php

namespace App\Notifications;

use App\Broadcasting\SmsChannel;
use App\Models\Contact;
use App\Models\User;
use App\Services\Helper\ShortCodeParser;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class UserManualSmsNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(
        public User|Contact $user,
        public ?string $subject,
        public string $message_body,
        public ?array $variables = []
    ) {
        //
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return [SmsChannel::class];
    }

    /**
     * Determine the notification's delivery delay.
     *
     * @return array<string, \Illuminate\Support\Carbon>
     */
    public function withDelay(object $notifiable): array
    {
        return [
            SmsChannel::class => now()->addMinutes(3),
        ];
    }

    /**
     * Get the sms representation of the notification.
     */
    public function toSms(object $notifiable): array
    {
        return [
            'subject' => $this->subject,
            'message' => ShortCodeParser::parse($this->message_body, $this->user),
        ];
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
