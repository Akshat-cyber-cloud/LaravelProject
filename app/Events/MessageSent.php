<?php

namespace App\Events;

use App\Models\ChatMessage;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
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
    public function __construct(ChatMessage $message)
    {
        $this->message = $message;
        // Eager load the sender relationship if not already loaded
        if (!$this->message->relationLoaded('sender')) {
            $this->message->load('sender');
        }
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('chat.' . $this->message->receiver_id),
        ];
    }

    /**
     * The event's broadcast name.
     */
    public function broadcastAs(): string
    {
        return 'MessageSent';
    }

    /**
     * Get the data to broadcast.
     *
     * @return array<string, mixed>
     */
    public function broadcastWith(): array
    {
        return [
            'id' => (string) $this->message->id,
            'sender_id' => (string) $this->message->sender_id,
            'receiver_id' => (string) $this->message->receiver_id,
            'message' => $this->message->message,
            'created_at' => $this->message->created_at ? $this->message->created_at->toIso8601String() : now()->toIso8601String(),
            'created_at_diff' => $this->message->created_at ? $this->message->created_at->diffForHumans() : 'Just now',
            'sender_name' => $this->message->sender->name ?? 'User',
            'avatar' => 'https://ui-avatars.com/api/?name=' . urlencode($this->message->sender->name ?? 'User') . '&background=random&color=fff&size=32'
        ];
    }
}
