<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentSubmission extends Model
{
    protected $fillable = [
        'user_id',
        'order_id',
        'total',
        'status',
        'name',
        'phone',
        'address',
        'payment_method',
        'items',
        'proof_path',
        'visitor_session_id',
        'rejection_reason',
    ];

    protected $casts = [
        'items' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
