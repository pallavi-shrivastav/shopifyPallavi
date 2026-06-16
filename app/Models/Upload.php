<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Upload extends Model
{
    protected $fillable = [
        'file_name',
        'total_products',
        'processed_products',
        'success_products',
        'failed_products',
        'status'
    ];

    public function products()
    {
        return $this->hasMany(Product::class);
        
    }
}