<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

// Seeder to insert shop records linked to traders
class ShopsSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('SHOP')->insert([
            ['Shop_ID' => 1, 'Trader_ID' => 2, 'Shop_Name' => 'Hartley Butchers Cleckheaton', 'Shop_Type' => 'Butcher', 'Shop_Description' => 'Award-winning meats.', 'Shop_Address' => '12 Market St, Cleckheaton', 'Shop_Phone_Number' => '01274 862001', 'Shop_Email' => 'cleck@hartleybutchers.co.uk', 'IsActive' => true],
            ['Shop_ID' => 2, 'Trader_ID' => 2, 'Shop_Name' => 'Hartley Butchers Halifax', 'Shop_Type' => 'Butcher', 'Shop_Description' => 'Premium cuts and pies.', 'Shop_Address' => '45 Crown St, Halifax', 'Shop_Phone_Number' => '01422 862002', 'Shop_Email' => 'halifax@hartleybutchers.co.uk', 'IsActive' => true],
            ['Shop_ID' => 3, 'Trader_ID' => 3, 'Shop_Name' => 'Greenwood Produce', 'Shop_Type' => 'Greengrocer', 'Shop_Description' => 'Fresh fruit and veg.', 'Shop_Address' => '9 Northgate, Halifax', 'Shop_Phone_Number' => '01422 344002', 'Shop_Email' => 'margaret@greenwoodproduce.co.uk', 'IsActive' => true],
            ['Shop_ID' => 4, 'Trader_ID' => 4, 'Shop_Name' => 'Fishwick Seafood Huddersfield', 'Shop_Type' => 'Fishmonger', 'Shop_Description' => 'Fresh coastal fish.', 'Shop_Address' => '47 New St, Huddersfield', 'Shop_Phone_Number' => '01484 511003', 'Shop_Email' => 'hudd@fishwickseafood.co.uk', 'IsActive' => true],
            ['Shop_ID' => 5, 'Trader_ID' => 4, 'Shop_Name' => 'Fishwick Seafood Leeds', 'Shop_Type' => 'Fishmonger', 'Shop_Description' => 'Fresh shellfish and cod.', 'Shop_Address' => '10 Kirkgate, Leeds', 'Shop_Phone_Number' => '0113 511004', 'Shop_Email' => 'leeds@fishwickseafood.co.uk', 'IsActive' => true],
            ['Shop_ID' => 6, 'Trader_ID' => 5, 'Shop_Name' => 'Broadbent Artisan Bakery', 'Shop_Type' => 'Bakery', 'Shop_Description' => 'Traditional Yorkshire bakes.', 'Shop_Address' => '3 Westgate, Cleckheaton', 'Shop_Phone_Number' => '01274 863004', 'Shop_Email' => 'dorothy@broadbentbakery.co.uk', 'IsActive' => true],
            ['Shop_ID' => 7, 'Trader_ID' => 6, 'Shop_Name' => 'Thornton Deli Halifax', 'Shop_Type' => 'Delicatessen', 'Shop_Description' => 'Cheeses and chutneys.', 'Shop_Address' => '19 Crown St, Halifax', 'Shop_Phone_Number' => '01422 345005', 'Shop_Email' => 'halifax@thorntondeli.co.uk', 'IsActive' => true],
            ['Shop_ID' => 8, 'Trader_ID' => 6, 'Shop_Name' => 'Thornton Deli York', 'Shop_Type' => 'Delicatessen', 'Shop_Description' => 'Continental meats and jams.', 'Shop_Address' => '12 Shambles, York', 'Shop_Phone_Number' => '01904 345006', 'Shop_Email' => 'york@thorntondeli.co.uk', 'IsActive' => true],
        ]);
    }
}
