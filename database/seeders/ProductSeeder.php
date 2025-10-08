<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::create([
            'name' => 'choco',
            'price' => 1000,
            'quantity' => 10,
            'description' => 'choco',
            'image' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcT6AK8RRcW_OiwA9gNP_AdDCkW1ojdcWO3LhQ&s'

        ]);
        //
    }
}
