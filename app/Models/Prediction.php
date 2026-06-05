<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prediction extends Model
{
    protected $fillable = [
        'product_id',
        'predicted_quantity',
        'for_date',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}