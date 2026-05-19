<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

// Seeder to insert product review records
class ReviewsSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('REVIEW')->insert([
            ['Review_ID' => 1, 'Product_ID' => 1, 'Customer_ID' => 7, 'Admin_ID' => 1, 'Rating' => 5, 'Comments' => 'The ribeye was absolutely fantastic, melts in the mouth.', 'Status' => 'Approved', 'Created_At' => now()],
            ['Review_ID' => 2, 'Product_ID' => 10, 'Customer_ID' => 8, 'Admin_ID' => 1, 'Rating' => 4, 'Comments' => 'Very fresh cod, batter stuck to it perfectly. Great quality.', 'Status' => 'Approved', 'Created_At' => now()],
            ['Review_ID' => 3, 'Product_ID' => 16, 'Customer_ID' => 9, 'Admin_ID' => 1, 'Rating' => 5, 'Comments' => 'Love these teacakes, proper Yorkshire taste.', 'Status' => 'Approved', 'Created_At' => now()],
            ['Review_ID' => 4, 'Product_ID' => 4, 'Customer_ID' => 11, 'Admin_ID' => null, 'Rating' => 2, 'Comments' => 'Chicken was a bit smaller than expected for the price.', 'Status' => 'Pending', 'Created_At' => now()],
            ['Review_ID' => 5, 'Product_ID' => 6, 'Customer_ID' => 12, 'Admin_ID' => null, 'Rating' => 5, 'Comments' => 'Sweetest rhubarb I have had all season!', 'Status' => 'Pending', 'Created_At' => now()],
            ['Review_ID' => 6, 'Product_ID' => 19, 'Customer_ID' => 13, 'Admin_ID' => 1, 'Rating' => 5, 'Comments' => 'Classic Wensleydale. Crumbly and fresh.', 'Status' => 'Approved', 'Created_At' => now()],
            ['Review_ID' => 7, 'Product_ID' => 20, 'Customer_ID' => 14, 'Admin_ID' => 1, 'Rating' => 1, 'Comments' => 'Arrived with the jar completely smashed. Furious.', 'Status' => 'Rejected', 'Created_At' => now()],
            ['Review_ID' => 8, 'Product_ID' => 14, 'Customer_ID' => 15, 'Admin_ID' => 1, 'Rating' => 4, 'Comments' => 'King prawns were massive, made a lovely curry.', 'Status' => 'Approved', 'Created_At' => now()],
            ['Review_ID' => 9, 'Product_ID' => 2, 'Customer_ID' => 17, 'Admin_ID' => null, 'Rating' => 3, 'Comments' => 'Sausages were okay but a bit too peppery for the kids.', 'Status' => 'Pending', 'Created_At' => now()],
            ['Review_ID' => 10, 'Product_ID' => 8, 'Customer_ID' => 20, 'Admin_ID' => 1, 'Rating' => 5, 'Comments' => 'Perfect potatoes for my Sunday roast.', 'Status' => 'Approved', 'Created_At' => now()],
        ]);
    }
}
