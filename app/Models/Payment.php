<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'order_id',
        'metode_pembayaran',
        'jumlah_bayar',
        'tanggal_bayar',
        'status_pembayaran',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    protected static function booted()
    {
        static::created(function ($payment) {

            if ($payment->status_pembayaran === 'lunas') {

                $payment->order->update([
                    'status' => 'selesai',
                ]);

            }

        });
    }
}