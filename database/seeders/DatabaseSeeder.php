<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\Product;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        //Create admin user
        User::create([
            'name'=>'Admin User',
            'email'=>'admin@example.com',
            'password'=>bcrypt('password'),
            'role'=>'admin',
        ]);

        //  Create employee user
        User::create([
            'name'=>'Employee User',
            'email'=>'employee@example.com',
            'password'=>bcrypt('password'),
            'role'=>'employee',
        ]);

        // Create categories
        $categories = ['Handbags', 'Accessories', 'Cardigans'];
        foreach($categories as $category){
            Category::create(['name' => $category]);
        }

        //Create products
        $products = [
            ['name'=>'Crochet Handbag','category_id'=>1, 'sku'=>'HB001','price'=>49.99,'quantity'=>100],
            ['name'=>'Leather Wallet','category_id'=>2, 'sku'=>'AC001','price'=>19.99,'quantity'=>200],
            ['name'=>'Wool Cardigan','category_id'=>3, 'sku'=>'CA001','price'=>59.99,'quantity'=>150],
        ];
        foreach($products as $product){
            Product::create($product);
        }

        //  generate random users with factory
        User::factory()->count(10)->create();

        //  generate random products with factory
        Product::factory()->count(20)->create();
    }
}
