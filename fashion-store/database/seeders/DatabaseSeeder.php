<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Create categories with hierarchy
        $women = Category::create(['name' => 'Wanita', 'level' => 0]);
        $men = Category::create(['name' => 'Pria', 'level' => 0]);
        
        // Women subcategories
        $womenClothing = Category::create([
            'parent_id' => $women->id,
            'name' => 'Pakaian Wanita',
            'level' => 1
        ]);
        
        Category::create(['parent_id' => $womenClothing->id, 'name' => 'Atasan', 'level' => 2]);
        Category::create(['parent_id' => $womenClothing->id, 'name' => 'Bawahan', 'level' => 2]);
        Category::create(['parent_id' => $womenClothing->id, 'name' => 'Dress', 'level' => 2]);
        
        Category::create(['parent_id' => $women->id, 'name' => 'Tas Wanita', 'level' => 1]);
        Category::create(['parent_id' => $women->id, 'name' => 'Sepatu Wanita', 'level' => 1]);
        
        // Men subcategories
        $menClothing = Category::create([
            'parent_id' => $men->id,
            'name' => 'Pakaian Pria',
            'level' => 1
        ]);
        
        Category::create(['parent_id' => $menClothing->id, 'name' => 'Kemeja', 'level' => 2]);
        Category::create(['parent_id' => $menClothing->id, 'name' => 'Kaos', 'level' => 2]);
        Category::create(['parent_id' => $menClothing->id, 'name' => 'Jaket', 'level' => 2]);
        
        // Create 100 sample products with complete data
        Product::factory(100)->create();
    }
}
