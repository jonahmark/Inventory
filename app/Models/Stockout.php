<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockOut extends Model
{
    protected $fillable = [
        'product_id',
        'quantity',
        'customer',
        'issued_date',
        'notes'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}