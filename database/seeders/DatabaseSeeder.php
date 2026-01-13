<?php

namespace Database\Seeders;

use App\Models\User;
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
/*         // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]); */

        //create admin user
        User::create([
            'name'=>'Admin User',
            'email'=>'admin@example.com',
            'password'=>bcrypt('password'),
            'role'=>'admin',
        ]);
        //create employee user
        User::create([
            'name'=>'Employee User',
            'email'=>'employee@example.com',
            'password'=>bcrypt('password'),
            'role'=>'employee',
        ]);
          User::create([
            'name'=>'Employee User',
            'email'=>'employee@example.com',
            'password'=>bcrypt('password'),
            'role'=>'employee',
        ]);
        //create categories
        $categories = ['handbags', 'accessories', 'cardigans'];
        foreach($categories as $category){
            \App\Models\Category::create(['name'=>$category]);
        };
        //create products
        $products=[
            ['name'=>'crochet handbag','category_id'=>1, 'sku'=>'HB001','price'=>49.99,'stock_quantity'=>100],
            ['name'=>'leather wallet','category_id'=>2, 'sku'=>'AC001','price'=>19.99,'stock_quantity'=>200],
            ['name'=>'wool cardigan','category_id'=>3, 'sku'=>'CA001','price'=>59.99,'stock_quantity'=>150],
        ];
        foreach($products as $product){
            \App\Models\Product::create($product);
        }
    }
}