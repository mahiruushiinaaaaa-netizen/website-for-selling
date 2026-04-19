<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin user
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@bakery.com',
            'password' => Hash::make('password'),
            'is_admin' => true,
            'verification_status' => 'verified',
        ]);

        // Test Customer
        User::factory()->create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => Hash::make('password'),
            'is_admin' => false,
            'verification_status' => 'pending',
        ]);

        // Categories
        $bread = Category::create(['name' => 'Breads', 'slug' => 'breads']);
        $donut = Category::create(['name' => 'Donuts', 'slug' => 'donuts']);
        $drinks = Category::create(['name' => 'Milktea & Drinks', 'slug' => 'drinks']);

        // Products - Breads
        Product::create([
            'category_id' => $bread->id,
            'name' => 'Classic Pandesal',
            'slug' => 'classic-pandesal',
            'description' => 'Soft, airy, and baked fresh every morning. The perfect Filipino breakfast staple.',
            'price' => 5.00,
        ]);

        Product::create([
            'category_id' => $bread->id,
            'name' => 'Ube Cheese Pandesal',
            'slug' => 'ube-cheese-pandesal',
            'description' => 'Premium purple yam dough filled with melted cheese core. A crowd favorite!',
            'price' => 15.00,
        ]);

        // Products - Donuts
        Product::create([
            'category_id' => $donut->id,
            'name' => 'Classic Glazed',
            'slug' => 'classic-glazed',
            'description' => 'Light and fluffy yeast donut dipped in our signature vanilla glaze.',
            'price' => 25.00,
        ]);

        Product::create([
            'category_id' => $donut->id,
            'name' => 'Choco Overload',
            'slug' => 'choco-overload',
            'description' => 'Dark chocolate ganache topping with crushed cocoa nibs and drizzle.',
            'price' => 35.00,
        ]);

        // Products - Drinks
        Product::create([
            'category_id' => $drinks->id,
            'name' => 'Lower Bala Special Milk Tea',
            'slug' => 'lower-bala-special',
            'description' => 'Our signature blend with creamy milk, brown sugar pearls, and a sea salt foam.',
            'price' => 85.00,
        ]);

        Product::create([
            'category_id' => $drinks->id,
            'name' => 'Fruit Soda Mix: Strawberry',
            'slug' => 'strawberry-soda',
            'description' => 'Refreshing sparkling soda with real fruit bits and a hint of mint.',
            'price' => 65.00,
        ]);

        // COMBOS - The "Combo Selling" feature
        Product::create([
            'category_id' => $bread->id, // Categorizing under bread but it's a combo
            'name' => 'Breakfast Bundle (Pandesal + Milk Tea)',
            'slug' => 'breakfast-bundle',
            'description' => '10pcs Classic Pandesal + 1 Large Special Milk Tea. Save ₱15!',
            'price' => 120.00,
        ]);

        Product::create([
            'category_id' => $donut->id,
            'name' => 'Donut Box of 6 (Baker\'s Choice)',
            'slug' => 'donut-box-6',
            'description' => 'An assorted box of our 6 best-selling donut flavors of the day.',
            'price' => 165.00,
        ]);
    }
}
