<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CommerceDemoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $now = now();

        $this->seedBanners($now);
        $this->seedWishlists($now);
        $this->seedActiveCart($now);
        $this->seedOrders($now);
        $this->seedPostComments($now);
        $this->seedMessages($now);
        $this->seedNotifications($now);
    }

    private function userId($email)
    {
        return DB::table('users')->where('email', $email)->value('id');
    }

    private function discountedPrice($product, $variant = null)
    {
        $base = ($variant && $variant->price_override !== null)
            ? (float) $variant->price_override
            : (float) $product->price;

        return round($base * (1 - (((float) ($product->discount ?? 0)) / 100)), 2);
    }

    private function seedBanners($now)
    {
        if (DB::table('banners')->exists()) {
            return;
        }

        $banners = array(
            array(
                'title' => 'Everyday essentials, chosen carefully',
                'slug' => 'everyday-essentials',
                'photo' => '/storage/photos/1/banners/everyday-essentials.svg',
                'description' => 'A tight catalog of home, desk, and routine goods. Fewer things, chosen carefully, used often.',
            ),
            array(
                'title' => 'A calmer desk starts here',
                'slug' => 'calmer-desk',
                'photo' => '/storage/photos/1/banners/calmer-desk.svg',
                'description' => 'Simple upgrades for the surface you sit at every day — better light, a home for cables, and one notebook you actually use.',
            ),
            array(
                'title' => 'Small comforts for slower mornings',
                'slug' => 'slower-mornings',
                'photo' => '/storage/photos/1/banners/slower-mornings.svg',
                'description' => 'A mug that holds heat, a candle that burns clean, and a bottle that keeps water cold through the day.',
            ),
        );

        foreach ($banners as $banner) {
            DB::table('banners')->insert(array(
                'title' => $banner['title'],
                'slug' => $banner['slug'],
                'photo' => $banner['photo'],
                'description' => $banner['description'],
                'status' => 'active',
                'created_at' => $now,
                'updated_at' => $now,
            ));
        }
    }

    private function seedWishlists($now)
    {
        $userId = $this->userId('customer@chipipay.test');
        if (!$userId || DB::table('wishlists')->where('user_id', $userId)->exists()) {
            return;
        }

        $slugs = array('walnut-charging-stand', 'cork-yoga-mat', 'cedar-citrus-candle');

        foreach ($slugs as $slug) {
            $product = DB::table('products')->where('slug', $slug)->first();
            if (!$product) {
                continue;
            }

            $price = $this->discountedPrice($product);

            DB::table('wishlists')->insert(array(
                'user_id' => $userId,
                'product_id' => $product->id,
                'cart_id' => null,
                'price' => $price,
                'quantity' => 1,
                'amount' => $price,
                'created_at' => $now,
                'updated_at' => $now,
            ));
        }
    }

    private function seedActiveCart($now)
    {
        $userId = $this->userId('customer@chipipay.test');
        if (!$userId) {
            return;
        }

        // Repair prices on any existing demo cart rows before adding the curated lines.
        $existing = DB::table('carts')->where('user_id', $userId)->whereNull('order_id')->get();
        foreach ($existing as $row) {
            $product = DB::table('products')->find($row->product_id);
            if (!$product) {
                continue;
            }
            $variant = $row->variant_id ? DB::table('product_variants')->find($row->variant_id) : null;
            $price = $this->discountedPrice($product, $variant);

            DB::table('carts')->where('id', $row->id)->update(array(
                'price' => $price,
                'amount' => round($price * $row->quantity, 2),
                'updated_at' => $now,
            ));
        }

        $lines = array(
            array('slug' => 'washed-linen-throw', 'variant' => 'LTH-OAT-STD', 'qty' => 1),
            array('slug' => 'cedar-citrus-candle', 'qty' => 2),
        );

        foreach ($lines as $line) {
            $product = DB::table('products')->where('slug', $line['slug'])->first();
            if (!$product) {
                continue;
            }

            $variant = null;
            if (!empty($line['variant'])) {
                $variant = DB::table('product_variants')
                    ->where('product_id', $product->id)
                    ->where('sku', $line['variant'])
                    ->first();
                if (!$variant) {
                    continue;
                }
            }

            $price = $this->discountedPrice($product, $variant);
            $quantity = (int) $line['qty'];

            $query = DB::table('carts')
                ->where('user_id', $userId)
                ->whereNull('order_id')
                ->where('product_id', $product->id);
            $variant ? $query->where('variant_id', $variant->id) : $query->whereNull('variant_id');
            $existingRow = $query->first();

            if ($existingRow) {
                DB::table('carts')->where('id', $existingRow->id)->update(array(
                    'price' => $price,
                    'quantity' => $quantity,
                    'amount' => round($price * $quantity, 2),
                    'updated_at' => $now,
                ));
                continue;
            }

            DB::table('carts')->insert(array(
                'user_id' => $userId,
                'product_id' => $product->id,
                'variant_id' => $variant ? $variant->id : null,
                'order_id' => null,
                'price' => $price,
                'status' => 'new',
                'quantity' => $quantity,
                'amount' => round($price * $quantity, 2),
                'created_at' => $now,
                'updated_at' => $now,
            ));
        }
    }

    private function seedOrders($now)
    {
        if (DB::table('orders')->where('order_number', 'like', 'ORD-DEMO-%')->exists()) {
            return;
        }

        $adminId = DB::table('users')->where('role', 'admin')->value('id');

        $addresses = array(
            'customer@chipipay.test' => array('phone' => '+1 555 010 2201', 'address1' => '24 Harbor Lane', 'address2' => 'Unit 5B', 'country' => 'PH', 'post_code' => '1000'),
            'sofia@chipipay.test' => array('phone' => '+1 555 010 2202', 'address1' => '88 Market Street', 'address2' => null, 'country' => 'PH', 'post_code' => '1101'),
            'marco@chipipay.test' => array('phone' => '+1 555 010 2203', 'address1' => '12 Riverside Walk', 'address2' => null, 'country' => 'PH', 'post_code' => '1200'),
        );

        $orders = array(
            array(
                'number' => 'ORD-DEMO-1001',
                'email' => 'customer@chipipay.test',
                'status' => 'delivered',
                'payment_method' => 'paypal',
                'payment_status' => 'paid',
                'payment_reference' => 'PAYPAL-DEMO-1001',
                'shipping' => 'Express Same-Day Delivery',
                'coupon' => null,
                'months_ago' => 10,
                'items' => array(
                    array('slug' => 'stoneware-mug', 'qty' => 2),
                    array('slug' => 'cedar-citrus-candle', 'qty' => 1),
                ),
            ),
            array(
                'number' => 'ORD-DEMO-1002',
                'email' => 'customer@chipipay.test',
                'status' => 'delivered',
                'payment_method' => 'cod',
                'payment_status' => 'paid',
                'payment_reference' => null,
                'shipping' => 'Standard Delivery (Metro)',
                'coupon' => null,
                'months_ago' => 8,
                'items' => array(
                    array('slug' => 'washed-linen-throw', 'variant' => 'LTH-OAT-STD', 'qty' => 1),
                    array('slug' => 'lined-hardcover-notebook', 'qty' => 1),
                ),
            ),
            array(
                'number' => 'ORD-DEMO-1003',
                'email' => 'sofia@chipipay.test',
                'status' => 'delivered',
                'payment_method' => 'paypal',
                'payment_status' => 'paid',
                'payment_reference' => 'PAYPAL-DEMO-1003',
                'shipping' => 'Standard Delivery (Metro)',
                'coupon' => 'SAVE5',
                'months_ago' => 6,
                'items' => array(
                    array('slug' => 'wireless-earbuds', 'qty' => 1),
                    array('slug' => 'walnut-charging-stand', 'qty' => 1),
                ),
            ),
            array(
                'number' => 'ORD-DEMO-1004',
                'email' => 'marco@chipipay.test',
                'status' => 'delivered',
                'payment_method' => 'cod',
                'payment_status' => 'paid',
                'payment_reference' => null,
                'shipping' => 'Standard Delivery (Metro)',
                'coupon' => null,
                'months_ago' => 4,
                'items' => array(
                    array('slug' => 'cork-yoga-mat', 'qty' => 1),
                    array('slug' => 'insulated-water-bottle', 'variant' => 'IWB-500-BLK', 'qty' => 2),
                ),
            ),
            array(
                'number' => 'ORD-DEMO-1005',
                'email' => 'customer@chipipay.test',
                'status' => 'delivered',
                'payment_method' => 'paypal',
                'payment_status' => 'paid',
                'payment_reference' => 'PAYPAL-DEMO-1005',
                'shipping' => 'Standard Delivery (Metro)',
                'coupon' => 'WELCOME10',
                'months_ago' => 2,
                'items' => array(
                    array('slug' => 'stoneware-mug', 'qty' => 1),
                    array('slug' => 'lined-hardcover-notebook', 'qty' => 2),
                    array('slug' => 'cedar-citrus-candle', 'qty' => 1),
                ),
            ),
            array(
                'number' => 'ORD-DEMO-1006',
                'email' => 'sofia@chipipay.test',
                'status' => 'process',
                'payment_method' => 'cod',
                'payment_status' => 'unpaid',
                'payment_reference' => null,
                'shipping' => 'Express Same-Day Delivery',
                'coupon' => null,
                'days_ago' => 6,
                'items' => array(
                    array('slug' => 'insulated-water-bottle', 'variant' => 'IWB-750-COB', 'qty' => 1),
                    array('slug' => 'cork-yoga-mat', 'qty' => 1),
                ),
            ),
            array(
                'number' => 'ORD-DEMO-1007',
                'email' => 'customer@chipipay.test',
                'status' => 'new',
                'payment_method' => 'cod',
                'payment_status' => 'unpaid',
                'payment_reference' => null,
                'shipping' => 'Standard Delivery (Metro)',
                'coupon' => null,
                'days_ago' => 2,
                'items' => array(
                    array('slug' => 'wireless-earbuds', 'qty' => 1),
                ),
            ),
            array(
                'number' => 'ORD-DEMO-1008',
                'email' => 'marco@chipipay.test',
                'status' => 'cancel',
                'payment_method' => 'paypal',
                'payment_status' => 'unpaid',
                'payment_reference' => null,
                'shipping' => 'Standard Delivery (Metro)',
                'coupon' => null,
                'days_ago' => 20,
                'items' => array(
                    array('slug' => 'washed-linen-throw', 'variant' => 'LTH-COB-STD', 'qty' => 1),
                ),
            ),
            array(
                'number' => 'ORD-DEMO-1009',
                'email' => 'customer@chipipay.test',
                'status' => 'delivered',
                'payment_method' => 'cod',
                'payment_status' => 'paid',
                'payment_reference' => null,
                'shipping' => 'Standard Delivery (Metro)',
                'coupon' => null,
                'months_ago' => 1,
                'days_ago' => 3,
                'items' => array(
                    array('slug' => 'walnut-charging-stand', 'qty' => 1),
                    array('slug' => 'cedar-citrus-candle', 'qty' => 2),
                ),
            ),
            array(
                'number' => 'ORD-DEMO-1010',
                'email' => 'sofia@chipipay.test',
                'status' => 'new',
                'payment_method' => 'paypal',
                'payment_status' => 'unpaid',
                'payment_reference' => null,
                'shipping' => 'Standard Delivery (Metro)',
                'coupon' => null,
                'days_ago' => 1,
                'items' => array(
                    array('slug' => 'lined-hardcover-notebook', 'qty' => 3),
                    array('slug' => 'stoneware-mug', 'qty' => 1),
                ),
            ),
        );

        $coupons = DB::table('coupons')->get()->keyBy('code');

        foreach ($orders as $spec) {
            $user = DB::table('users')->where('email', $spec['email'])->first();
            if (!$user) {
                continue;
            }

            $created = (clone $now)
                ->subMonths((int) ($spec['months_ago'] ?? 0))
                ->subDays((int) ($spec['days_ago'] ?? 0))
                ->setTime(10, 30);

            $lines = array();
            foreach ($spec['items'] as $item) {
                $product = DB::table('products')->where('slug', $item['slug'])->first();
                if (!$product) {
                    continue;
                }

                $variant = null;
                if (!empty($item['variant'])) {
                    $variant = DB::table('product_variants')
                        ->where('product_id', $product->id)
                        ->where('sku', $item['variant'])
                        ->first();
                    if (!$variant) {
                        continue;
                    }
                }

                $quantity = (int) $item['qty'];
                $unitPrice = $this->discountedPrice($product, $variant);

                $lines[] = array(
                    'product' => $product,
                    'variant' => $variant,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'line_total' => round($unitPrice * $quantity, 2),
                );
            }

            if (empty($lines)) {
                continue;
            }

            $subTotal = round(array_sum(array_column($lines, 'line_total')), 2);
            $quantity = array_sum(array_column($lines, 'quantity'));

            $shipping = $spec['shipping'] ? DB::table('shippings')->where('type', $spec['shipping'])->first() : null;
            $shippingCost = 0.0;
            if ($shipping) {
                $shippingCost = ($subTotal >= 1500 && stripos($shipping->type, 'standard') !== false)
                    ? 0.0
                    : round((float) $shipping->price, 2);
            }

            $couponDiscount = 0.0;
            if (!empty($spec['coupon']) && isset($coupons[$spec['coupon']])) {
                $coupon = $coupons[$spec['coupon']];
                $couponDiscount = $coupon->type === 'percent'
                    ? ($subTotal * ((float) $coupon->value / 100))
                    : (float) $coupon->value;
                $couponDiscount = min($subTotal, round($couponDiscount, 2));
            }

            $address = isset($addresses[$spec['email']]) ? $addresses[$spec['email']] : array();
            $nameParts = explode(' ', trim((string) $user->name), 2);

            $orderId = DB::table('orders')->insertGetId(array(
                'order_number' => $spec['number'],
                'user_id' => $user->id,
                'sub_total' => $subTotal,
                'shipping_id' => $shipping ? $shipping->id : null,
                'coupon' => $couponDiscount > 0 ? $couponDiscount : null,
                'total_amount' => max(0, round($subTotal + $shippingCost - $couponDiscount, 2)),
                'quantity' => $quantity,
                'payment_method' => $spec['payment_method'],
                'payment_status' => $spec['payment_status'],
                'payment_reference' => $spec['payment_reference'],
                'status' => $spec['status'],
                'first_name' => $nameParts[0],
                'last_name' => isset($nameParts[1]) ? $nameParts[1] : '',
                'email' => $user->email,
                'phone' => isset($address['phone']) ? $address['phone'] : '+1 555 010 0000',
                'country' => isset($address['country']) ? $address['country'] : 'PH',
                'post_code' => isset($address['post_code']) ? $address['post_code'] : null,
                'address1' => isset($address['address1']) ? $address['address1'] : 'Portside',
                'address2' => isset($address['address2']) ? $address['address2'] : null,
                'created_at' => $created,
                'updated_at' => $created,
            ));

            foreach ($lines as $line) {
                DB::table('order_items')->insert(array(
                    'order_id' => $orderId,
                    'product_id' => $line['product']->id,
                    'variant_id' => $line['variant'] ? $line['variant']->id : null,
                    'sku' => $line['variant'] ? $line['variant']->sku : ('PRD-' . $line['product']->id),
                    'product_title' => $line['product']->title,
                    'variant_label' => $line['variant'] ? $line['variant']->label : null,
                    'unit_price' => $line['unit_price'],
                    'quantity' => $line['quantity'],
                    'line_total' => $line['line_total'],
                    'created_at' => $created,
                    'updated_at' => $created,
                ));

                DB::table('carts')->insert(array(
                    'user_id' => $user->id,
                    'product_id' => $line['product']->id,
                    'variant_id' => $line['variant'] ? $line['variant']->id : null,
                    'order_id' => $orderId,
                    'price' => $line['unit_price'],
                    'status' => 'new',
                    'quantity' => $line['quantity'],
                    'amount' => $line['line_total'],
                    'created_at' => $created,
                    'updated_at' => $created,
                ));
            }

            $histories = array(
                array('from' => null, 'to' => 'new', 'by' => $user->id, 'note' => 'Order placed via ' . strtoupper($spec['payment_method']) . '.', 'at' => $created),
            );
            if ($spec['status'] === 'process') {
                $histories[] = array('from' => 'new', 'to' => 'process', 'by' => $adminId, 'note' => 'Payment confirmed and order moved to processing.', 'at' => (clone $created)->addDay());
            } elseif ($spec['status'] === 'delivered') {
                $histories[] = array('from' => 'new', 'to' => 'process', 'by' => $adminId, 'note' => 'Order confirmed and prepared for dispatch.', 'at' => (clone $created)->addDay());
                $histories[] = array('from' => 'process', 'to' => 'delivered', 'by' => $adminId, 'note' => 'Order delivered to customer.', 'at' => (clone $created)->addDays(3));
            } elseif ($spec['status'] === 'cancel') {
                $histories[] = array('from' => 'new', 'to' => 'cancel', 'by' => $adminId, 'note' => 'Order cancelled at the customer\'s request.', 'at' => (clone $created)->addDay());
            }

            foreach ($histories as $history) {
                DB::table('order_status_histories')->insert(array(
                    'order_id' => $orderId,
                    'from_status' => $history['from'],
                    'to_status' => $history['to'],
                    'changed_by' => $history['by'],
                    'note' => $history['note'],
                    'created_at' => $history['at'],
                    'updated_at' => $history['at'],
                ));
            }
        }

        // shortcut: seeded orders treat current product stock as post-sale stock, so stock is not decremented. Upgrade if demo data needs stock reconciliation.
    }

    private function seedPostComments($now)
    {
        if (DB::table('post_comments')->exists()) {
            return;
        }

        $customerId = $this->userId('customer@chipipay.test');
        $sofiaId = $this->userId('sofia@chipipay.test');
        $marcoId = $this->userId('marco@chipipay.test');
        $adminId = DB::table('users')->where('role', 'admin')->value('id');

        $posts = DB::table('posts')->pluck('id', 'slug');

        $threads = array(
            array(
                'post' => 'five-small-upgrades-for-a-calmer-desk',
                'user' => $customerId,
                'days_ago' => 5,
                'comment' => 'The single tray for cables is the tip that stuck. My desk has stayed clear for a week, which is a record.',
                'reply' => $adminId ? array('user' => $adminId, 'days_ago' => 4, 'comment' => 'That is the one we hear about most. A tray costs almost nothing and removes the daily untangling.') : null,
            ),
            array(
                'post' => 'how-to-build-a-reading-corner-that-actually-gets-used',
                'user' => $sofiaId,
                'days_ago' => 3,
                'comment' => 'I moved my phone charger to the kitchen and finally finished a book I had been carrying around for months.',
                'reply' => null,
            ),
            array(
                'post' => 'a-simple-sunday-reset-for-the-week-ahead',
                'user' => $marcoId,
                'days_ago' => 2,
                'comment' => 'The timer is the part I needed. Without a hard stop it turns into a whole cleaning day and I skip it the next week.',
                'reply' => null,
            ),
            array(
                'post' => 'why-we-keep-the-catalog-small',
                'user' => $customerId,
                'days_ago' => 1,
                'comment' => 'This is why I keep coming back. Three options is enough, and the descriptions are actually useful.',
                'reply' => null,
            ),
        );

        foreach ($threads as $thread) {
            if (empty($thread['user']) || !isset($posts[$thread['post']])) {
                continue;
            }

            $created = (clone $now)->subDays($thread['days_ago']);
            $parentId = DB::table('post_comments')->insertGetId(array(
                'user_id' => $thread['user'],
                'post_id' => $posts[$thread['post']],
                'comment' => $thread['comment'],
                'replied_comment' => null,
                'parent_id' => null,
                'status' => 'active',
                'created_at' => $created,
                'updated_at' => $created,
            ));

            if (!empty($thread['reply'])) {
                $replyAt = (clone $now)->subDays($thread['reply']['days_ago']);
                DB::table('post_comments')->insert(array(
                    'user_id' => $thread['reply']['user'],
                    'post_id' => $posts[$thread['post']],
                    'comment' => $thread['reply']['comment'],
                    'replied_comment' => null,
                    'parent_id' => $parentId,
                    'status' => 'active',
                    'created_at' => $replyAt,
                    'updated_at' => $replyAt,
                ));
            }
        }
    }

    private function seedMessages($now)
    {
        if (DB::table('messages')->exists()) {
            return;
        }

        $messages = array(
            array(
                'name' => 'Ana Villanueva',
                'email' => 'ana.villanueva@example.com',
                'phone' => '+1 555 010 3401',
                'subject' => 'Question about the linen throw',
                'message' => 'Hi! Is the oatmeal linen throw restocked soon? I would also like to know whether it can go in the dryer on low heat.',
                'read_at' => null,
                'hours_ago' => 5,
            ),
            array(
                'name' => 'Daniel Cruz',
                'email' => 'daniel.cruz@example.com',
                'phone' => '+1 555 010 3402',
                'subject' => 'Bulk order for our studio',
                'message' => 'We are furnishing a small design studio and would like eight stoneware mugs and six notebooks. Can you arrange a single invoice and delivery to one address?',
                'read_at' => null,
                'hours_ago' => 26,
            ),
            array(
                'name' => 'Demo Customer',
                'email' => 'customer@chipipay.test',
                'phone' => '+1 555 010 2201',
                'subject' => 'Delivery timeline for ORD-DEMO-1007',
                'message' => 'Hello, could you confirm when my earbuds order will ship? I chose standard delivery and just want to make sure it arrives before the weekend.',
                'read_at' => now()->subHours(10),
                'hours_ago' => 48,
            ),
            array(
                'name' => 'Mia Chen',
                'email' => 'mia.chen@example.com',
                'phone' => '+1 555 010 3403',
                'subject' => 'Carry the cork yoga mat in store?',
                'message' => 'Is the cork yoga mat available for store pickup this week? I would like to see the texture before buying it as a gift.',
                'read_at' => now()->subDays(2),
                'hours_ago' => 72,
            ),
        );

        foreach ($messages as $message) {
            $created = (clone $now)->subHours($message['hours_ago']);
            DB::table('messages')->insert(array(
                'name' => $message['name'],
                'email' => $message['email'],
                'phone' => $message['phone'],
                'subject' => $message['subject'],
                'photo' => null,
                'message' => $message['message'],
                'read_at' => $message['read_at'],
                'created_at' => $created,
                'updated_at' => $created,
            ));
        }
    }

    private function seedNotifications($now)
    {
        if (DB::table('notifications')->exists()) {
            return;
        }

        $adminId = DB::table('users')->where('role', 'admin')->value('id');
        if (!$adminId) {
            return;
        }

        $newOrders = DB::table('orders')->where('status', 'new')->orderBy('id', 'desc')->limit(2)->get();
        foreach ($newOrders as $order) {
            DB::table('notifications')->insert(array(
                'id' => (string) Str::uuid(),
                'type' => 'App\Notifications\StatusNotification',
                'notifiable_type' => 'App\User',
                'notifiable_id' => $adminId,
                'data' => json_encode(array(
                    'title' => 'New Order Received (' . $order->order_number . ')',
                    'actionURL' => route('order.show', $order->id),
                    'fas' => 'fa-file-alt',
                )),
                'read_at' => null,
                'created_at' => $order->created_at,
                'updated_at' => $order->created_at,
            ));
        }

        $post = DB::table('posts')->orderBy('id')->first();
        if ($post) {
            DB::table('notifications')->insert(array(
                'id' => (string) Str::uuid(),
                'type' => 'App\Notifications\StatusNotification',
                'notifiable_type' => 'App\User',
                'notifiable_id' => $adminId,
                'data' => json_encode(array(
                    'title' => 'New Comment Posted',
                    'actionURL' => route('blog.detail', $post->slug),
                    'fas' => 'fas fa-comment',
                )),
                'read_at' => now()->subHours(2),
                'created_at' => (clone $now)->subHours(6),
                'updated_at' => (clone $now)->subHours(6),
            ));
        }
    }
}
