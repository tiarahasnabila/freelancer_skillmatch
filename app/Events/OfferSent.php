<?php

namespace App\Events;

use App\Models\Offer;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class OfferSent implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $offer;
    public $chatId;

    /**
     * Create a new event instance.
     */
    public function __construct(Offer $offer, $chatId)
    {
        $this->offer = $offer;
        $this->chatId = $chatId;
    }

    /**
     * Channel private per chat
     */
    public function broadcastOn()
    {
        return new PrivateChannel('chat.' . $this->chatId);
    }

    /**
     * Nama event di frontend
     */
    public function broadcastAs(): string
    {
        return 'OfferSent';
    }

    /**
     * Data yang dikirim ke frontend
     */
    public function broadcastWith(): array
    {
        return [
            'id' => $this->offer->id,
            'chat_id' => $this->chatId,
            'title' => $this->offer->title,
            'final_price' => $this->offer->final_price,
            'status' => $this->offer->status,
        ];
    }
}
