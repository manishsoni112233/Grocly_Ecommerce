<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

// Seeder to insert product category records
class CategoriesSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('CATEGORYS')->insert([
            ['Category_ID' => 1, 'Category_Name' => 'Meat', 'Category_Description' => 'Fresh meat'],
            ['Category_ID' => 2, 'Category_Name' => 'Sausages', 'Category_Description' => 'Fresh sausages'],
            ['Category_ID' => 3, 'Category_Name' => 'Vegetables', 'Category_Description' => 'Fresh veg'],
            ['Category_ID' => 4, 'Category_Name' => 'Fruits', 'Category_Description' => 'Fresh fruits'],
            ['Category_ID' => 5, 'Category_Name' => 'Fish', 'Category_Description' => 'Fresh fish'],
            ['Category_ID' => 6, 'Category_Name' => 'Shellfish', 'Category_Description' => 'Crustaceans'],
            ['Category_ID' => 7, 'Category_Name' => 'Bread', 'Category_Description' => 'Fresh loaves'],
            ['Category_ID' => 8, 'Category_Name' => 'Pastries', 'Category_Description' => 'Sweet treats'],
            ['Category_ID' => 9, 'Category_Name' => 'Dairy', 'Category_Description' => 'Cheese & Butter'],
            ['Category_ID' => 10, 'Category_Name' => 'Pantry', 'Category_Description' => 'Chutneys & Jams'],
        ]);
    }
}
