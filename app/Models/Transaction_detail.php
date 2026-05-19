<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction_detail extends Model
{
    protected $fillable = [
       'product_name',
       'transaction_id',
       'product_id',
       'quantity',
       'unit_price',
       'subtotal'
       
   ];
}
