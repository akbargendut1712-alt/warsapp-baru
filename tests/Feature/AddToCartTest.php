<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use App\Models\Customer;
use App\Models\Produk;
use App\Models\Kategori;
use App\Models\Order;

class AddToCartTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_customer_can_add_product_to_cart_via_get()
    {
        // create kategori
        $kategori = Kategori::create(['nama_kategori' => 'Test Kategori']);

        // create user and customer (project uses 'nama' column)
        $user = User::create([
            'nama' => 'Tester',
            'email' => 'tester@example.com',
            'role' => 2,
            'status' => 1,
            'password' => bcrypt('password'),
            'hp' => '08123456789'
        ]);

        // customer table in this project only contains a reference to user
        $customer = Customer::create([
            'user_id' => $user->id,
        ]);

        // create product
        $produk = Produk::create([
            'nama_produk' => 'Produk Test',
            'harga' => 15000,
            'kategori_id' => $kategori->id,
            'user_id' => $user->id,
            'foto' => '',
            'status' => 1,
            'stok' => 10,
            'berat' => 100,
            'detail' => 'Deskripsi'
        ]);

        $this->actingAs($user);

        // call GET add-to-cart (quantity=2)
        $response = $this->get('/add-to-cart/' . $produk->id . '?quantity=2');
        $response->assertRedirect(route('order.cart'));

        // assert order exists and order_item created
        $this->assertDatabaseHas('order', [
            'customer_id' => $customer->id,
            'status' => 'pending'
        ]);

        $order = Order::where('customer_id', $customer->id)->where('status', 'pending')->first();
        $this->assertNotNull($order);

        $this->assertDatabaseHas('order_item', [
            'order_id' => $order->id,
            'produk_id' => $produk->id,
            'quantity' => 2
        ]);
    }

    public function test_authenticated_customer_can_add_product_to_cart_via_post_and_total_price()
    {
        // create kategori
        $kategori = Kategori::create(['nama_kategori' => 'Test Kategori']);

        // create user and customer
        $user = User::create([
            'nama' => 'Tester',
            'email' => 'tester2@example.com',
            'role' => 2,
            'status' => 1,
            'password' => bcrypt('password'),
            'hp' => '08123456789'
        ]);

        $customer = Customer::create([
            'user_id' => $user->id,
        ]);

        // create product
        $produk = Produk::create([
            'nama_produk' => 'Produk Test 2',
            'harga' => 20000,
            'kategori_id' => $kategori->id,
            'user_id' => $user->id,
            'foto' => '',
            'status' => 1,
            'stok' => 10,
            'berat' => 100,
            'detail' => 'Deskripsi'
        ]);

        $this->actingAs($user);

        // disable CSRF middleware for this test
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class);

        // call POST add-to-cart (quantity=3)
        $response = $this->post('/add-to-cart/' . $produk->id, ['quantity' => 3]);
        $response->assertRedirect(route('order.cart'));

        $order = Order::where('customer_id', $customer->id)->where('status', 'pending')->first();
        $this->assertNotNull($order);

        $this->assertDatabaseHas('order_item', [
            'order_id' => $order->id,
            'produk_id' => $produk->id,
            'quantity' => 3
        ]);

        // check total_harga = harga * quantity
        $this->assertDatabaseHas('order', [
            'id' => $order->id,
            'total_harga' => $produk->harga * 3
        ]);
    }
}
