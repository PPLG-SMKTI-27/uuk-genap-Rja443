<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
   public function run(): void
   {
       Category::create([
           'category_name' => 'elektronik',
           'description' => 'nyetrum'
       ]);

       Category::create([
           'category_name' => 'biasa',
           'description' => 'ga nyetrum'
       ]);


   }
}