<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Cart;
use App\Models\Category;
use App\Models\CollectionSlot;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderProduct;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Shop;
use App\Models\Trader;
use App\Models\User;
use App\Models\Wishlist;
use Tests\TestCase;

class SchemaTest extends TestCase
{
    // ── Guest Page Tests ──

    /** @test loads the homepage at / */
    public function test_landing_page_loads(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
    }

    /** @test products listing page at /products */
    public function test_products_index_loads(): void
    {
        $response = $this->get('/products');
        $response->assertStatus(200);
    }

    /** @test single product detail page at /products/{id} */
    public function test_product_detail_loads(): void
    {
        $response = $this->get('/products/1');
        $response->assertStatus(200);
    }

    /** @test login page at /login */
    public function test_login_page_loads(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
    }

    /** @test registration page at /register */
    public function test_register_page_loads(): void
    {
        $response = $this->get('/register');
        $response->assertStatus(200);
    }

    /** @test guest is redirected from /profile to login */
    public function test_guest_redirected_from_profile(): void
    {
        $response = $this->get('/profile');
        $response->assertStatus(302);
    }

    /** @test guest is redirected from /checkout to login */
    public function test_guest_redirected_from_checkout(): void
    {
        $response = $this->get('/checkout');
        $response->assertStatus(302);
    }

    // ── Customer Auth Tests ──

    /** @test customer can authenticate via POST /login */
    public function test_customer_can_login(): void
    {
        $customer = User::whereRaw('LOWER(urole) = ?', ['customer'])->orderBy('user_id')->first();
        $response = $this->post('/login', [
            'email' => $customer->email,
            'password' => 'password',
            'login_role' => 'customer',
        ]);
        $response->assertStatus(302);
        $this->assertAuthenticated();
    }

    /** @test authenticated customer profile page at /profile */
    public function test_customer_profile_loads(): void
    {
        $customer = User::whereRaw('LOWER(urole) = ?', ['customer'])->orderBy('user_id')->first();
        $this->actingAs($customer);

        $response = $this->get('/profile');
        $response->assertStatus(200);
    }

    /** @test authenticated customer orders page at /orders */
    public function test_customer_orders_loads(): void
    {
        $customer = User::whereRaw('LOWER(urole) = ?', ['customer'])->orderBy('user_id')->first();
        $this->actingAs($customer);

        $response = $this->get('/orders');
        $response->assertStatus(200);
    }

    /** @test authenticated customer order detail page at /orders/{id} */
    public function test_customer_order_detail_loads(): void
    {
        $customer = User::whereRaw('LOWER(urole) = ?', ['customer'])->orderBy('user_id')->first();
        $this->actingAs($customer);

        $order = $customer->customer->orders()->first();
        if (! $order) {
            $this->markTestSkipped('Customer has no orders.');
        }

        $response = $this->get('/orders/'.$order->order_id);
        $response->assertStatus(200);
    }

    /** @test authenticated customer cart page at /cart */
    public function test_customer_cart_loads(): void
    {
        $customer = User::whereRaw('LOWER(urole) = ?', ['customer'])->orderBy('user_id')->first();
        $this->actingAs($customer);

        $response = $this->get('/cart');
        $response->assertStatus(200);
    }

    /** @test authenticated customer wishlist page at /wishlist */
    public function test_customer_wishlist_loads(): void
    {
        $customer = User::whereRaw('LOWER(urole) = ?', ['customer'])->orderBy('user_id')->first();
        $this->actingAs($customer);

        $response = $this->get('/wishlist');
        $response->assertStatus(200);
    }

    /** @test authenticated customer payments page at /payments */
    public function test_customer_payments_loads(): void
    {
        $customer = User::whereRaw('LOWER(urole) = ?', ['customer'])->orderBy('user_id')->first();
        $this->actingAs($customer);

        $response = $this->get('/payments');
        $response->assertStatus(200);
    }

    // ── Admin Tests ──

    /** @test admin login page at /admin/login */
    public function test_admin_login_page_loads(): void
    {
        $response = $this->get('/admin/login');
        $response->assertStatus(200);
    }

    /** @test admin can authenticate via POST /admin/login */
    public function test_admin_can_login(): void
    {
        $admin = User::whereRaw('LOWER(urole) = ?', ['admin'])->orderBy('user_id')->first();
        $response = $this->post('/admin/login', [
            'email' => $admin->email,
            'password' => 'password',
        ]);
        $response->assertStatus(302);
    }

    /** @test admin dashboard page at /admin/dashboard */
    public function test_admin_dashboard_loads(): void
    {
        $admin = User::whereRaw('LOWER(urole) = ?', ['admin'])->orderBy('user_id')->first();
        $this->actingAs($admin);

        // Disable APEX redirect so the local dashboard renders
        $this->app->config->set('apex.url', null);

        $response = $this->get('/admin/dashboard');
        $response->assertStatus(200);
    }

