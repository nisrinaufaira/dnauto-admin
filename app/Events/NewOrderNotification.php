<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class NewOrderNotification implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $order;
    public $message;

    public function __construct($order)
    {
        $this->order = $order;
        $this->message = "Pesanan baru #{$order->order_id} dari {$order->user->full_name}";
    }

    public function broadcastOn()
    {
        return new Channel('admin-notifications');
    }

    public function broadcastAs()
    {
        return 'new-order';
    }

    public function broadcastWith()
    {
        return [
            'order_id' => $this->order->order_id,
            'customer' => $this->order->user->full_name,
            'total' => $this->order->total_amount,
            'message' => $this->message,
            'url' => route('admin.orders.show', $this->order->order_id),
        ];
    }
}
