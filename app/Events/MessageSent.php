<?php

namespace App\Events;

use App\Models\Message;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MessageSent implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $message;

    /**
     * Create a new event instance.
     */
    public function __construct(Message $message)
    {
        $this->message = $message;
    }

    /**
     * Channel spesifik per chat
     */
    public function broadcastOn()
    {
    // return new Channel('chat');
    return new PrivateChannel('chat.' . $this->message->chat_id);
    }

    //nama event yg diterima frontend
    public function broadcastAs(): string
    {
        return 'MessageSent';
    }

    /**
     * Data yang dikirim ke frontend
     */
    public function broadcastWith()
    {
        $this->message->loadMissing('sender.profile');

        $payload = [
            'id' => $this->message->id,
            'chat_id' => $this->message->chat_id,
            'sender_id' => $this->message->sender_id,
            'receiver_id' => $this->message->receiver_id,
            'content' => $this->message->content,
            'created_at' => $this->message->created_at ? $this->message->created_at->toISOString() : now()->toISOString(),
            'sender' => [
                'id' => $this->message->sender?->id,
                'name' => $this->message->sender?->name ?? 'User',
                'profile' => [
                    'avatar_url' => $this->message->sender?->profile?->avatar_url ?? null,
                ],
            ],
        ];

        return array_merge($payload, [
            'message' => $payload,
        ]);
    }
}

