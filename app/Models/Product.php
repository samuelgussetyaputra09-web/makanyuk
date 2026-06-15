<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Category;
use App\Models\OrderDetail;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'nama_produk',
        'harga',
        'stok',
        'gambar',
        'deskripsi',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function orderDetails()
    {
        return $this->hasMany(OrderDetail::class);
    }
}
