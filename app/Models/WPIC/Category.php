<?php

namespace App\Models\WPIC;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
  protected $table = 'category_wpic';
  protected $fillable =
    [
      'id',
      'name',
    ];
  public function products()
  {
    return $this->hasMany(Products::class);
  }

}
