<?php

namespace App\Models\WPIC;

use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
  protected $table = 'inventory_wpic';
  protected $fillable = [
    'id',
    'warehouse_id',
    'product_id',
    'quantity'
  ];

  public function product()
  {
    return $this->belongsTo(Products::class, 'product_id', 'id');
  }
  public function warehouse()
  {

    return $this->belongsTo(Warehouse::class, 'warehouse_id', 'id');
  }
}
