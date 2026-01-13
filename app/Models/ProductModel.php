<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class ProductModel extends Model
{
    //
    use HasFactory;

    protected $fillable=[
        'category_id',
        'name',
        'sku',
        'price',
        'stock_quantity',
    ];
    public function Category()
    {
        return $this->belongsTo(Category::class);
    }
}
