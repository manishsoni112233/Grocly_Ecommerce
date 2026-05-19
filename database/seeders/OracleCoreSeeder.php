<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

// Seed core tables from the live Oracle database into the default connection
class OracleCoreSeeder extends Seeder
{
    public function run(): void
    {
        $sourceName = 'oracle';
        $targetName = config('database.default');

        if ($targetName === $sourceName) {
            $this->command?->warn('OracleCoreSeeder skipped: source and target are both "oracle".');
            return;
        }

        $source = DB::connection($sourceName);
        $target = DB::connection($targetName);

        $truncateOrder = [
            ['table' => 'ORDER_PRODUCT', 'key' => 'order_id'],
            ['table' => 'PAYMENT', 'key' => 'payment_id'],
            ['table' => 'REVIEW', 'key' => 'review_id'],
            ['table' => 'CART_PRODUCT', 'key' => 'cart_id'],
            ['table' => 'WISHLIST_PRODUCT', 'key' => 'wishlist_id'],
            ['table' => 'OFFER_PRODUCT', 'key' => 'offer_id'],
            ['table' => 'ORDERS', 'key' => 'order_id'],
            ['table' => 'CART', 'key' => 'cart_id'],
            ['table' => 'WISHLIST', 'key' => 'wishlist_id'],
            ['table' => 'OFFER', 'key' => 'offer_id'],
            ['table' => 'COLLECTION_SLOT', 'key' => 'collection_slot_id'],
            ['table' => 'PRODUCT', 'key' => 'product_id'],
            ['table' => 'SHOP', 'key' => 'shop_id'],
            ['table' => 'TRADER', 'key' => 'trader_id'],
            ['table' => 'CUSTOMER', 'key' => 'customer_id'],
            ['table' => 'CATEGORYS', 'key' => 'category_id'],
            ['table' => 'USERR', 'key' => 'user_id'],
        ];

        $insertOrder = [
            ['table' => 'USERR', 'key' => 'user_id'],
            ['table' => 'CUSTOMER', 'key' => 'customer_id'],
            ['table' => 'TRADER', 'key' => 'trader_id'],
            ['table' => 'SHOP', 'key' => 'shop_id'],
            ['table' => 'CATEGORYS', 'key' => 'category_id'],
            ['table' => 'PRODUCT', 'key' => 'product_id'],
            ['table' => 'COLLECTION_SLOT', 'key' => 'collection_slot_id'],
            ['table' => 'ORDERS', 'key' => 'order_id'],
            ['table' => 'ORDER_PRODUCT', 'key' => 'order_id'],
            ['table' => 'PAYMENT', 'key' => 'payment_id'],
        ];

        foreach ($truncateOrder as $entry) {
            $this->truncateTable($target, $entry['table']);
        }

        foreach ($insertOrder as $entry) {
            $this->copyTable($source, $target, $entry['table'], $entry['key']);
        }
    }

    private function truncateTable($connection, string $table): void
    {
        $driver = $connection->getDriverName();

        if ($driver === 'sqlite') {
            $connection->table($table)->delete();
            $connection->statement('DELETE FROM sqlite_sequence WHERE name = ?', [$table]);
            return;
        }

        $connection->table($table)->delete();
    }

    private function copyTable($source, $target, string $table, string $key): void
    {
        $source->table($table)
            ->orderBy($key)
            ->chunk(500, function ($rows) use ($target, $table) {
                $payload = [];

                foreach ($rows as $row) {
                    $payload[] = (array) $row;
                }

                if ($payload !== []) {
                    $target->table($table)->insert($payload);
                }
            });
    }
}
