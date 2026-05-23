<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    // This array tells Laravel it is safe to save these specific fields
    protected $fillable = ['name', 'price', 'stock_quantity'];
}