<?php

namespace Database\Seeders;

use App\Models\{Category, Product, User};
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // It's good practice to disable foreign key checks when truncating tables.
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        User::truncate();
        Category::truncate();
        Product::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Admin user
        User::insert([
            'name'     => 'Admin',
            'email'    => 'admin@shop.com',
            'password' => bcrypt('password'),
            'is_admin' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Sample categories
        $categories = collect(['Electronics', 'Clothing', 'Books', 'Home & Garden'])->map(fn ($name) => [
            'name' => $name,
            'slug' => Str::slug($name),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Category::insert($categories->all());

        // Sample products
        $electronicsCategory = Category::where('slug', 'electronics')->first();
        $clothingCategory = Category::where('slug', 'clothing')->first();
        $booksCategory = Category::where('slug', 'books')->first();

        $products = collect([
            ['name' => 'Wireless Headphones', 'category_id' => $electronicsCategory->id, 'price' => 79.99, 'stock' => 50],
            ['name' => 'Smartphone Case',     'category_id' => $electronicsCategory->id, 'price' => 14.99, 'stock' => 100],
            ['name' => 'Cotton T-Shirt',      'category_id' => $clothingCategory->id, 'price' => 24.99, 'stock' => 200],
            ['name' => 'Denim Jeans',         'category_id' => $clothingCategory->id, 'price' => 49.99, 'stock' => 80],
            ['name' => 'Laravel for Beginners','category_id' => $booksCategory->id, 'price' => 29.99, 'stock' => 30],
            ['name' => 'Clean Code',          'category_id' => $booksCategory->id, 'price' => 34.99, 'stock' => 25],
        ])->map(fn ($p) => [
            'name'        => $p['name'],
            'slug'        => Str::slug($p['name']),
            'description' => 'A great ' . $p['name'] . ' for everyday use.',
            'category_id' => $p['category_id'],
            'price'       => $p['price'],
            'stock'       => $p['stock'],
            'created_at'  => now(),
            'updated_at'  => now(),
        ]);

        Product::insert($products->all());
    }
}
