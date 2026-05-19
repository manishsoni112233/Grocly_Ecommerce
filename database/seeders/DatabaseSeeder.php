<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

// Seeder that calls all other seeders in the correct order to populate the database
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            CategoriesSeeder::class,
            ShopsSeeder::class,
            ProductsSeeder::class,
            CollectionSlotsSeeder::class,
            OffersSeeder::class,
            OrdersSeeder::class,
            OrderItemsSeeder::class,
            PaymentsSeeder::class,
            ReviewsSeeder::class,
            CartWishlistSeeder::class,
            SessionsSeeder::class,
            PasswordResetTokensSeeder::class,
            OracleSequencesSeeder::class,
        ]);
    }
}
