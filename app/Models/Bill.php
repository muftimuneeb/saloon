<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bill extends Model {

    protected $fillable = [
        'invoice_no',
        'customer_id',
        'user_id',
        'staff_id',         // ← ADDED: was missing, caused staff not to save
        'subtotal',
        'discount_type',    // DB ENUM must allow: 'none', 'percentage', 'flat'
        'discount_value',
        'discount_amount',
        'total_amount',
        'paid_amount',
        'due_amount',
        'payment_method',
    ];

    public function customer() {
        return $this->belongsTo(Customer::class);
    }

    public function staff() {
        return $this->belongsTo(User::class, 'staff_id'); // ← Fixed: was 'user_id', should be 'staff_id'
    }

    public function items() {
        return $this->hasMany(BillItem::class);
    }

    // A bill can have many partial payments
    public function partial_payments() {
        return $this->hasMany(Payment::class);
    }
}