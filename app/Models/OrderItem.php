<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $table = 'order_items';
    
    // Composite primary key
    protected $primaryKey = ['order_id', 'product_id'];
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'order_id',
        'product_id',
        'car_brand',
        'car_model',
        'quantity',
        'unit_price',
        'need_installation',
        'area_id',
        'installation_price',
        'installation_date',
        'installation_time',
        'subtotal',
    ];

    protected $casts = [
        'need_installation' => 'boolean',
        'installation_date' => 'date',
        'unit_price' => 'decimal:2',
        'installation_price' => 'decimal:2',
        'subtotal' => 'decimal:2',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id', 'order_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id', 'product_id');
    }

    public function area()
    {
        return $this->belongsTo(InstallationArea::class, 'area_id', 'area_id');
    }
}