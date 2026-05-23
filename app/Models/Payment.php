<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'bill_id', 
        'customer_id', 
        'amount_paid', 
        'payment_method', 
        'payment_date'
    ];

    public function bill()
    {
        return $this->belongsTo(Bill::class);
    }
}