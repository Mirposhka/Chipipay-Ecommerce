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
        $this->get('/')->assertStatus(200)->assertSee('New Arrivals')->assertSee('images/logo.png')->assertSee('favicon.ico')->assertDontSee('Admin Portal');
        $this->get('/product-grids')->assertStatus(200);
        $this->get('/product-lists')->assertStatus(200);
        $this->get('/product/search?search=lamp')->assertStatus(200);
        $this->get('/blog')->assertStatus(200);
        $this->get('/about-us')->assertStatus(200);
        $this->get('/contact')->assertStatus(200);
        $this->get('/cart')->assertStatus(200);
        $this->get('/wishlist')->assertStatus(200);
        $this->get('/product/track')->assertStatus(200);
        $this->get('/user/login')->assertStatus(200)->assertSee('Welcome back')->assertDontSee('Admin Sign In');
        $this->get('/user/register')->assertStatus(200)->assertSee('Create your account');
        $this->get('/login')->assertRedirect(route('login.form'));
        $this->get('/admin')->assertRedirect(route('login.form'));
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

    public function testPaypalCheckoutCaptureIdempotencyCancelRestoreAndAdminCodPaid()
    {
        $alice = User::create([
            'name' => 'Alice Pay',
            'email' => 'alicepay@example.com',
            'password' => Hash::make('secret123'),
            'role' => 'user',
            'status' => 'active',
        ]);
        $bob = User::create([
            'name' => 'Bob Pay',
            'email' => 'bobpay@example.com',
            'password' => Hash::make('secret123'),
            'role' => 'user',
            'status' => 'active',
        ]);
        $admin = User::create([
            'name' => 'Admin Pay',
            'email' => 'adminpay@example.com',
            'password' => Hash::make('secret123'),
            'role' => 'admin',
            'status' => 'active',
        ]);

        $cat = Category::create([
            'title' => 'Audio',
            'slug' => 'audio',
            'status' => 'active',
            'is_parent' => 1,
        ]);

        $product = Product::create([
            'title' => 'Headphones',
            'slug' => 'headphones',
            'summary' => 'Studio headphones',
            'photo' => '/img/hp.jpg',
            'stock' => 5,
            'price' => 100,
            'discount' => 0,
            'status' => 'active',
            'condition' => 'new',
            'cat_id' => $cat->id,
            'is_featured' => 0,
        ]);

        $shipping = Shipping::create([
            'type' => 'Express',
            'price' => 15,
            'status' => 'active',
        ]);

        // 1. Missing PayPal creds: gracefully restores stock & active cart
        config(['paypal.mode' => 'sandbox', 'paypal.sandbox.client_id' => '', 'paypal.sandbox.client_secret' => '']);
        $this->actingAs($alice)->post('/add-to-cart', ['slug' => 'headphones', 'quant' => [1 => 2]])->assertRedirect();

        $checkoutResp = $this->actingAs($alice)->post('/cart/order', [
            'first_name' => 'Alice',
            'last_name' => 'Pay',
            'email' => 'alicepay@example.com',
            'phone' => '+15551112222',
            'country' => 'US',
            'address1' => '10 Pay St',
            'shipping' => $shipping->id,
            'payment_method' => 'paypal',
        ]);
        $orderNoCreds = Order::latest('id')->firstOrFail();
        $checkoutResp->assertRedirect(route('payment', $orderNoCreds->id));
        $this->assertEquals('unpaid', $orderNoCreds->payment_status);
        $this->assertEquals(3, $product->fresh()->stock);

        $this->actingAs($alice)->get(route('payment', $orderNoCreds->id))
            ->assertRedirect(route('checkout'))
            ->assertSessionHas('error');
        $this->assertEquals('cancel', $orderNoCreds->fresh()->status);
        $this->assertEquals(5, $product->fresh()->stock);
        $this->assertEquals(2, Cart::where('user_id', $alice->id)->whereNull('order_id')->sum('quantity'));

        // 2. Configured PayPal sandbox flow: create -> approve -> capture -> idempotent reload
        config([
            'paypal.mode' => 'sandbox',
            'paypal.sandbox.client_id' => 'test-client-id',
            'paypal.sandbox.client_secret' => 'test-client-secret',
            'paypal.currency' => 'USD',
        ]);

        $paypalMock = \Mockery::mock(\Srmklive\PayPal\Services\PayPal::class);
        $paypalMock->shouldReceive('setApiCredentials')->twice();
        $paypalMock->shouldReceive('getAccessToken')->twice()->andReturn(['access_token' => 'tok']);
        $paypalMock->shouldReceive('createOrder')->once()->andReturn([
            'id' => 'PP-ORDER-001',
            'status' => 'CREATED',
            'links' => [
                ['rel' => 'approve', 'href' => 'https://www.sandbox.paypal.com/checkoutnow?token=PP-ORDER-001'],
            ],
        ]);
        $paypalMock->shouldReceive('capturePaymentOrder')->once()->with('PP-ORDER-001')->andReturn([
            'id' => 'PP-ORDER-001',
            'status' => 'COMPLETED',
            'purchase_units' => [
                ['payments' => ['captures' => [['id' => 'CAP-001', 'status' => 'COMPLETED', 'amount' => ['currency_code' => 'USD', 'value' => '215.00']]]]],
            ],
        ]);
        $this->app->instance(\Srmklive\PayPal\Services\PayPal::class, $paypalMock);

        $this->actingAs($alice)->post('/cart/order', [
            'first_name' => 'Alice',
            'last_name' => 'Pay',
            'email' => 'alicepay@example.com',
            'phone' => '+15551112222',
            'country' => 'US',
            'address1' => '10 Pay St',
            'shipping' => $shipping->id,
            'payment_method' => 'paypal',
        ])->assertRedirect();

        $paidOrder = Order::latest('id')->firstOrFail();
        $this->assertEquals('unpaid', $paidOrder->payment_status);
        $this->assertEquals(3, $product->fresh()->stock);

        $this->actingAs($alice)->get(route('payment', $paidOrder->id))
            ->assertRedirect('https://www.sandbox.paypal.com/checkoutnow?token=PP-ORDER-001');
        $this->assertEquals('PP-ORDER-001', $paidOrder->fresh()->payment_reference);

        // Cross-user callback must be rejected
        $this->actingAs($bob)->get(route('payment.success', ['token' => 'PP-ORDER-001']))->assertStatus(404);

        // First capture succeeds
        $this->actingAs($alice)->get(route('payment.success', ['token' => 'PP-ORDER-001']))
            ->assertRedirect(route('user.order.show', $paidOrder->id))
            ->assertSessionHas('success');
        $this->assertEquals('paid', $paidOrder->fresh()->payment_status);

        // Second reload is idempotent (capturePaymentOrder mock expects once() only)
        $this->actingAs($alice)->get(route('payment.success', ['token' => 'PP-ORDER-001']))
            ->assertRedirect(route('user.order.show', $paidOrder->id));

        // 3. Cancel flow restores stock & cart once (idempotent on repeat)
        $this->actingAs($alice)->post('/add-to-cart', ['slug' => 'headphones', 'quant' => [1 => 1]])->assertRedirect();
        $this->actingAs($alice)->post('/cart/order', [
            'first_name' => 'Alice',
            'last_name' => 'Pay',
            'email' => 'alicepay@example.com',
            'phone' => '+15551112222',
            'country' => 'US',
            'address1' => '10 Pay St',
            'shipping' => $shipping->id,
            'payment_method' => 'paypal',
        ])->assertRedirect();

        $cancelOrder = Order::latest('id')->firstOrFail();
        $cancelOrder->update(['payment_reference' => 'PP-CANCEL-002']);
        $this->assertEquals(2, $product->fresh()->stock);

        $this->actingAs($alice)->get(route('payment.cancel', ['token' => 'PP-CANCEL-002']))
            ->assertRedirect(route('cart'));
        $this->actingAs($alice)->get(route('payment.cancel', ['token' => 'PP-CANCEL-002']))
            ->assertRedirect(route('cart'));

        $this->assertEquals('cancel', $cancelOrder->fresh()->status);
        $this->assertEquals(3, $product->fresh()->stock);
        $this->assertEquals(1, Cart::where('user_id', $alice->id)->whereNull('order_id')->sum('quantity'));

        // 4. Admin can mark COD order paid
        $this->actingAs($alice)->post('/cart/order', [
            'first_name' => 'Alice',
            'last_name' => 'Pay',
            'email' => 'alicepay@example.com',
            'phone' => '+15551112222',
            'country' => 'US',
            'address1' => '10 Pay St',
            'shipping' => $shipping->id,
            'payment_method' => 'cod',
        ])->assertRedirect();

        $codOrder = Order::latest('id')->firstOrFail();
        $this->assertEquals('unpaid', $codOrder->payment_status);

        $this->actingAs($admin)->patch('/admin/order/' . $codOrder->id, [
            'status' => 'delivered',
            'payment_status' => 'paid',
        ])->assertRedirect(route('order.index'));
        $this->assertEquals('paid', $codOrder->fresh()->payment_status);
    }

    public function testGuestCartMergeIdempotentCheckoutAuditTimelineAndPaypalWebhook()
    {
        \Illuminate\Support\Facades\Notification::fake();

        $cat = Category::create([
            'title' => 'Home',
            'slug' => 'home',
            'status' => 'active',
            'is_parent' => 1,
        ]);

        $product = Product::create([
            'title' => 'Ceramic Mug',
            'slug' => 'ceramic-mug',
            'summary' => 'Handmade mug',
            'photo' => '/img/mug.jpg',
            'stock' => 10,
            'price' => 25,
            'discount' => 0,
            'status' => 'active',
            'condition' => 'new',
            'cat_id' => $cat->id,
            'is_featured' => 0,
        ]);

        $admin = User::create([
            'name' => 'Admin Audit',
            'email' => 'adminaudit@example.com',
            'password' => Hash::make('secret123'),
            'role' => 'admin',
            'status' => 'active',
        ]);

        // 1. Guest adds item to session bag without logging in
        $this->get('/add-to-cart/ceramic-mug')->assertRedirect();
        $this->assertEquals(1, \Helper::cartCount());
        $this->get('/cart')->assertStatus(200)->assertSee('Ceramic Mug');

        // 2. Guest registers -> guest bag merges seamlessly into database carts table
        $this->post('/user/register', [
            'name' => 'Guest Shopper',
            'email' => 'shopper@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ])->assertRedirect();

        $shopper = User::where('email', 'shopper@example.com')->firstOrFail();
        $this->assertEquals(1, Cart::where('user_id', $shopper->id)->whereNull('order_id')->sum('quantity'));

        // 3. Double-submit checkout with same idempotency_key creates only ONE order and deducts stock ONCE
        $idemKey = 'idem-test-0001';
        $payload = [
            'first_name' => 'Guest',
            'last_name' => 'Shopper',
            'email' => 'shopper@example.com',
            'phone' => '+15559876543',
            'country' => 'US',
            'address1' => '42 Oak Lane',
            'payment_method' => 'cod',
            'idempotency_key' => $idemKey,
        ];

        $this->actingAs($shopper)->post('/cart/order', $payload)->assertRedirect();
        $this->actingAs($shopper)->post('/cart/order', $payload)->assertRedirect();

        $this->assertEquals(1, Order::where('idempotency_key', $idemKey)->count());
        $this->assertEquals(9, $product->fresh()->stock);

        $order = Order::where('idempotency_key', $idemKey)->firstOrFail();
        $this->assertEquals(1, $order->statusHistories()->count());

        // 4. Admin updates status with an audit note -> recorded on timeline
        $this->actingAs($admin)->patch('/admin/order/' . $order->id, [
            'status' => 'process',
            'note' => 'Packed and handed to local courier',
        ])->assertRedirect(route('order.index'));

        $this->assertEquals(2, $order->statusHistories()->count());
        $this->actingAs($shopper)->get('/user/order/show/' . $order->id)
            ->assertStatus(200)
            ->assertSee('Packed and handed to local courier');

        // 5. PayPal webhook asynchronously reconciles an unpaid PayPal order
        $order->update(['payment_method' => 'paypal', 'payment_reference' => 'PP-WH-999', 'payment_status' => 'unpaid']);
        config(['paypal.webhook_id' => '']);

        $this->postJson('/webhooks/paypal', [
            'event_type' => 'PAYMENT.CAPTURE.COMPLETED',
            'resource' => [
                'id' => 'CAP-999',
                'supplementary_data' => [
                    'related_ids' => ['order_id' => 'PP-WH-999'],
                ],
            ],
        ])->assertStatus(200)->assertJson(['status' => 'ok']);

        $this->assertEquals('paid', $order->fresh()->payment_status);
        $this->assertEquals(3, $order->statusHistories()->count());
    }

    public function testSkuVariantsIndependentStockAndImmutableOrderItemsSnapshot()
    {
        \Illuminate\Support\Facades\Notification::fake();

        $cat = Category::create([
            'title' => 'Apparel',
            'slug' => 'apparel',
            'status' => 'active',
            'is_parent' => 1,
        ]);

        $product = Product::create([
            'title' => 'Linen Throw',
            'slug' => 'linen-throw-test',
            'summary' => 'Soft linen throw',
            'photo' => '/img/throw.jpg',
            'stock' => 15,
            'price' => 60,
            'discount' => 0,
            'status' => 'active',
            'condition' => 'new',
            'cat_id' => $cat->id,
            'is_featured' => 0,
        ]);

        $variantA = \App\Models\ProductVariant::create([
            'product_id' => $product->id,
            'sku' => 'LTH-OAT-01',
            'label' => 'Oatmeal / Standard',
            'price_override' => null,
            'stock' => 5,
            'status' => 'active',
        ]);

        $variantB = \App\Models\ProductVariant::create([
            'product_id' => $product->id,
            'sku' => 'LTH-COB-02',
            'label' => 'Cobalt / Large',
            'price_override' => 72.00,
            'stock' => 10,
            'status' => 'active',
        ]);

        $user = User::create([
            'name' => 'Variant Buyer',
            'email' => 'variantbuyer@example.com',
            'password' => Hash::make('secret123'),
            'role' => 'user',
            'status' => 'active',
        ]);

        // Add variantB (price override $72, qty 2 -> $144)
        $this->actingAs($user)->post('/add-to-cart', [
            'slug' => 'linen-throw-test',
            'variant_id' => $variantB->id,
            'quant' => [1 => 2],
        ])->assertRedirect();

        $this->actingAs($user)->post('/cart/order', [
            'first_name' => 'Variant',
            'last_name' => 'Buyer',
            'email' => 'variantbuyer@example.com',
            'phone' => '+15552223333',
            'country' => 'US',
            'address1' => '99 Pine Rd',
            'payment_method' => 'cod',
            'idempotency_key' => 'idem-variant-01',
        ])->assertRedirect();

        $order = Order::where('idempotency_key', 'idem-variant-01')->firstOrFail();
        $this->assertEquals(144.0, (float) $order->total_amount);
        $this->assertEquals(8, $variantB->fresh()->stock);
        $this->assertEquals(5, $variantA->fresh()->stock); // untouched sibling variant

        // Even if the admin renames/reprices or deletes the product later, order_items preserves the historical snapshot
        $product->update(['title' => 'Renamed Product', 'price' => 999]);
        $snapshot = $order->items()->firstOrFail();
        $this->assertEquals('Linen Throw', $snapshot->product_title);
        $this->assertEquals('Cobalt / Large', $snapshot->variant_label);
        $this->assertEquals('LTH-COB-02', $snapshot->sku);
        $this->assertEquals(72.0, (float) $snapshot->unit_price);
        $this->assertEquals(144.0, (float) $snapshot->line_total);
    }

    public function testRoleBasedPortalLoginRedirectsAndFullPortalScreenCoverage()
    {
        $admin = User::create([
            'name' => 'Portal Admin',
            'email' => 'portal-admin@example.com',
            'password' => Hash::make('secret123'),
            'role' => 'admin',
            'status' => 'active',
        ]);

        $customer = User::create([
            'name' => 'Portal Customer',
            'email' => 'portal-customer@example.com',
            'password' => Hash::make('secret123'),
            'role' => 'user',
            'status' => 'active',
        ]);

        $cat = Category::create([
            'title' => 'Desk',
            'slug' => 'desk',
            'status' => 'active',
            'is_parent' => 1,
        ]);

        Product::create([
            'title' => 'Desk Lamp',
            'slug' => 'desk-lamp',
            'summary' => 'Warm LED lamp',
            'photo' => '/img/lamp.jpg',
            'stock' => 6,
            'price' => 950,
            'discount' => 0,
            'status' => 'active',
            'condition' => 'new',
            'cat_id' => $cat->id,
            'is_featured' => 1,
        ]);

        // 1. Unauthenticated /admin/order redirects to single login page, then admin POST /login lands on intended /admin/order
        $this->get('/admin/order')->assertRedirect(route('login.form'));
        $this->get('/product-detail/desk-lamp')->assertStatus(200)->assertSee('Desk Lamp')->assertSee('Add to Bag');

        $this->post('/login', [
            'email' => 'portal-admin@example.com',
            'password' => 'secret123',
        ])->assertRedirect('/admin/order');

        // Logged-in user hitting /user/login is redirected away to their dashboard
        $this->get('/user/login')->assertRedirect(route('admin'));

        foreach (['/admin', '/admin/order', '/admin/product', '/admin/category', '/admin/coupon', '/admin/shipping', '/admin/users', '/admin/settings', '/admin/profile'] as $adminUri) {
            $this->get($adminUri)->assertStatus(200);
        }
        $this->get('/admin')->assertSee('Overview')->assertSee('Delivered Revenue');
        $this->get('/user/logout')->assertRedirect(route('home'));

        // 2. Customer signing in normally via /user/login lands directly on /user Customer Hub
        $this->post('/user/login', [
            'email' => 'portal-customer@example.com',
            'password' => 'secret123',
        ])->assertRedirect(route('user'));

        foreach (['/user', '/user/order', '/user/profile', '/user/user-review', '/user/user-post/comment', '/user/change-password'] as $userUri) {
            $this->get($userUri)->assertStatus(200);
        }
        $this->get('/user')->assertSee('Customer Hub')->assertSee('Shopping Bag');
        $this->get('/user/logout')->assertRedirect(route('home'));

        // 3. Guest adding item to bag and clicking /checkout returns directly to /checkout after login
        $this->get('/add-to-cart/desk-lamp')->assertRedirect();
        $this->get('/checkout')->assertRedirect(route('login.form'));
        $this->post('/user/login', [
            'email' => 'portal-customer@example.com',
            'password' => 'secret123',
        ])->assertRedirect(route('checkout'));
    }

    public function testPolishedWorkflowsCouponsFreeShippingPaidOrderGuardAndAdminIntegrity()
    {
        \Illuminate\Support\Facades\Notification::fake();

        $admin = User::create([
            'name' => 'Chief Admin',
            'email' => 'chief@example.com',
            'password' => Hash::make('secret123'),
            'role' => 'admin',
            'status' => 'active',
        ]);

        $buyer = User::create([
            'name' => 'Buyer One',
            'email' => 'buyer1@example.com',
            'password' => Hash::make('secret123'),
            'role' => 'user',
            'status' => 'active',
        ]);

        $cat = Category::create([
            'title' => 'Living',
            'slug' => 'living',
            'status' => 'active',
            'is_parent' => 1,
        ]);

        $mug = Product::create([
            'title' => 'Stone Mug',
            'slug' => 'stone-mug',
            'summary' => 'Matte mug',
            'photo' => '/img/mug.jpg',
            'stock' => 10,
            'price' => 800,
            'discount' => 0,
            'status' => 'active',
            'condition' => 'new',
            'cat_id' => $cat->id,
            'is_featured' => 0,
        ]);

        $soldOutItem = Product::create([
            'title' => 'Rare Vase',
            'slug' => 'rare-vase',
            'summary' => 'Limited vase',
            'photo' => '/img/vase.jpg',
            'stock' => 0,
            'price' => 1200,
            'discount' => 0,
            'status' => 'active',
            'condition' => 'default',
            'cat_id' => $cat->id,
            'is_featured' => 0,
        ]);

        $standardShip = Shipping::create(['type' => 'Standard Delivery', 'price' => 85, 'status' => 'active']);
        $expressShip = Shipping::create(['type' => 'Express Same-Day', 'price' => 180, 'status' => 'active']);
        Coupon::create(['code' => 'WELCOME10', 'type' => 'percent', 'value' => 10, 'status' => 'active']);

        $this->actingAs($buyer);

        // 1. Out-of-stock item can be wishlisted; in-stock item wishlisted AFTER already in cart still clears from wishlist on Move to Bag
        $this->get('/wishlist/rare-vase')->assertSessionHas('success');
        $this->assertEquals(1, Wishlist::where('user_id', $buyer->id)->whereNull('cart_id')->count());

        $this->get('/add-to-cart/stone-mug')->assertRedirect(); // 1 in cart (₱800)
        $this->get('/wishlist/stone-mug')->assertSessionHas('success');
        $this->assertEquals(2, Wishlist::where('user_id', $buyer->id)->whereNull('cart_id')->count());

        $this->get('/add-to-cart/stone-mug')->assertRedirect(); // Move to Bag while already in cart -> 2 in cart (₱1,600) & cleared from wishlist
        $this->assertEquals(1, Wishlist::where('user_id', $buyer->id)->whereNull('cart_id')->count());

        // 2. Case-insensitive percent coupon recalculates live when cart quantity changes, and can be removed
        $cartRow = Cart::where('user_id', $buyer->id)->whereNull('order_id')->firstOrFail();
        $this->post('/cart-update', ['quant' => [$cartRow->id => 1], 'qty_id' => [$cartRow->id => $cartRow->id]])->assertSessionHas('success');
        $this->post('/coupon-store', ['code' => 'welcome10'])->assertSessionHas('success');
        $this->assertEquals(80.0, \Helper::couponDiscount()); // 10% of 800

        $this->post('/cart-update', ['quant' => [$cartRow->id => 2], 'qty_id' => [$cartRow->id => $cartRow->id]])->assertSessionHas('success');
        $this->assertEquals(160.0, \Helper::couponDiscount()); // 10% of 1600 updated live!

        $this->post('/coupon-remove')->assertSessionHas('success');
        $this->assertFalse(session()->has('coupon'));

        // 3. Free Standard Shipping unlocks at ₱1,500+ (₱1,600 subtotal + Standard ₱85 => ₱1,600 total, 0 shipping!)
        $this->assertEquals(0.0, \Helper::shippingCost($standardShip, 1600.0));
        $this->assertEquals(180.0, \Helper::shippingCost($expressShip, 1600.0));

        $this->post('/cart/order', [
            'first_name' => 'Buyer',
            'last_name' => 'One',
            'email' => 'buyer1@example.com',
            'phone' => '+639171234567',
            'country' => 'PH',
            'address1' => '10 Ayala Ave',
            'shipping' => $standardShip->id,
            'payment_method' => 'cod',
            'idempotency_key' => 'idem-free-ship-1',
        ])->assertRedirect();

        $order = Order::where('idempotency_key', 'idem-free-ship-1')->firstOrFail();
        $this->assertEquals(1600.0, (float) $order->sub_total);
        $this->assertEquals(1600.0, (float) $order->total_amount);

        // 4. Paid order cannot be hard-deleted by customer, and offline PDF invoice renders cleanly
        $order->update(['payment_status' => 'paid']);
        $this->delete('/user/order/delete/' . $order->id)->assertSessionHas('error');
        $this->assertDatabaseHas('orders', ['id' => $order->id]);

        $pdfResponse = $this->get('/order/pdf/' . $order->id);
        $pdfResponse->assertStatus(200);

        // 5. Non-admin cannot access filemanager
        $this->get('/laravel-filemanager')->assertRedirect(route('user'));

        // 6. Buyer leaves a review and comment, then admin deletes buyer -> admin & blog pages do NOT crash on null user_info
        $postCat = \App\Models\PostCategory::create(['title' => 'News', 'slug' => 'news', 'status' => 'active']);
        $post = \App\Models\Post::create([
            'title' => 'Store Launch',
            'slug' => 'store-launch',
            'summary' => 'Welcome',
            'description' => 'Full story',
            'post_cat_id' => $postCat->id,
            'status' => 'active',
        ]);
        $this->post('/product/stone-mug/review', ['rate' => 5, 'review' => 'Great mug!'])->assertSessionHas('success');
        $this->post('/post/store-launch/comment', ['comment' => 'Nice post!'])->assertSessionHas('success');

        // 7. Admin protections: cannot delete/demote self, cannot reopen cancelled order, can toggle is_featured 0 -> 1, duplicate variant SKU rejected
        $this->actingAs($admin);
        $this->delete('/admin/users/' . $admin->id)->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $admin->id]);

        $this->patch('/admin/users/' . $admin->id, [
            'name' => 'Chief Admin',
            'email' => 'chief@example.com',
            'role' => 'user',
            'status' => 'active',
        ])->assertSessionHas('error');
        $this->assertEquals('admin', $admin->fresh()->role);

        // Delete buyer and ensure review/comment screens render cleanly
        $this->delete('/admin/users/' . $buyer->id)->assertRedirect(route('users.index'));
        $this->get('/admin/review')->assertStatus(200)->assertSee('Deleted User');
        $this->get('/admin/comment')->assertStatus(200)->assertSee('Deleted User');
        $this->get('/blog-detail/store-launch')->assertStatus(200)->assertSee('Reader');

        // Cancel order restores stock once; attempting to reopen cancelled order is blocked
        $this->patch('/admin/order/' . $order->id, ['status' => 'cancel'])->assertRedirect(route('order.index'));
        $this->assertEquals(10, $mug->fresh()->stock);
        $this->patch('/admin/order/' . $order->id, ['status' => 'process'])->assertSessionHas('error');
        $this->assertEquals('cancel', $order->fresh()->status);
        $this->assertEquals(10, $mug->fresh()->stock);

        // Toggle is_featured from 0 -> 1 and reject duplicate SKUs cleanly
        $this->patch('/admin/product/' . $mug->id, [
            'title' => 'Stone Mug',
            'summary' => 'Matte mug',
            'photo' => '/img/mug.jpg',
            'stock' => 10,
            'cat_id' => $cat->id,
            'is_featured' => 1,
            'status' => 'active',
            'condition' => 'new',
            'price' => 800.50,
            'discount' => 0,
            'variants' => [
                ['sku' => 'DUP-01', 'label' => 'A', 'stock' => 5, 'status' => 'active'],
                ['sku' => 'DUP-01', 'label' => 'B', 'stock' => 5, 'status' => 'active'],
            ],
        ])->assertSessionHas('error');

        $this->patch('/admin/product/' . $mug->id, [
            'title' => 'Stone Mug',
            'summary' => 'Matte mug',
            'photo' => '/img/mug.jpg',
            'stock' => 10,
            'cat_id' => $cat->id,
            'is_featured' => 1,
            'status' => 'active',
            'condition' => 'new',
            'price' => 800.50,
            'discount' => 0,
        ])->assertRedirect(route('product.index'));
        $this->assertEquals(1, (int) $mug->fresh()->is_featured);
        $this->assertEquals(800.50, (float) $mug->fresh()->price);

        // UUID notification read & delete
        $notifId = (string) \Illuminate\Support\Str::uuid();
        \Illuminate\Support\Facades\DB::table('notifications')->insert([
            'id' => $notifId,
            'type' => \App\Notifications\StatusNotification::class,
            'notifiable_type' => User::class,
            'notifiable_id' => $admin->id,
            'data' => json_encode(['title' => 'Test Alert', 'actionURL' => route('order.index'), 'fas' => 'fa-bell']),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $this->get('/admin/notification/' . $notifId)->assertRedirect(route('order.index'));
        $this->delete('/admin/notification/' . $notifId)->assertSessionHas('success');
        $this->assertDatabaseMissing('notifications', ['id' => $notifId]);
    }
}