    /** @test admin trader approvals page at /admin/trader-approvals */
    public function test_admin_trader_approvals_loads(): void
    {
        $admin = User::whereRaw('LOWER(urole) = ?', ['admin'])->orderBy('user_id')->first();
        $this->actingAs($admin);

        $response = $this->get('/admin/trader-approvals');
        $response->assertStatus(200);
    }

    // ── Trader Tests ──

    /** @test trader dashboard page at /trader/dashboard */
    public function test_trader_dashboard_loads(): void
    {
        $trader = User::whereRaw('LOWER(urole) = ?', ['trader'])->orderBy('user_id')->first();
        $this->actingAs($trader);

        $response = $this->get('/trader/dashboard');
        $response->assertStatus(200);
    }

    /** @test trader orders page at /trader/orders */
    public function test_trader_orders_loads(): void
    {
        $trader = User::whereRaw('LOWER(urole) = ?', ['trader'])->orderBy('user_id')->first();
        $this->actingAs($trader);

        $response = $this->get('/trader/orders');
        $response->assertStatus(200);
    }

    /** @test trader products page at /trader/products */
    public function test_trader_products_loads(): void
    {
        $trader = User::whereRaw('LOWER(urole) = ?', ['trader'])->orderBy('user_id')->first();
        $this->actingAs($trader);

        $response = $this->get('/trader/products');
        $response->assertStatus(200);
    }

    /** @test trader collection slots page at /trader/slots */
    public function test_trader_slots_loads(): void
    {
        $trader = User::whereRaw('LOWER(urole) = ?', ['trader'])->orderBy('user_id')->first();
        $this->actingAs($trader);

        $response = $this->get('/trader/slots');
        $response->assertStatus(200);
    }

    /** @test trader reviews page at /trader/reviews */
    public function test_trader_reviews_loads(): void
    {
        $trader = User::whereRaw('LOWER(urole) = ?', ['trader'])->orderBy('user_id')->first();
        $this->actingAs($trader);

        $response = $this->get('/trader/reviews');
        $response->assertStatus(200);
    }

    /** @test trader profile page at /trader/profile */
    public function test_trader_profile_loads(): void
    {
        $trader = User::whereRaw('LOWER(urole) = ?', ['trader'])->orderBy('user_id')->first();
        $this->actingAs($trader);

        $response = $this->get('/trader/profile');
        $response->assertStatus(200);
    }

    // ── Model Data Tests ──

    /** @test all core models have at least one record in the database */
    public function test_models_have_data(): void
    {
        $this->assertGreaterThan(0, User::count());
        $this->assertGreaterThan(0, Customer::count());
        $this->assertGreaterThan(0, Trader::count());
        $this->assertGreaterThan(0, Shop::count());
        $this->assertGreaterThan(0, Category::count());
        $this->assertGreaterThan(0, Product::count());
        $this->assertGreaterThan(0, CollectionSlot::count());
        $this->assertGreaterThan(0, Order::count());
        $this->assertGreaterThan(0, OrderProduct::count());
        $this->assertGreaterThan(0, Payment::count());
        $this->assertGreaterThanOrEqual(0, Cart::count());
        $this->assertGreaterThanOrEqual(0, Wishlist::count());
    }

    /** @test key columns are not null on User, Order, and Payment models */
    public function test_model_column_access(): void
    {
        $user = User::first();
        $this->assertNotNull($user->user_id);
        $this->assertNotNull($user->firstname);
        $this->assertNotNull($user->urole);
        $this->assertNotNull($user->passwrd);
        $this->assertNotNull($user->email);

        $order = Order::first();
        $this->assertNotNull($order->order_id);
        $this->assertNotNull($order->totalamount);
        $this->assertNotNull($order->status);

        $payment = Payment::first();
        $this->assertNotNull($payment->paypaltransactionid);
        $this->assertNotNull($payment->amount);
        $this->assertNotNull($payment->status);
    }

    // ── Access Control Tests ──

    /** @test customer gets 403 when accessing trader routes */
    public function test_customer_cannot_access_trader(): void
    {
        $user = User::whereRaw('LOWER(urole) = ?', ['customer'])->orderBy('user_id')->first();
        $this->actingAs($user);

        $response = $this->get('/trader/dashboard');
        $response->assertStatus(403);
    }

    /** @test customer gets 302 when accessing admin routes */
    public function test_customer_cannot_access_admin(): void
    {
        $user = User::whereRaw('LOWER(urole) = ?', ['customer'])->orderBy('user_id')->first();
        $this->actingAs($user);

        $response = $this->get('/admin/dashboard');
        $response->assertStatus(302);
    }

    /** @test trader gets 403 when accessing customer order routes */
    public function test_trader_cannot_access_customer_orders(): void
    {
        $trader = User::whereRaw('LOWER(urole) = ?', ['trader'])->orderBy('user_id')->first();
        $this->actingAs($trader);

        $response = $this->get('/orders');
        $response->assertStatus(403);
    }
}
