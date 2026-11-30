<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class TicketActivityNotification extends Notification
{
    use Queueable;

    public function __construct(
        public readonly int $ticketId,
        public readonly string $ticketCode,
        public readonly string $title,
        public readonly string $message,
        public readonly string $type = 'info',
        public readonly ?string $url = null,
    ) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $allowedTypes = ['info', 'warning', 'success', 'danger'];
        $normalizedType = in_array($this->type, $allowedTypes, true) ? $this->type : 'info';

        $targetUrl = $this->url ?? match ($notifiable->role ?? null) {
            'admin' => route('admin.dashboard'),
            'tech'  => route('tech.workspace'),
            default => route('client.dashboard'),
        };

        return [
            'ticket_id'   => $this->ticketId,
            'ticket_code' => $this->ticketCode,
            'title'       => $this->title,
            'message'     => $this->message,
            'type'        => $normalizedType,
            'url'         => $targetUrl,
        ];
    }
}
