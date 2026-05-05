<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Supplier;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin and staff users
        $admin = User::factory()->admin()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
        ]);

        $staff = User::factory()->create([
            'name' => 'Staff User',
            'email' => 'staff@example.com',
        ]);

        // Create test categories
        $categories = [
            Category::create(['name' => 'Electronics', 'description' => 'Electronic items and gadgets']),
            Category::create(['name' => 'Clothing', 'description' => 'Apparel and fashion items']),
            Category::create(['name' => 'Food & Beverages', 'description' => 'Food and drink products']),
            Category::create(['name' => 'Books', 'description' => 'Books and reading materials']),
            Category::create(['name' => 'Furniture', 'description' => 'Furniture and home decor']),
        ];

        // Create test suppliers
        $suppliers = [];
        for ($i = 0; $i < 5; $i++) {
            $suppliers[] = Supplier::create([
                'company_name' => fake()->unique()->company(),
                'contact_person' => fake()->name(),
                'phone' => fake()->phoneNumber(),
                'email' => fake()->unique()->companyEmail(),
                'address' => fake()->address(),
            ]);
        }

        // Create test products
        $skus = [];
        $productNames = [];
        $products = [];
        
        for ($i = 0; $i < 20; $i++) {
            do {
                $sku = fake()->ean13();
            } while (in_array($sku, $skus));
            $skus[] = $sku;
            
            do {
                $name = fake()->words(3, true);
            } while (in_array($name, $productNames));
            $productNames[] = $name;
            
            $products[] = Product::create([
                'category_id' => $categories[array_rand($categories)]->id,
                'name' => $name,
                'sku' => $sku,
                'description' => fake()->paragraph(),
                'unit_price' => fake()->numberBetween(10, 1000),
                'quantity' => fake()->numberBetween(0, 100),
                'minimum_stock' => fake()->numberBetween(5, 20),
            ]);
        }

        // Attach suppliers to products
        foreach ($products as $product) {
            $supplierIds = array_rand(array_column($suppliers, 'id'), min(3, count($suppliers)));
            if (!is_array($supplierIds)) {
                $supplierIds = [$supplierIds];
            }
            $suppliersToAttach = [];
            foreach ($supplierIds as $idx) {
                $suppliersToAttach[] = $suppliers[$idx]->id;
            }
            $product->suppliers()->attach($suppliersToAttach);
        }

        // Create stock movements
        for ($i = 0; $i < 10; $i++) {
            $product = $products[array_rand($products)];
            StockMovement::create([
                'product_id' => $product->id,
                'type' => fake()->randomElement(['stock_in', 'stock_out']),
                'quantity' => fake()->numberBetween(1, 50),
                'remarks' => fake()->sentence(),
                'created_by' => $admin->id,
            ]);
        }
    }
}
