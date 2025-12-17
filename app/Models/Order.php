<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $table = 'orders';
    protected $primaryKey = 'order_id';

    protected $fillable = [
        'user_id',
        'invoice_number',
        'order_date',
        'status',
        'total_amount',
        'payment_type',
        'payment_method',
        'dp_amount',
        'remaining_amount',
        'dp_paid',
        'full_paid',
        'notes',
    ];

    protected $casts = [
        'order_date' => 'date',
        'dp_paid' => 'boolean',
        'full_paid' => 'boolean',
        'total_amount' => 'decimal:2',
        'dp_amount' => 'decimal:2',
        'remaining_amount' => 'decimal:2',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class, 'order_id', 'order_id');
    }

    public function address()
    {
        return $this->hasOne(OrderAddress::class, 'order_id', 'order_id');
    }

    public function paymentProofs()
    {
        return $this->hasMany(PaymentProof::class, 'order_id', 'order_id');
    }

    // Status helper
    public function getStatusBadgeAttribute()
    {
        return match($this->status) {
            'pending' => '<span class="badge bg-warning">Pending</span>',
            'processing' => '<span class="badge bg-info">Processing</span>',
            'ready' => '<span class="badge bg-primary">Ready</span>',
            'completed' => '<span class="badge bg-success">Completed</span>',
            'cancelled' => '<span class="badge bg-danger">Cancelled</span>',
            default => '<span class="badge bg-secondary">Unknown</span>',
        };
    }
}