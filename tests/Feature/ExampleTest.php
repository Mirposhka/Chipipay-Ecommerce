<?php

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\Product;
use App\Models\Shipping;
use App\Models\Wishlist;
use App\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function testStorefrontAndAdminDashboardRenderOnSqlite()
    {
        $this->get('/')->assertStatus(200)->assertSee('New Arrivals');
        $this->get('/product-grids')->assertStatus(200);
        $this->get('/product-lists')->assertStatus(200);
        $this->get('/blog')->assertStatus(200);
        $this->get('/contact')->assertStatus(200);
        $this->get('/cart')->assertStatus(200);
        $this->get('/wishlist')->assertStatus(200);
        $this->get('/product/track')->assertStatus(200);
        $this->get('/user/login')->assertStatus(200)->assertSee('Welcome back');
        $this->get('/user/register')->assertStatus(200)->assertSee('Create your account');
        $this->get('/login')->assertStatus(200)->assertSee('Admin Sign In');
        $this->get('/password/reset')->assertStatus(200)->assertSee('Forgot your password?');

        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('secret123'),
            'role' => 'admin',
            'status' => 'active',
        ]);

        $this->actingAs($admin)->get('/admin')->assertStatus(200);
    }

    public function testRegistrationLogsUserInAndBlocksPrivilegeEscalation()
    {
        $victim = User::create([
            'name' => 'Victim Admin',
            'email' => 'victim@example.com',
            'password' => Hash::make('secret123'),
            'role' => 'admin',
            'status' => 'active',
        ]);

        $this->post('/user/register', [
            'name' => 'Alice',
            'email' => 'alice@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ])->assertRedirect(route('home'));

        $this->assertAuthenticated();
        $alice = User::where('email', 'alice@example.com')->firstOrFail();

        // Attempt IDOR + privilege escalation against victim & self
        $this->post('/user/profile/' . $victim->id, [
            'name' => 'Hacked',
            'role' => 'admin',
        ])->assertRedirect();

        $victim->refresh();
        $alice->refresh();
        $this->assertEquals('Victim Admin', $victim->name);
        $this->assertEquals('user', $alice->role);
        $this->assertEquals('Hacked', $alice->name);

        // Admin-only routes must reject regular users
        $this->get('/admin/income')->assertRedirect(route('user'));
        $this->get('/admin/review')->assertRedirect(route('user'));
    }

    public function testCartMathWishlistPreservationCouponAndAtomicOrderLifecycle()
    {
        $alice = User::create([
            'name' => 'Alice',
            'email' => 'alice2@example.com',
            'password' => Hash::make('secret123'),
            'role' => 'user',
            'status' => 'active',
        ]);
        $bob = User::create([
            'name' => 'Bob',
            'email' => 'bob@example.com',
            'password' => Hash::make('secret123'),
            'role' => 'user',
            'status' => 'active',
        ]);
        $admin = User::create([
            'name' => 'Boss',
            'email' => 'boss@example.com',
            'password' => Hash::make('secret123'),
            'role' => 'admin',
            'status' => 'active',
        ]);

        $cat = Category::create([
            'title' => 'Gadgets',
            'slug' => 'gadgets',
            'status' => 'active',
            'is_parent' => 1,
        ]);

        $prodA = Product::create([
            'title' => 'Item A',
            'slug' => 'item-a',
            'summary' => 'Summary A',
            'photo' => '/img/a.jpg',
            'stock' => 10,
            'price' => 100,
            'discount' => 20, // unit price = 80
            'status' => 'active',
            'condition' => 'new',
            'cat_id' => $cat->id,
            'is_featured' => 0,
        ]);

        $prodB = Product::create([
            'title' => 'Item B',
            'slug' => 'item-b',
            'summary' => 'Summary B',
            'photo' => '/img/b.jpg',
            'stock' => 5,
            'price' => 50,
            'discount' => 0,
            'status' => 'active',
            'condition' => 'default',
            'cat_id' => $cat->id,
            'is_featured' => 0,
        ]);

        $shipping = Shipping::create([
            'type' => 'Standard',
            'price' => 10,
            'status' => 'active',
        ]);

        Coupon::create(['code' => 'DEAD', 'type' => 'fixed', 'value' => 50, 'status' => 'inactive']);
        Coupon::create(['code' => 'SAVE20', 'type' => 'fixed', 'value' => 20, 'status' => 'active']);

        // Wishlist both A and B, then add A to cart -> B must remain in wishlist
        $this->actingAs($alice);
        $this->get('/wishlist/item-a')->assertRedirect();
        $this->get('/wishlist/item-b')->assertRedirect();
        $this->post('/add-to-cart', ['slug' => 'item-a', 'quant' => [1 => 3]])->assertRedirect();

        $cart = Cart::where('user_id', $alice->id)->whereNull('order_id')->firstOrFail();
        $this->assertEquals(80.0, (float) $cart->price);
        $this->assertEquals(240.0, (float) $cart->amount);
        $this->assertEquals(240.0, \Helper::totalCartPrice($alice->id));
        $this->assertEquals(1, Wishlist::where('user_id', $alice->id)->whereNull('cart_id')->count());

        // Bob cannot delete Alice's cart item
        $this->actingAs($bob)->get('/cart-delete/' . $cart->id)->assertRedirect();
        $this->assertDatabaseHas('carts', ['id' => $cart->id]);

        // Inactive coupon rejected; active coupon accepted
        $this->actingAs($alice)->post('/coupon-store', ['code' => 'DEAD'])->assertSessionHas('error');
        $this->actingAs($alice)->post('/coupon-store', ['code' => 'SAVE20'])->assertSessionHas('success');

        // Place COD order: sub_total=240, shipping=10, coupon=20 => total=230, stock 10 -> 7
        $this->actingAs($alice)->post('/cart/order', [
            'first_name' => 'Alice',
            'last_name' => 'Smith',
            'email' => 'alice2@example.com',
            'phone' => '+15551234567',
            'country' => 'US',
            'address1' => '123 Main St',
            'shipping' => $shipping->id,
            'payment_method' => 'cod',
            'status' => 'delivered', // mass-assignment attempt must be ignored
        ])->assertRedirect();

        $order = Order::firstOrFail();
        $this->assertEquals('new', $order->status);
        $this->assertEquals(240.0, (float) $order->sub_total);
        $this->assertEquals(230.0, (float) $order->total_amount);
        $this->assertEquals(7, $prodA->fresh()->stock);

        // Bob cannot view or delete Alice's order
        $this->actingAs($bob)->get('/user/order/show/' . $order->id)->assertStatus(404);
        $this->actingAs($bob)->delete('/user/order/delete/' . $order->id)->assertRedirect();
        $this->assertDatabaseHas('orders', ['id' => $order->id]);

        // Saving delivered twice must NOT double-deduct stock; cancel restores once
        $this->actingAs($admin)->patch('/admin/order/' . $order->id, ['status' => 'delivered'])->assertRedirect();
        $this->actingAs($admin)->patch('/admin/order/' . $order->id, ['status' => 'delivered'])->assertRedirect();
        $this->assertEquals(7, $prodA->fresh()->stock);

        $this->actingAs($admin)->patch('/admin/order/' . $order->id, ['status' => 'cancel'])->assertRedirect();
        $this->assertEquals(10, $prodA->fresh()->stock);

        // Deleting order must delete associated cart rows (no ghost cart resurrection)
        $this->actingAs($admin)->delete('/admin/order/' . $order->id)->assertRedirect();
        $this->assertEquals(0, Cart::where('user_id', $alice->id)->whereNull('order_id')->count());
    }

    public function testGuestContactAndOrderTrackWorkWithoutCrashing()
    {
        $this->postJson('/contact/message', [
            'name' => 'Guest User',
            'email' => 'guest@example.com',
            'phone' => '+15550001111',
            'subject' => 'Question',
            'message' => 'Hello, I have a question about shipping.',
        ])->assertStatus(200)->assertJson(['status' => true]);

        $order = Order::create([
            'order_number' => 'ORD-TEST123456',
            'sub_total' => 50,
            'total_amount' => 50,
            'quantity' => 1,
            'payment_method' => 'cod',
            'payment_status' => 'unpaid',
            'status' => 'process',
            'first_name' => 'Jane',
            'last_name' => 'Doe',
            'email' => 'jane@example.com',
            'phone' => '5551234567',
            'country' => 'US',
            'address1' => '1 Test Way',
        ]);

        $this->post('/product/track/order', [
            'order_number' => $order->order_number,
            'email' => 'jane@example.com',
        ])->assertStatus(200)->assertSee('ORD-TEST123456')->assertSee('Processing');
    }
}
