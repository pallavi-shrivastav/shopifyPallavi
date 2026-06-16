<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'upload_id',
        'title',
        'description',
        'price',
        'sku',
        'shopify_product_id',
        'status',
        'error_message'
    ];

    public function upload()
    {
        return $this->belongsTo(Upload::class);
    }
}