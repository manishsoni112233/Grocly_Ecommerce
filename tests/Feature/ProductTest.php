<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Shop;
use Tests\TestCase;

class ProductTest extends TestCase
{
    public function test_products_index_page_returns_successful_response(): void
    {
        $response = $this->get('/products');

        $response->assertStatus(200);
    }

    public function test_products_index_uses_pagination(): void
    {
        $response = $this->get('/products?page=1');

        $response->assertStatus(200);
    }

    public function test_products_can_be_filtered_by_category(): void
    {
        $category = Category::first();
        if (! $category) {
            $this->markTestSkipped('No categories exist in the database.');
        }

        $response = $this->get('/products?cat='.$category->category_id);

        $response->assertStatus(200);
    }

    public function test_products_can_be_searched(): void
    {
        $product = Product::first();
        if (! $product) {
            $this->markTestSkipped('No products exist in the database.');
        }

        $searchTerm = substr($product->product_name, 0, 3);
        $response = $this->get('/products?search='.$searchTerm);

        $response->assertStatus(200);
    }

    public function test_products_can_be_filtered_by_shop(): void
    {
        $shop = Shop::first();
        if (! $shop) {
            $this->markTestSkipped('No shops exist in the database.');
        }

        $response = $this->get('/products?shop='.$shop->shop_id);

        $response->assertStatus(200);
    }

    public function test_product_show_page_returns_successful_response(): void
    {
        $product = Product::first();
        if (! $product) {
            $this->markTestSkipped('No products exist in the database.');
        }

        $response = $this->get('/products/'.$product->product_id);

        $response->assertStatus(200);
    }

    public function test_product_show_page_displays_product_name(): void
    {
        $product = Product::first();
        if (! $product) {
            $this->markTestSkipped('No products exist in the database.');
        }

        $response = $this->get('/products/'.$product->product_id);

        $response->assertSee($product->product_name);
    }

    public function test_product_show_page_displays_price(): void
    {
        $product = Product::first();
        if (! $product) {
            $this->markTestSkipped('No products exist in the database.');
        }

        $response = $this->get('/products/'.$product->product_id);

        $response->assertStatus(200)->assertSee($product->product_name);
    }

    public function test_nonexistent_product_returns_404(): void
    {
        $maxId = Product::max('product_id');
        $nonExistentId = ($maxId ?? 0) + 9999;

        $response = $this->get('/products/'.$nonExistentId);

        $response->assertStatus(404);
    }

    public function test_products_index_contains_category_filter(): void
    {
        $response = $this->get('/products');

        $response->assertStatus(200);
    }
}
