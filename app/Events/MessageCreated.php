<?php

namespace App\Events;

use App\Models\Message;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MessageCreated implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public Message $message
    ) {
        $this->message->loadMissing(['conversation', 'sender']);
    }

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel(
                'conversation.'.$this->message->conversation_id
            ),
            new PrivateChannel(
                'visitor-conversation.'.$this->message->conversation->uuid
            ),
        ];
    }

    public function broadcastAs(): string
    {
        return 'message.created';
    }

    public function broadcastWith(): array
    {
        return [
            'id' => $this->message->id,
            'conversation_id' => $this->message->conversation_id,
            'conversation_uuid' => $this->message->conversation->uuid,
            'sender_id' => $this->message->sender_id,
            'sender_type' => $this->message->sender_type,
            'sender_name' => $this->message->sender?->name,
            'message_type' => $this->message->message_type,
            'content' => $this->message->content,
            'attachments' => $this->message->attachments,
            'is_read' => $this->message->is_read,
            'created_at' => $this->message->created_at?->toISOString(),
        ];
    }
}
