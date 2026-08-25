<?php

namespace App\Models\WPIC;

use Illuminate\Database\Eloquent\Model;

class Products extends Model
{
    //
    protected $table = 'products_wpic';
    protected $fillable = [
        'id',
        'sku',
        'name',
        'description',
        'image',
        'costprice',
        'sellingprice',
        'category_id',
        'created_at',
        'updated_at',
    ];
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }
    public function inventory()
    {
        return $this->hasMany(
            Inventory::class,
            'product_id',
            'id'
        );
    }
    public function warehouse()
    {
        return $this->hasManyThrough(Warehouse::class, Inventory::class);
    }

}
