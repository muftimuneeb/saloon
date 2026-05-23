<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    // Added 'status' here so it can be saved
    protected $fillable = ['name', 'price', 'status'];
}