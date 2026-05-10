<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\Category;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get existing categories
        $electronics = Category::where('name', 'Electronics')->first();
        $furniture = Category::where('name', 'Furniture')->first();

        // Get suppliers
        $supplierIds = Supplier::pluck('id')->toArray();

        // Product 1
        $product1 = Product::create([
            'category_id' => $electronics->id,
            'name' => 'Laptop',
            'description' => 'Gaming laptop with RTX graphics',
            'price' => 5999.99,
            'stock' => 15
        ]);

        $product1->suppliers()->attach([
            $supplierIds[0] ?? null,
            $supplierIds[1] ?? null
        ]);

        // Product 2
        $product2 = Product::create([
            'category_id' => $electronics->id,
            'name' => 'Mechanical Keyboard',
            'description' => 'RGB mechanical keyboard',
            'price' => 299.90,
            'stock' => 50
        ]);

        $product2->suppliers()->attach([
            $supplierIds[0] ?? null
        ]);

        // Product 3
        $product3 = Product::create([
            'category_id' => $furniture->id,
            'name' => 'Office Chair',
            'description' => 'Ergonomic office chair',
            'price' => 899.50,
            'stock' => 8
        ]);

        $product3->suppliers()->attach([
            $supplierIds[1] ?? null
        ]);
    }
}
