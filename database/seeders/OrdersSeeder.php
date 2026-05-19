<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

// Seeder to insert order records with various statuses
class OrdersSeeder extends Seeder
{
    public function run(): void
    {
        $baseDate = Carbon::now()->addDays(2)->startOfDay();
        $slotOffsets = [
            1 => 0,
            2 => 0,
            3 => 0,
            4 => 1,
            5 => 1,
            6 => 1,
            7 => 2,
            8 => 2,
        ];

        $rows = [
            ['order_id' => 1, 'customer_id' => 7, 'slot_id' => 1, 'time' => '10:00:00', 'total' => 36.00, 'status' => 'Collected', 'verif' => 'Verified'],
            ['order_id' => 2, 'customer_id' => 8, 'slot_id' => 1, 'time' => '10:30:00', 'total' => 16.00, 'status' => 'Collected', 'verif' => 'Verified'],
            ['order_id' => 3, 'customer_id' => 9, 'slot_id' => 1, 'time' => '11:00:00', 'total' => 17.50, 'status' => 'Collected', 'verif' => 'Verified'],
            ['order_id' => 4, 'customer_id' => 10, 'slot_id' => 1, 'time' => '12:00:00', 'total' => 15.00, 'status' => 'Collected', 'verif' => 'Verified'],
            ['order_id' => 5, 'customer_id' => 11, 'slot_id' => 2, 'time' => '09:00:00', 'total' => 25.50, 'status' => 'Collected', 'verif' => 'Verified'],
            ['order_id' => 6, 'customer_id' => 12, 'slot_id' => 2, 'time' => '09:30:00', 'total' => 9.50, 'status' => 'Ready', 'verif' => 'Verified'],
            ['order_id' => 7, 'customer_id' => 13, 'slot_id' => 2, 'time' => '10:00:00', 'total' => 18.00, 'status' => 'Ready', 'verif' => 'Verified'],
            ['order_id' => 8, 'customer_id' => 14, 'slot_id' => 3, 'time' => '14:00:00', 'total' => 26.50, 'status' => 'Ready', 'verif' => 'Verified'],
            ['order_id' => 9, 'customer_id' => 15, 'slot_id' => 3, 'time' => '15:00:00', 'total' => 15.50, 'status' => 'Processing', 'verif' => 'Verified'],
            ['order_id' => 10, 'customer_id' => 16, 'slot_id' => 3, 'time' => '16:00:00', 'total' => 11.50, 'status' => 'Processing', 'verif' => 'Verified'],
            ['order_id' => 11, 'customer_id' => 17, 'slot_id' => 4, 'time' => '08:00:00', 'total' => 30.00, 'status' => 'Processing', 'verif' => 'Verified'],
            ['order_id' => 12, 'customer_id' => 18, 'slot_id' => 4, 'time' => '08:15:00', 'total' => 12.00, 'status' => 'Processing', 'verif' => 'Verified'],
            ['order_id' => 13, 'customer_id' => 19, 'slot_id' => 4, 'time' => '08:30:00', 'total' => 19.50, 'status' => 'Processing', 'verif' => 'Verified'],
            ['order_id' => 14, 'customer_id' => 20, 'slot_id' => 4, 'time' => '09:00:00', 'total' => 22.00, 'status' => 'Processing', 'verif' => 'Pending'],
            ['order_id' => 15, 'customer_id' => 21, 'slot_id' => 5, 'time' => '10:00:00', 'total' => 8.00, 'status' => 'Pending', 'verif' => 'Pending'],
            ['order_id' => 16, 'customer_id' => 22, 'slot_id' => 5, 'time' => '10:15:00', 'total' => 21.50, 'status' => 'Pending', 'verif' => 'Pending'],
            ['order_id' => 17, 'customer_id' => 23, 'slot_id' => 5, 'time' => '10:30:00', 'total' => 13.00, 'status' => 'Pending', 'verif' => 'Pending'],
            ['order_id' => 18, 'customer_id' => 24, 'slot_id' => 6, 'time' => '11:00:00', 'total' => 10.50, 'status' => 'Pending', 'verif' => 'Pending'],
            ['order_id' => 19, 'customer_id' => 25, 'slot_id' => 6, 'time' => '11:30:00', 'total' => 14.50, 'status' => 'Pending', 'verif' => 'Pending'],
            ['order_id' => 20, 'customer_id' => 26, 'slot_id' => 7, 'time' => '12:00:00', 'total' => 17.00, 'status' => 'Pending', 'verif' => 'Pending'],
            ['order_id' => 21, 'customer_id' => 27, 'slot_id' => 7, 'time' => '13:00:00', 'total' => 29.00, 'status' => 'Pending', 'verif' => 'Pending'],
            ['order_id' => 22, 'customer_id' => 28, 'slot_id' => 7, 'time' => '14:00:00', 'total' => 7.50, 'status' => 'Pending', 'verif' => 'Pending'],
            ['order_id' => 23, 'customer_id' => 29, 'slot_id' => 7, 'time' => '15:00:00', 'total' => 18.50, 'status' => 'Pending', 'verif' => 'Pending'],
            ['order_id' => 24, 'customer_id' => 30, 'slot_id' => 8, 'time' => '16:00:00', 'total' => 12.00, 'status' => 'Pending', 'verif' => 'Pending'],
            ['order_id' => 25, 'customer_id' => 31, 'slot_id' => 8, 'time' => '17:00:00', 'total' => 23.50, 'status' => 'Cancelled', 'verif' => 'Pending'],
        ];

        $payload = [];

        foreach ($rows as $row) {
            $slotDate = $baseDate->copy()
                ->addDays($slotOffsets[$row['slot_id']] ?? 0)
                ->setTimeFromTimeString($row['time']);
            $orderDate = $slotDate->copy()->subHours(30);

            $payload[] = [
                'Order_ID' => $row['order_id'],
                'Customer_ID' => $row['customer_id'],
                'Collection_Slot_ID' => $row['slot_id'],
                'Order_Date' => $orderDate->toDateTimeString(),
                'TotalAmount' => $row['total'],
                'Status' => $row['status'],
                'VerifStatus' => $row['verif'],
                'CreatedAt' => $orderDate->toDateTimeString(),
            ];
        }

        DB::table('ORDERS')->insert($payload);
    }
}
