<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InstallationArea extends Model
{
    protected $table = 'installation_areas';
    protected $primaryKey = 'area_id';
    public $timestamps = false;

    protected $fillable = [
        'area_name',
        'installation_price',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'installation_price' => 'decimal:2',
    ];
}