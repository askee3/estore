<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    public function run()
    {
        DB::table('products')->insert(
            [
                'name' => 'Men\'s Produit 1',
                'description' => 'Description du produit 1',
                'price' => 19.99, 
                'quantity' => 10,
                'category' => 'Men',
                'image' => 'products/a.jpeg', // Store only the filename inside 'storage/app/public/products/'
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Women\'s Produit 1',
                'description' => 'Description du produit 1',
                'price' => 19.99, 
                'quantity' => 10,
                'category' => 'Women',
                'image' => 'products/b.jpeg', // Store only the filename inside 'storage/app/public/products/'
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Kids\'s Produit 1',
                'description' => 'Description du produit 1',
                'price' => 19.99, 
                'quantity' => 10,
                'category' => 'Kids',
                'image' => 'products/c.jpeg', // Store only the filename inside 'storage/app/public/products/'
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Electronics Produit 1',
                'description' => 'Description du produit 1',
                'price' => 19.99, 
                'quantity' => 10,
                'category' => 'Electronics',
                'image' => 'products/d.jpeg', // Store only the filename inside 'storage/app/public/products/'
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Cars & Moto Produit 1',
                'description' => 'Description du produit 1',
                'price' => 19.99, 
                'quantity' => 10,
                'category' => 'Cars & Moto',
                'image' => 'products/e.jpeg', // Store only the filename inside 'storage/app/public/products/'
                'created_at' => now(),
                'updated_at' => now(),
            ]
            

        );
    }
}