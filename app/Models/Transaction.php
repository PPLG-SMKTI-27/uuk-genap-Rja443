<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
       'product_name',
       'transaction_no',
       'date',
       'customer_name',
       'total_price',
       'status'
       
   ];
}
