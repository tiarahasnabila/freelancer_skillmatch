<?php

namespace App\Events;

use App\Models\Notification;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class NotificationSent implements ShouldBroadcastNow
{
    use Dispatchable, SerializesModels;

    public $notification;

    public function __construct(Notification $notification)
    {
        $this->notification = $notification;
    }

    public function broadcastOn()
    {
        // Kirim ke channel private user penerima
        return [
            new PrivateChannel('user.' . $this->notification->user_id),
            new PrivateChannel('notifications.' . $this->notification->user_id),
        ];
    }

    public function broadcastAs(): string
    {
        return 'NotificationSent';
    }

    public function broadcastWith()
    {
        return [
            'id'         => $this->notification->id,
            'user_id'    => $this->notification->user_id,
            'type'       => $this->notification->type,
            'content'    => $this->notification->content,
            'link_url'   => $this->notification->link_url,
            'is_read'    => (bool) $this->notification->is_read,
            'created_at' => $this->notification->created_at ? $this->notification->created_at->diffForHumans() : 'baru saja',
            'notification' => [
                'id'         => $this->notification->id,
                'user_id'    => $this->notification->user_id,
                'type'       => $this->notification->type,
                'content'    => $this->notification->content,
                'link_url'   => $this->notification->link_url,
                'is_read'    => (bool) $this->notification->is_read,
                'created_at' => $this->notification->created_at ? $this->notification->created_at->diffForHumans() : 'baru saja',
            ]
        ];
    }
}
