<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentProof extends Model
{
    protected $table = 'payment_proofs';
    protected $primaryKey = 'payment_proof_id';

    // Database uses 'uploaded_at' instead of 'created_at'
    const CREATED_AT = 'uploaded_at';
    const UPDATED_AT = null;

    protected $fillable = [
        'order_id',
        'payment_type',
        'amount',
        'payment_method',
        'proof_image_url',
        'notes',
        'status',
        'verified_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'uploaded_at' => 'datetime',
        'verified_at' => 'datetime',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id', 'order_id');
    }
}