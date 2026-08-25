<?php

namespace App\Models\WPIC;

use Illuminate\Database\Eloquent\Model;

class Warehouse extends Model
{
    //
    protected $table = 'warehouse_wpic';
    protected $fillable = [
        'id',
        'name',
        'address',
    ];

    public function inventory()
    {
        return $this->hasMany(Inventory::class, 'warehouse_id', 'id');
    }

}
