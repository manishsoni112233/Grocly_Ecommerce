<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

// Seeder to insert payment records linked to orders
class PaymentsSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('PAYMENT')->insert([
            ['Payment_ID' => 1, 'Order_ID' => 1, 'PayPalTransactionID' => 'PAYPAL-TXN-2026-001', 'PayPalEmail' => 'emily.beaumont@grocly.com', 'Amount' => 36.00, 'Status' => 'Completed', 'Paid_At' => now()],
            ['Payment_ID' => 2, 'Order_ID' => 2, 'PayPalTransactionID' => 'PAYPAL-TXN-2026-002', 'PayPalEmail' => 'william.sugden@grocly.com', 'Amount' => 16.00, 'Status' => 'Completed', 'Paid_At' => now()],
            ['Payment_ID' => 3, 'Order_ID' => 3, 'PayPalTransactionID' => 'PAYPAL-TXN-2026-003', 'PayPalEmail' => 'alice.bottomley@grocly.com', 'Amount' => 17.50, 'Status' => 'Completed', 'Paid_At' => now()],
            ['Payment_ID' => 4, 'Order_ID' => 4, 'PayPalTransactionID' => 'PAYPAL-TXN-2026-004', 'PayPalEmail' => 'george.ackroyd@grocly.com', 'Amount' => 15.00, 'Status' => 'Completed', 'Paid_At' => now()],
            ['Payment_ID' => 5, 'Order_ID' => 5, 'PayPalTransactionID' => 'PAYPAL-TXN-2026-005', 'PayPalEmail' => 'florence.haigh@grocly.com', 'Amount' => 25.50, 'Status' => 'Completed', 'Paid_At' => now()],
            ['Payment_ID' => 6, 'Order_ID' => 6, 'PayPalTransactionID' => 'PAYPAL-TXN-2026-006', 'PayPalEmail' => 'harry.sykes@grocly.com', 'Amount' => 9.50, 'Status' => 'Completed', 'Paid_At' => now()],
            ['Payment_ID' => 7, 'Order_ID' => 7, 'PayPalTransactionID' => 'PAYPAL-TXN-2026-007', 'PayPalEmail' => 'amelia.firth@grocly.com', 'Amount' => 18.00, 'Status' => 'Completed', 'Paid_At' => now()],
            ['Payment_ID' => 8, 'Order_ID' => 8, 'PayPalTransactionID' => 'PAYPAL-TXN-2026-008', 'PayPalEmail' => 'jack.lumb@grocly.com', 'Amount' => 26.50, 'Status' => 'Completed', 'Paid_At' => now()],
            ['Payment_ID' => 9, 'Order_ID' => 9, 'PayPalTransactionID' => 'PAYPAL-TXN-2026-009', 'PayPalEmail' => 'olivia.bates@grocly.com', 'Amount' => 15.50, 'Status' => 'Completed', 'Paid_At' => now()],
            ['Payment_ID' => 10, 'Order_ID' => 10, 'PayPalTransactionID' => 'PAYPAL-TXN-2026-010', 'PayPalEmail' => 'charlie.dyson@grocly.com', 'Amount' => 11.50, 'Status' => 'Completed', 'Paid_At' => now()],
            ['Payment_ID' => 11, 'Order_ID' => 11, 'PayPalTransactionID' => 'PAYPAL-TXN-2026-011', 'PayPalEmail' => 'isla.brook@grocly.com', 'Amount' => 30.00, 'Status' => 'Completed', 'Paid_At' => now()],
            ['Payment_ID' => 12, 'Order_ID' => 12, 'PayPalTransactionID' => 'PAYPAL-TXN-2026-012', 'PayPalEmail' => 'jacob.holden@grocly.com', 'Amount' => 12.00, 'Status' => 'Completed', 'Paid_At' => now()],
            ['Payment_ID' => 13, 'Order_ID' => 13, 'PayPalTransactionID' => 'PAYPAL-TXN-2026-013', 'PayPalEmail' => 'mia.shaw@grocly.com', 'Amount' => 19.50, 'Status' => 'Completed', 'Paid_At' => now()],
            ['Payment_ID' => 14, 'Order_ID' => 14, 'PayPalTransactionID' => 'None', 'PayPalEmail' => 'None', 'Amount' => 22.00, 'Status' => 'Pending', 'Paid_At' => null],
            ['Payment_ID' => 15, 'Order_ID' => 15, 'PayPalTransactionID' => 'None', 'PayPalEmail' => 'None', 'Amount' => 8.00, 'Status' => 'Pending', 'Paid_At' => null],
            ['Payment_ID' => 16, 'Order_ID' => 16, 'PayPalTransactionID' => 'None', 'PayPalEmail' => 'None', 'Amount' => 21.50, 'Status' => 'Pending', 'Paid_At' => null],
            ['Payment_ID' => 17, 'Order_ID' => 17, 'PayPalTransactionID' => 'None', 'PayPalEmail' => 'None', 'Amount' => 13.00, 'Status' => 'Pending', 'Paid_At' => null],
            ['Payment_ID' => 18, 'Order_ID' => 18, 'PayPalTransactionID' => 'None', 'PayPalEmail' => 'None', 'Amount' => 10.50, 'Status' => 'Pending', 'Paid_At' => null],
            ['Payment_ID' => 19, 'Order_ID' => 19, 'PayPalTransactionID' => 'None', 'PayPalEmail' => 'None', 'Amount' => 14.50, 'Status' => 'Pending', 'Paid_At' => null],
            ['Payment_ID' => 20, 'Order_ID' => 20, 'PayPalTransactionID' => 'None', 'PayPalEmail' => 'None', 'Amount' => 17.00, 'Status' => 'Pending', 'Paid_At' => null],
            ['Payment_ID' => 21, 'Order_ID' => 21, 'PayPalTransactionID' => 'None', 'PayPalEmail' => 'None', 'Amount' => 29.00, 'Status' => 'Pending', 'Paid_At' => null],
            ['Payment_ID' => 22, 'Order_ID' => 22, 'PayPalTransactionID' => 'None', 'PayPalEmail' => 'None', 'Amount' => 7.50, 'Status' => 'Pending', 'Paid_At' => null],
            ['Payment_ID' => 23, 'Order_ID' => 23, 'PayPalTransactionID' => 'None', 'PayPalEmail' => 'None', 'Amount' => 18.50, 'Status' => 'Pending', 'Paid_At' => null],
            ['Payment_ID' => 24, 'Order_ID' => 24, 'PayPalTransactionID' => 'None', 'PayPalEmail' => 'None', 'Amount' => 12.00, 'Status' => 'Pending', 'Paid_At' => null],
            ['Payment_ID' => 25, 'Order_ID' => 25, 'PayPalTransactionID' => 'None', 'PayPalEmail' => 'None', 'Amount' => 23.50, 'Status' => 'Refunded', 'Paid_At' => null],
        ]);
    }
}
