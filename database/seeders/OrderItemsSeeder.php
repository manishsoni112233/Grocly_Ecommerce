<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

// Seeder to insert order-product line items for each order
class OrderItemsSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('ORDER_PRODUCT')->insert([
            ['Order_ID' => 1, 'Product_ID' => 1, 'Shop_ID' => 1, 'Offer_ID' => null, 'Quantity' => 2, 'UnitPrice' => 15.00, 'Subtotal' => 30.00],
            ['Order_ID' => 1, 'Product_ID' => 6, 'Shop_ID' => 3, 'Offer_ID' => null, 'Quantity' => 2, 'UnitPrice' => 3.00, 'Subtotal' => 6.00],
            ['Order_ID' => 2, 'Product_ID' => 10, 'Shop_ID' => 4, 'Offer_ID' => null, 'Quantity' => 1, 'UnitPrice' => 10.00, 'Subtotal' => 10.00],
            ['Order_ID' => 2, 'Product_ID' => 21, 'Shop_ID' => 7, 'Offer_ID' => null, 'Quantity' => 1, 'UnitPrice' => 6.00, 'Subtotal' => 6.00],
            ['Order_ID' => 3, 'Product_ID' => 4, 'Shop_ID' => 2, 'Offer_ID' => null, 'Quantity' => 1, 'UnitPrice' => 9.00, 'Subtotal' => 9.00],
            ['Order_ID' => 3, 'Product_ID' => 3, 'Shop_ID' => 1, 'Offer_ID' => null, 'Quantity' => 1, 'UnitPrice' => 8.50, 'Subtotal' => 8.50],
            ['Order_ID' => 4, 'Product_ID' => 2, 'Shop_ID' => 1, 'Offer_ID' => null, 'Quantity' => 3, 'UnitPrice' => 5.00, 'Subtotal' => 15.00],
            ['Order_ID' => 5, 'Product_ID' => 12, 'Shop_ID' => 4, 'Offer_ID' => null, 'Quantity' => 2, 'UnitPrice' => 6.50, 'Subtotal' => 13.00],
            ['Order_ID' => 5, 'Product_ID' => 14, 'Shop_ID' => 5, 'Offer_ID' => null, 'Quantity' => 1, 'UnitPrice' => 6.00, 'Subtotal' => 6.00],
            ['Order_ID' => 5, 'Product_ID' => 22, 'Shop_ID' => 8, 'Offer_ID' => null, 'Quantity' => 1, 'UnitPrice' => 6.50, 'Subtotal' => 6.50],
            ['Order_ID' => 6, 'Product_ID' => 19, 'Shop_ID' => 7, 'Offer_ID' => null, 'Quantity' => 1, 'UnitPrice' => 5.50, 'Subtotal' => 5.50],
            ['Order_ID' => 6, 'Product_ID' => 20, 'Shop_ID' => 7, 'Offer_ID' => null, 'Quantity' => 1, 'UnitPrice' => 4.00, 'Subtotal' => 4.00],
            ['Order_ID' => 7, 'Product_ID' => 15, 'Shop_ID' => 6, 'Offer_ID' => null, 'Quantity' => 1, 'UnitPrice' => 3.00, 'Subtotal' => 3.00],
            ['Order_ID' => 7, 'Product_ID' => 1, 'Shop_ID' => 1, 'Offer_ID' => null, 'Quantity' => 1, 'UnitPrice' => 15.00, 'Subtotal' => 15.00],
            ['Order_ID' => 8, 'Product_ID' => 9, 'Shop_ID' => 3, 'Offer_ID' => null, 'Quantity' => 3, 'UnitPrice' => 4.00, 'Subtotal' => 12.00],
            ['Order_ID' => 8, 'Product_ID' => 18, 'Shop_ID' => 6, 'Offer_ID' => null, 'Quantity' => 2, 'UnitPrice' => 4.00, 'Subtotal' => 8.00],
            ['Order_ID' => 8, 'Product_ID' => 24, 'Shop_ID' => 8, 'Offer_ID' => null, 'Quantity' => 2, 'UnitPrice' => 2.50, 'Subtotal' => 5.00],
            ['Order_ID' => 8, 'Product_ID' => 15, 'Shop_ID' => 6, 'Offer_ID' => null, 'Quantity' => 1, 'UnitPrice' => 1.50, 'Subtotal' => 1.50],
            ['Order_ID' => 9, 'Product_ID' => 11, 'Shop_ID' => 4, 'Offer_ID' => null, 'Quantity' => 1, 'UnitPrice' => 8.00, 'Subtotal' => 8.00],
            ['Order_ID' => 9, 'Product_ID' => 13, 'Shop_ID' => 5, 'Offer_ID' => null, 'Quantity' => 1, 'UnitPrice' => 7.50, 'Subtotal' => 7.50],
            ['Order_ID' => 10, 'Product_ID' => 8, 'Shop_ID' => 3, 'Offer_ID' => null, 'Quantity' => 1, 'UnitPrice' => 3.50, 'Subtotal' => 3.50],
            ['Order_ID' => 10, 'Product_ID' => 7, 'Shop_ID' => 3, 'Offer_ID' => null, 'Quantity' => 2, 'UnitPrice' => 2.00, 'Subtotal' => 4.00],
            ['Order_ID' => 10, 'Product_ID' => 18, 'Shop_ID' => 6, 'Offer_ID' => null, 'Quantity' => 1, 'UnitPrice' => 4.00, 'Subtotal' => 4.00],
            ['Order_ID' => 11, 'Product_ID' => 10, 'Shop_ID' => 4, 'Offer_ID' => null, 'Quantity' => 3, 'UnitPrice' => 10.00, 'Subtotal' => 30.00],
            ['Order_ID' => 12, 'Product_ID' => 4, 'Shop_ID' => 2, 'Offer_ID' => null, 'Quantity' => 1, 'UnitPrice' => 9.00, 'Subtotal' => 9.00],
            ['Order_ID' => 12, 'Product_ID' => 6, 'Shop_ID' => 3, 'Offer_ID' => null, 'Quantity' => 1, 'UnitPrice' => 3.00, 'Subtotal' => 3.00],
            ['Order_ID' => 13, 'Product_ID' => 2, 'Shop_ID' => 1, 'Offer_ID' => null, 'Quantity' => 2, 'UnitPrice' => 5.00, 'Subtotal' => 10.00],
            ['Order_ID' => 13, 'Product_ID' => 5, 'Shop_ID' => 2, 'Offer_ID' => null, 'Quantity' => 1, 'UnitPrice' => 4.50, 'Subtotal' => 4.50],
            ['Order_ID' => 13, 'Product_ID' => 16, 'Shop_ID' => 6, 'Offer_ID' => null, 'Quantity' => 1, 'UnitPrice' => 2.00, 'Subtotal' => 2.00],
            ['Order_ID' => 13, 'Product_ID' => 15, 'Shop_ID' => 6, 'Offer_ID' => null, 'Quantity' => 1, 'UnitPrice' => 3.00, 'Subtotal' => 3.00],
            ['Order_ID' => 14, 'Product_ID' => 12, 'Shop_ID' => 4, 'Offer_ID' => null, 'Quantity' => 2, 'UnitPrice' => 6.50, 'Subtotal' => 13.00],
            ['Order_ID' => 14, 'Product_ID' => 14, 'Shop_ID' => 5, 'Offer_ID' => null, 'Quantity' => 1, 'UnitPrice' => 6.00, 'Subtotal' => 6.00],
            ['Order_ID' => 14, 'Product_ID' => 7, 'Shop_ID' => 3, 'Offer_ID' => null, 'Quantity' => 1, 'UnitPrice' => 2.00, 'Subtotal' => 2.00],
            ['Order_ID' => 14, 'Product_ID' => 9, 'Shop_ID' => 3, 'Offer_ID' => null, 'Quantity' => 1, 'UnitPrice' => 1.00, 'Subtotal' => 1.00],
            ['Order_ID' => 15, 'Product_ID' => 3, 'Shop_ID' => 1, 'Offer_ID' => null, 'Quantity' => 1, 'UnitPrice' => 8.00, 'Subtotal' => 8.00],
            ['Order_ID' => 16, 'Product_ID' => 1, 'Shop_ID' => 1, 'Offer_ID' => null, 'Quantity' => 1, 'UnitPrice' => 15.00, 'Subtotal' => 15.00],
            ['Order_ID' => 16, 'Product_ID' => 22, 'Shop_ID' => 8, 'Offer_ID' => null, 'Quantity' => 1, 'UnitPrice' => 6.50, 'Subtotal' => 6.50],
            ['Order_ID' => 17, 'Product_ID' => 13, 'Shop_ID' => 5, 'Offer_ID' => null, 'Quantity' => 1, 'UnitPrice' => 7.50, 'Subtotal' => 7.50],
            ['Order_ID' => 17, 'Product_ID' => 19, 'Shop_ID' => 7, 'Offer_ID' => null, 'Quantity' => 1, 'UnitPrice' => 5.50, 'Subtotal' => 5.50],
            ['Order_ID' => 18, 'Product_ID' => 21, 'Shop_ID' => 7, 'Offer_ID' => null, 'Quantity' => 1, 'UnitPrice' => 6.00, 'Subtotal' => 6.00],
            ['Order_ID' => 18, 'Product_ID' => 17, 'Shop_ID' => 6, 'Offer_ID' => null, 'Quantity' => 1, 'UnitPrice' => 4.50, 'Subtotal' => 4.50],
            ['Order_ID' => 19, 'Product_ID' => 4, 'Shop_ID' => 2, 'Offer_ID' => null, 'Quantity' => 1, 'UnitPrice' => 9.00, 'Subtotal' => 9.00],
            ['Order_ID' => 19, 'Product_ID' => 23, 'Shop_ID' => 8, 'Offer_ID' => null, 'Quantity' => 1, 'UnitPrice' => 3.50, 'Subtotal' => 3.50],
            ['Order_ID' => 19, 'Product_ID' => 16, 'Shop_ID' => 6, 'Offer_ID' => null, 'Quantity' => 1, 'UnitPrice' => 2.00, 'Subtotal' => 2.00],
            ['Order_ID' => 20, 'Product_ID' => 10, 'Shop_ID' => 4, 'Offer_ID' => null, 'Quantity' => 1, 'UnitPrice' => 10.00, 'Subtotal' => 10.00],
            ['Order_ID' => 20, 'Product_ID' => 11, 'Shop_ID' => 4, 'Offer_ID' => null, 'Quantity' => 1, 'UnitPrice' => 7.00, 'Subtotal' => 7.00],
            ['Order_ID' => 21, 'Product_ID' => 1, 'Shop_ID' => 1, 'Offer_ID' => null, 'Quantity' => 1, 'UnitPrice' => 15.00, 'Subtotal' => 15.00],
            ['Order_ID' => 21, 'Product_ID' => 12, 'Shop_ID' => 4, 'Offer_ID' => null, 'Quantity' => 2, 'UnitPrice' => 6.50, 'Subtotal' => 13.00],
            ['Order_ID' => 21, 'Product_ID' => 8, 'Shop_ID' => 3, 'Offer_ID' => null, 'Quantity' => 1, 'UnitPrice' => 1.00, 'Subtotal' => 1.00],
            ['Order_ID' => 22, 'Product_ID' => 9, 'Shop_ID' => 3, 'Offer_ID' => null, 'Quantity' => 1, 'UnitPrice' => 4.00, 'Subtotal' => 4.00],
            ['Order_ID' => 22, 'Product_ID' => 25, 'Shop_ID' => 8, 'Offer_ID' => null, 'Quantity' => 1, 'UnitPrice' => 3.50, 'Subtotal' => 3.50],
            ['Order_ID' => 23, 'Product_ID' => 3, 'Shop_ID' => 1, 'Offer_ID' => null, 'Quantity' => 1, 'UnitPrice' => 8.50, 'Subtotal' => 8.50],
            ['Order_ID' => 23, 'Product_ID' => 2, 'Shop_ID' => 1, 'Offer_ID' => null, 'Quantity' => 2, 'UnitPrice' => 5.00, 'Subtotal' => 10.00],
            ['Order_ID' => 24, 'Product_ID' => 14, 'Shop_ID' => 5, 'Offer_ID' => null, 'Quantity' => 2, 'UnitPrice' => 6.00, 'Subtotal' => 12.00],
            ['Order_ID' => 25, 'Product_ID' => 1, 'Shop_ID' => 1, 'Offer_ID' => null, 'Quantity' => 1, 'UnitPrice' => 15.00, 'Subtotal' => 15.00],
            ['Order_ID' => 25, 'Product_ID' => 20, 'Shop_ID' => 7, 'Offer_ID' => null, 'Quantity' => 1, 'UnitPrice' => 4.00, 'Subtotal' => 4.00],
            ['Order_ID' => 25, 'Product_ID' => 17, 'Shop_ID' => 6, 'Offer_ID' => null, 'Quantity' => 1, 'UnitPrice' => 4.50, 'Subtotal' => 4.50],
        ]);
    }
}
