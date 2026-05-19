<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

// Seeder to recreate Oracle sequences to match seeded data IDs
class OracleSequencesSeeder extends Seeder
{
    public function run(): void
    {
        $sequences = [
            ['sequence' => 'USERR_SEQ', 'max_id' => 36],
            ['sequence' => 'CATEGORYS_SEQ', 'max_id' => 10],
            ['sequence' => 'SHOP_SEQ', 'max_id' => 8],
            ['sequence' => 'PRODUCT_SEQ', 'max_id' => 25],
            ['sequence' => 'COLLECTION_SLOT_SEQ', 'max_id' => 10],
            ['sequence' => 'ORDERS_SEQ', 'max_id' => 25],
            ['sequence' => 'PAYMENT_SEQ', 'max_id' => 25],
            ['sequence' => 'REVIEW_SEQ', 'max_id' => 10],
            ['sequence' => 'CART_SEQ', 'max_id' => 0],
            ['sequence' => 'WISHLIST_SEQ', 'max_id' => 0],
            ['sequence' => 'OFFER_SEQ', 'max_id' => 0],
        ];

        foreach ($sequences as $seq) {
            $nextId = $seq['max_id'] > 0 ? $seq['max_id'] + 1 : 1;

            $this->dropSequenceIfExists($seq['sequence']);
            DB::statement("CREATE SEQUENCE {$seq['sequence']} START WITH {$nextId} INCREMENT BY 1 NOCACHE");
        }
    }

    private function dropSequenceIfExists(string $sequence): void
    {
        DB::statement(
            "BEGIN\n".
            "  EXECUTE IMMEDIATE 'DROP SEQUENCE {$sequence}';\n".
            "EXCEPTION\n".
            "  WHEN OTHERS THEN\n".
            "    IF SQLCODE != -2289 THEN\n".
            "      RAISE;\n".
            "    END IF;\n".
            'END;'
        );
    }
}
