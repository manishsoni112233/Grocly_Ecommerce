<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

// Seeder to insert collection slot records
class CollectionSlotsSeeder extends Seeder
{
    public function run(): void
    {
        $baseDate = Carbon::now()->addDays(2)->startOfDay();
        $slots = [
            ['offset' => 0, 'time' => '10:00-13:00', 'count' => 4],
            ['offset' => 0, 'time' => '13:00-16:00', 'count' => 3],
            ['offset' => 0, 'time' => '16:00-19:00', 'count' => 3],
            ['offset' => 1, 'time' => '10:00-13:00', 'count' => 4],
            ['offset' => 1, 'time' => '13:00-16:00', 'count' => 3],
            ['offset' => 1, 'time' => '16:00-19:00', 'count' => 2],
            ['offset' => 2, 'time' => '10:00-13:00', 'count' => 4],
            ['offset' => 2, 'time' => '13:00-16:00', 'count' => 2],
            ['offset' => 2, 'time' => '16:00-19:00', 'count' => 0],
            ['offset' => 7, 'time' => '10:00-13:00', 'count' => 0],
        ];

        foreach ($slots as $index => $slot) {
            $date = $baseDate->copy()->addDays($slot['offset']);

            DB::table('COLLECTION_SLOT')->updateOrInsert(
                ['Collection_Slot_ID' => $index + 1],
                [
                    'Slot_Date' => $date->toDateString(),
                    'Time_Range' => $slot['time'],
                    'Day_Of_Week' => $date->format('l'),
                    'Max_Orders' => 20,
                    'Current_Order_Count' => $slot['count'],
                    'Is_Available' => 1,
                ]
            );
        }
    }
}
