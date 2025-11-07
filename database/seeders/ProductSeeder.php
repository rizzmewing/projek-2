<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run()
    {
        Product::insert([
            ['name'=>'Kopi Hitam','slug'=>'kopi-hitam','price'=>15000,'stock'=>50,'image_url'=>'https://images.unsplash.com/photo-1511920170033-f8396924c348?auto=format&fit=crop&w=800&q=80'],
            ['name'=>'Cappuccino','slug'=>'cappuccino','price'=>20000,'stock'=>50,'image_url'=>'https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=800&q=80'],
            ['name'=>'Latte','slug'=>'latte','price'=>22000,'stock'=>50,'image_url'=>'https://images.unsplash.com/photo-1523906630133-f6934a1ab2b9?auto=format&fit=crop&w=800&q=80'],
        ]);
    }
}
