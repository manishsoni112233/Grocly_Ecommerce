<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

// Seeder to insert product records across various shops and categories
class ProductsSeeder extends Seeder
{
    public function run(): void
    {
        $driver = DB::connection()->getDriverName();

        if ($driver === 'oracle') {
            DB::statement('ALTER TRIGGER TRG_PRODUCT_NAME_OVERLAP DISABLE');
        }

        try {
            $products = [
            ['Product_ID' => 1, 'Shop_ID' => 1, 'Category_ID' => 1, 'Product_Name' => 'Yorkshire Ribeye Steak', 'Price' => 15.00, 'Product_Description' => 'Dry-aged ribeye', 'Allergens' => 'None', 'Quantity_Per_Item' => 1, 'Stock_Available' => 50, 'Minimum_Order' => 1, 'Maximum_Order' => 10, 'Is_Available' => 1, 'Image_URL' => null],
            ['Product_ID' => 2, 'Shop_ID' => 1, 'Category_ID' => 2, 'Product_Name' => 'Premium Pork Sausages', 'Price' => 5.00, 'Product_Description' => 'Pack of 6', 'Allergens' => 'Gluten', 'Quantity_Per_Item' => 6, 'Stock_Available' => 100, 'Minimum_Order' => 1, 'Maximum_Order' => 10, 'Is_Available' => 1, 'Image_URL' => null],
            ['Product_ID' => 3, 'Shop_ID' => 1, 'Category_ID' => 1, 'Product_Name' => 'Diced Lamb', 'Price' => 8.50, 'Product_Description' => 'Perfect for stew', 'Allergens' => 'None', 'Quantity_Per_Item' => 1, 'Stock_Available' => 40, 'Minimum_Order' => 1, 'Maximum_Order' => 5, 'Is_Available' => 1, 'Image_URL' => null],
            ['Product_ID' => 4, 'Shop_ID' => 2, 'Category_ID' => 1, 'Product_Name' => 'Whole Free Range Chicken', 'Price' => 9.00, 'Product_Description' => 'Locally reared', 'Allergens' => 'None', 'Quantity_Per_Item' => 1, 'Stock_Available' => 30, 'Minimum_Order' => 1, 'Maximum_Order' => 5, 'Is_Available' => 1, 'Image_URL' => null],
            ['Product_ID' => 5, 'Shop_ID' => 2, 'Category_ID' => 1, 'Product_Name' => 'Smoked Back Bacon', 'Price' => 4.50, 'Product_Description' => 'Dry cured thick cut', 'Allergens' => 'None', 'Quantity_Per_Item' => 1, 'Stock_Available' => 60, 'Minimum_Order' => 1, 'Maximum_Order' => 10, 'Is_Available' => 1, 'Image_URL' => null],
            ['Product_ID' => 6, 'Shop_ID' => 3, 'Category_ID' => 3, 'Product_Name' => 'Forced Rhubarb', 'Price' => 3.00, 'Product_Description' => 'Sweet Yorkshire rhubarb', 'Allergens' => 'None', 'Quantity_Per_Item' => 1, 'Stock_Available' => 80, 'Minimum_Order' => 1, 'Maximum_Order' => 10, 'Is_Available' => 1, 'Image_URL' => null],
            ['Product_ID' => 7, 'Shop_ID' => 3, 'Category_ID' => 3, 'Product_Name' => 'Local Leeks', 'Price' => 2.00, 'Product_Description' => 'Pack of 3', 'Allergens' => 'None', 'Quantity_Per_Item' => 3, 'Stock_Available' => 100, 'Minimum_Order' => 1, 'Maximum_Order' => 10, 'Is_Available' => 1, 'Image_URL' => null],
            ['Product_ID' => 8, 'Shop_ID' => 3, 'Category_ID' => 3, 'Product_Name' => 'Maris Piper Potatoes 2kg', 'Price' => 3.50, 'Product_Description' => 'Great for roasting', 'Allergens' => 'None', 'Quantity_Per_Item' => 1, 'Stock_Available' => 50, 'Minimum_Order' => 1, 'Maximum_Order' => 5, 'Is_Available' => 1, 'Image_URL' => null],
            ['Product_ID' => 9, 'Shop_ID' => 3, 'Category_ID' => 4, 'Product_Name' => 'Strawberries Punnet', 'Price' => 4.00, 'Product_Description' => 'Freshly picked', 'Allergens' => 'None', 'Quantity_Per_Item' => 1, 'Stock_Available' => 40, 'Minimum_Order' => 1, 'Maximum_Order' => 5, 'Is_Available' => 1, 'Image_URL' => null],
            ['Product_ID' => 10, 'Shop_ID' => 4, 'Category_ID' => 5, 'Product_Name' => 'Whitby Cod Fillet', 'Price' => 10.00, 'Product_Description' => 'Fresh skin-on', 'Allergens' => 'Fish', 'Quantity_Per_Item' => 1, 'Stock_Available' => 40, 'Minimum_Order' => 1, 'Maximum_Order' => 5, 'Is_Available' => 1, 'Image_URL' => null],
            ['Product_ID' => 11, 'Shop_ID' => 4, 'Category_ID' => 6, 'Product_Name' => 'Dressed Crab', 'Price' => 8.00, 'Product_Description' => 'Ready to eat', 'Allergens' => 'Shellfish', 'Quantity_Per_Item' => 1, 'Stock_Available' => 20, 'Minimum_Order' => 1, 'Maximum_Order' => 4, 'Is_Available' => 1, 'Image_URL' => null],
            ['Product_ID' => 12, 'Shop_ID' => 4, 'Category_ID' => 5, 'Product_Name' => 'Scottish Salmon Portion', 'Price' => 6.50, 'Product_Description' => 'Farmed salmon', 'Allergens' => 'Fish', 'Quantity_Per_Item' => 1, 'Stock_Available' => 50, 'Minimum_Order' => 1, 'Maximum_Order' => 8, 'Is_Available' => 1, 'Image_URL' => null],
            ['Product_ID' => 13, 'Shop_ID' => 5, 'Category_ID' => 5, 'Product_Name' => 'Smoked Haddock', 'Price' => 7.50, 'Product_Description' => 'Naturally dyed', 'Allergens' => 'Fish', 'Quantity_Per_Item' => 1, 'Stock_Available' => 35, 'Minimum_Order' => 1, 'Maximum_Order' => 5, 'Is_Available' => 1, 'Image_URL' => null],
            ['Product_ID' => 14, 'Shop_ID' => 5, 'Category_ID' => 6, 'Product_Name' => 'King Prawns', 'Price' => 6.00, 'Product_Description' => 'Raw peeled', 'Allergens' => 'Shellfish', 'Quantity_Per_Item' => 1, 'Stock_Available' => 60, 'Minimum_Order' => 1, 'Maximum_Order' => 10, 'Is_Available' => 1, 'Image_URL' => null],
            ['Product_ID' => 15, 'Shop_ID' => 6, 'Category_ID' => 7, 'Product_Name' => 'Granary Bloomer', 'Price' => 3.00, 'Product_Description' => 'Handcrafted loaf', 'Allergens' => 'Gluten', 'Quantity_Per_Item' => 1, 'Stock_Available' => 30, 'Minimum_Order' => 1, 'Maximum_Order' => 5, 'Is_Available' => 1, 'Image_URL' => null],
            ['Product_ID' => 16, 'Shop_ID' => 6, 'Category_ID' => 8, 'Product_Name' => 'Yorkshire Teacakes', 'Price' => 2.00, 'Product_Description' => 'Pack of 4', 'Allergens' => 'Gluten, Dairy', 'Quantity_Per_Item' => 4, 'Stock_Available' => 50, 'Minimum_Order' => 1, 'Maximum_Order' => 5, 'Is_Available' => 1, 'Image_URL' => null],
            ['Product_ID' => 17, 'Shop_ID' => 6, 'Category_ID' => 8, 'Product_Name' => 'Ginger Parkin', 'Price' => 4.50, 'Product_Description' => 'Sticky ginger cake', 'Allergens' => 'Gluten, Eggs', 'Quantity_Per_Item' => 1, 'Stock_Available' => 20, 'Minimum_Order' => 1, 'Maximum_Order' => 3, 'Is_Available' => 1, 'Image_URL' => null],
            ['Product_ID' => 18, 'Shop_ID' => 6, 'Category_ID' => 7, 'Product_Name' => 'Sourdough Loaf', 'Price' => 4.00, 'Product_Description' => 'Overnight ferment', 'Allergens' => 'Gluten', 'Quantity_Per_Item' => 1, 'Stock_Available' => 25, 'Minimum_Order' => 1, 'Maximum_Order' => 4, 'Is_Available' => 1, 'Image_URL' => null],
            ['Product_ID' => 19, 'Shop_ID' => 7, 'Category_ID' => 9, 'Product_Name' => 'Wensleydale Cheese', 'Price' => 5.50, 'Product_Description' => 'Classic crumbly', 'Allergens' => 'Dairy', 'Quantity_Per_Item' => 1, 'Stock_Available' => 40, 'Minimum_Order' => 1, 'Maximum_Order' => 5, 'Is_Available' => 1, 'Image_URL' => null],
            ['Product_ID' => 20, 'Shop_ID' => 7, 'Category_ID' => 10, 'Product_Name' => 'Caramelised Onion Chutney', 'Price' => 4.00, 'Product_Description' => 'Perfect with cheese', 'Allergens' => 'None', 'Quantity_Per_Item' => 1, 'Stock_Available' => 60, 'Minimum_Order' => 1, 'Maximum_Order' => 10, 'Is_Available' => 1, 'Image_URL' => null],
            ['Product_ID' => 21, 'Shop_ID' => 7, 'Category_ID' => 1, 'Product_Name' => 'Honey Roast Ham', 'Price' => 6.00, 'Product_Description' => 'Sliced deli ham', 'Allergens' => 'None', 'Quantity_Per_Item' => 1, 'Stock_Available' => 30, 'Minimum_Order' => 1, 'Maximum_Order' => 5, 'Is_Available' => 1, 'Image_URL' => null],
            ['Product_ID' => 22, 'Shop_ID' => 8, 'Category_ID' => 9, 'Product_Name' => 'Yorkshire Blue Cheese', 'Price' => 6.50, 'Product_Description' => 'Soft blue', 'Allergens' => 'Dairy', 'Quantity_Per_Item' => 1, 'Stock_Available' => 25, 'Minimum_Order' => 1, 'Maximum_Order' => 4, 'Is_Available' => 1, 'Image_URL' => null],
            ['Product_ID' => 23, 'Shop_ID' => 8, 'Category_ID' => 10, 'Product_Name' => 'Mixed Olives', 'Price' => 3.50, 'Product_Description' => 'Garlic and herb marinade', 'Allergens' => 'None', 'Quantity_Per_Item' => 1, 'Stock_Available' => 45, 'Minimum_Order' => 1, 'Maximum_Order' => 5, 'Is_Available' => 1, 'Image_URL' => null],
            ['Product_ID' => 24, 'Shop_ID' => 8, 'Category_ID' => 7, 'Product_Name' => 'Artisan Crackers', 'Price' => 2.50, 'Product_Description' => 'Sea salt biscuits', 'Allergens' => 'Gluten', 'Quantity_Per_Item' => 1, 'Stock_Available' => 50, 'Minimum_Order' => 1, 'Maximum_Order' => 10, 'Is_Available' => 1, 'Image_URL' => null],
            ['Product_ID' => 25, 'Shop_ID' => 8, 'Category_ID' => 10, 'Product_Name' => 'Strawberry Jam', 'Price' => 3.50, 'Product_Description' => 'Handmade preserve', 'Allergens' => 'None', 'Quantity_Per_Item' => 1, 'Stock_Available' => 40, 'Minimum_Order' => 1, 'Maximum_Order' => 5, 'Is_Available' => 1, 'Image_URL' => null],
            ];
            DB::table('PRODUCT')->insert($products);
        } finally {
            if ($driver === 'oracle') {
                DB::statement('ALTER TRIGGER TRG_PRODUCT_NAME_OVERLAP ENABLE');
            }
        }
    }
}
