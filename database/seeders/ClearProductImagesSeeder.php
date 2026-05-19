<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ClearProductImagesSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('PRODUCT')->update(['Image_URL' => null]);
    }
}
