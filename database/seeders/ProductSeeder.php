<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::create([
            'name' => 'Laptop',
            'quantity' => 10,
            'price' => 999.99
        ]);
        
        Product::create([
            'name' => 'Mouse',
            'quantity' => 50,
            'price' => 29.99
        ]);
        
        Product::create([
            'name' => 'Keyboard',
            'quantity' => 30,
            'price' => 79.99
        ]);
        
        Product::create([
            'name' => 'Monitor',
            'quantity' => 15,
            'price' => 299.99
        ]);
        
        Product::create([
            'name' => 'USB Cable',
            'quantity' => 100,
            'price' => 9.99
        ]);
        
        Product::create([
            'name' => 'Headset',
            'quantity' => 25,
            'price' => 49.99
        ]);
        
        $this->command->info('Products seeded successfully!');
    }
}