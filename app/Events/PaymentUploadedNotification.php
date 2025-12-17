<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PaymentUploadedNotification implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $payment;
    public $message;

    public function __construct($payment)
    {
        $this->payment = $payment;
        $this->message = "Bukti pembayaran baru untuk order #{$payment->order_id}";
    }

    public function broadcastOn()
    {
        return new Channel('admin-notifications');
    }

    public function broadcastAs()
    {
        return 'payment-uploaded';
    }

    public function broadcastWith()
    {
        return [
            'payment_id' => $this->payment->payment_proof_id,
            'order_id' => $this->payment->order_id,
            'message' => $this->message,
            'url' => route('admin.payments.index'),
        ];
    }
}
