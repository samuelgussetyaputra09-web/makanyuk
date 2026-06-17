<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\OrderDetail;
use App\Models\Payment;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'tanggal_order',
        'total_harga',
        'status',
    ];

    public function payment()
{
    return $this->hasOne(Payment::class);
}

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function orderDetails()
    {
        return $this->hasMany(OrderDetail::class);
    }
}