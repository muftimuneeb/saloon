<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 
        'service_ids', 
        'original_price', 
        'package_price'
    ];

    /**
     * The attributes that should be cast.
     * This automatically handles JSON conversion for the database
     */
    protected $casts = [
        'service_ids' => 'array',
    ];
}