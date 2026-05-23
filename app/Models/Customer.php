<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = ['name', 'phone', 'total_spent', 'total_due'];

    public function bills() {
        return $this->hasMany(Bill::class);
    }
}