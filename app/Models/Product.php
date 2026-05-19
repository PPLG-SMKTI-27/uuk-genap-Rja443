<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
       'product_name',
       'category_id',
       'price',
       'stock',
       'unit'
       
   ];


    public function categories()
   {
       return $this->belongsTo(Category::class);
   }
}
