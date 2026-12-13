<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DemoContentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        if (DB::table('products')->exists()) {
            return;
        }

        $now = now();

        $categories = array(
            'home-living' => array(
                'title' => 'Home & Living',
                'summary' => 'Warm, useful pieces for the rooms you actually live in.',
                'photo' => '/storage/photos/1/categories/home-living.svg',
            ),
            'tech-accessories' => array(
                'title' => 'Tech Accessories',
                'summary' => 'Small upgrades that make your desk and commute work better.',
                'photo' => '/storage/photos/1/categories/tech-accessories.svg',
            ),
            'wellness' => array(
                'title' => 'Wellness',
                'summary' => 'Simple tools for slower mornings and steadier routines.',
                'photo' => '/storage/photos/1/categories/wellness.svg',
            ),
            'stationery' => array(
                'title' => 'Stationery',
                'summary' => 'Paper, pens, and desk goods worth reaching for.',
                'photo' => '/storage/photos/1/categories/stationery.svg',
            ),
        );

        $catIds = array();
        foreach ($categories as $slug => $category) {
            $catIds[$slug] = DB::table('categories')->insertGetId(array(
                'title' => $category['title'],
                'slug' => $slug,
                'summary' => $category['summary'],
                'photo' => $category['photo'],
                'is_parent' => 1,
                'parent_id' => null,
                'added_by' => 1,
                'status' => 'active',
                'created_at' => $now,
                'updated_at' => $now,
            ));
        }

        $brands = array(
            'chipipay-basics' => 'ChiPipay Basics',
            'hearth-and-loom' => 'Hearth & Loom',
            'northline-audio' => 'Northline Audio',
            'daybreak-goods' => 'Daybreak Goods',
            'paper-trail' => 'Paper Trail',
        );

        $brandIds = array();
        foreach ($brands as $slug => $title) {
            $brandIds[$slug] = DB::table('brands')->insertGetId(array(
                'title' => $title,
                'slug' => $slug,
                'status' => 'active',
                'created_at' => $now,
                'updated_at' => $now,
            ));
        }

        $products = array(
            array(
                'title' => 'Stoneware Mug',
                'slug' => 'stoneware-mug',
                'category' => 'home-living',
                'brand' => 'chipipay-basics',
                'summary' => 'A heavy, comfortable mug for the first coffee of the day.',
                'description' => '<p>Made from durable stoneware with a soft matte glaze, this 350 ml mug keeps heat well and feels balanced in the hand. The wide handle fits a full grip, and the rim is shaped for easy sipping.</p><p>Dishwasher and microwave safe. Each piece has slight tonal variation from the kiln.</p>',
                'photo' => '/storage/photos/1/products/stoneware-mug.svg',
                'stock' => 42,
                'price' => 495.00,
                'discount' => 0,
                'condition' => 'new',
                'is_featured' => 0,
                'days_ago' => 9,
            ),
            array(
                'title' => 'Washed Linen Throw',
                'slug' => 'washed-linen-throw',
                'category' => 'home-living',
                'brand' => 'hearth-and-loom',
                'summary' => 'A breathable linen throw that gets softer with every wash.',
                'description' => '<p>Woven from 100% European linen and garment-washed for a relaxed drape. It is warm without feeling heavy, which makes it useful across seasons — over a sofa, at the end of a bed, or outside on cool evenings.</p><p>130 × 170 cm. Machine wash cold, line dry.</p>',
                'photo' => '/storage/photos/1/products/linen-throw.svg',
                'stock' => 18,
                'price' => 1850.00,
                'discount' => 15,
                'condition' => 'hot',
                'is_featured' => 1,
                'days_ago' => 8,
            ),
            array(
                'title' => 'Cedar & Citrus Candle',
                'slug' => 'cedar-citrus-candle',
                'category' => 'home-living',
                'brand' => 'hearth-and-loom',
                'summary' => 'A clean-burning soy candle with cedar, orange peel, and a little smoke.',
                'description' => '<p>Hand-poured soy wax with a cotton wick and a reusable amber glass jar. The scent is dry and woody rather than sweet: cedarwood, bitter orange, and a trace of smoked vetiver.</p><p>45–50 hour burn time. Trim the wick to 5 mm before each use.</p>',
                'photo' => '/storage/photos/1/products/cedar-citrus-candle.svg',
                'stock' => 35,
                'price' => 680.00,
                'discount' => 0,
                'condition' => 'new',
                'is_featured' => 0,
                'days_ago' => 7,
            ),
            array(
                'title' => 'Wireless Earbuds',
                'slug' => 'wireless-earbuds',
                'category' => 'tech-accessories',
                'brand' => 'northline-audio',
                'summary' => 'Compact earbuds for calls, commutes, and focused work.',
                'description' => '<p>Balanced sound, clear call audio, and a pocketable charging case. Touch controls handle playback and calls without reaching for your phone.</p><p>Up to 6 hours per charge, 24 hours with the case. USB-C charging. Bluetooth 5.3.</p>',
                'photo' => '/storage/photos/1/products/wireless-earbuds.svg',
                'stock' => 26,
                'price' => 2290.00,
                'discount' => 10,
                'condition' => 'hot',
                'is_featured' => 1,
                'days_ago' => 6,
            ),
            array(
                'title' => 'Walnut Charging Stand',
                'slug' => 'walnut-charging-stand',
                'category' => 'tech-accessories',
                'brand' => 'northline-audio',
                'summary' => 'A weighted walnut stand that keeps your phone upright and charged.',
                'description' => '<p>Solid walnut with a soft felt base, sized for phones with or without a slim case. The angled back keeps the screen visible for calls and recipes while the wireless coil charges at up to 15 W.</p><p>Includes a 1.5 m braided USB-C cable. Adapter not included.</p>',
                'photo' => '/storage/photos/1/products/walnut-charging-stand.svg',
                'stock' => 21,
                'price' => 1290.00,
                'discount' => 0,
                'condition' => 'new',
                'is_featured' => 0,
                'days_ago' => 5,
            ),
            array(
                'title' => 'Insulated Water Bottle',
                'slug' => 'insulated-water-bottle',
                'category' => 'wellness',
                'brand' => 'daybreak-goods',
                'summary' => 'A 750 ml bottle that keeps water cold through a long day.',
                'description' => '<p>Double-wall stainless steel with a powder-coated finish that stays grippy when wet. The wide mouth takes ice cubes and fits a standard brush; the screw cap seals without a plastic aftertaste.</p><p>750 ml. Cold for 24 hours, hot for 12. Hand wash the cap, bottle is dishwasher safe.</p>',
                'photo' => '/storage/photos/1/products/insulated-water-bottle.svg',
                'stock' => 54,
                'price' => 890.00,
                'discount' => 0,
                'condition' => 'hot',
                'is_featured' => 0,
                'days_ago' => 4,
            ),
            array(
                'title' => 'Cork Yoga Mat',
                'slug' => 'cork-yoga-mat',
                'category' => 'wellness',
                'brand' => 'daybreak-goods',
                'summary' => 'A natural cork surface with a non-slip rubber base.',
                'description' => '<p>Cork gets grippier as it absorbs a little moisture, which makes this mat feel secure during longer flows. The rubber base keeps it flat on hardwood and tile.</p><p>183 × 61 cm, 4.5 mm thick. Includes a cotton carry strap. Wipe with a damp cloth; air dry fully.</p>',
                'photo' => '/storage/photos/1/products/cork-yoga-mat.svg',
                'stock' => 14,
                'price' => 1650.00,
                'discount' => 12,
                'condition' => 'new',
                'is_featured' => 0,
                'days_ago' => 3,
            ),
            array(
                'title' => 'Lined Hardcover Notebook',
                'slug' => 'lined-hardcover-notebook',
                'category' => 'stationery',
                'brand' => 'paper-trail',
                'summary' => 'A lay-flat notebook with cream paper and a sturdy cloth cover.',
                'description' => '<p>192 ruled pages on 100 gsm cream paper, stitched so the book opens flat. The cloth cover wipes clean, and the back pocket holds receipts, cards, or loose notes.</p><p>A5 size. 6 mm rule. Ribbon marker and elastic closure included.</p>',
                'photo' => '/storage/photos/1/products/lined-notebook.svg',
                'stock' => 60,
                'price' => 420.00,
                'discount' => 0,
                'condition' => 'new',
                'is_featured' => 0,
                'days_ago' => 2,
            ),
        );

        foreach ($products as $product) {
            $created = (clone $now)->subDays($product['days_ago']);
            DB::table('products')->insert(array(
                'title' => $product['title'],
                'slug' => $product['slug'],
                'summary' => $product['summary'],
                'description' => $product['description'],
                'photo' => $product['photo'],
                'stock' => $product['stock'],
                'size' => 'One size',
                'condition' => $product['condition'],
                'status' => 'active',
                'price' => $product['price'],
                'discount' => $product['discount'],
                'is_featured' => $product['is_featured'],
                'cat_id' => $catIds[$product['category']],
                'child_cat_id' => null,
                'brand_id' => $brandIds[$product['brand']],
                'created_at' => $created,
                'updated_at' => $created,
            ));
        }

        $productIds = DB::table('products')->pluck('id', 'slug');

        // Seed SKU variants for select multi-option products
        $demoVariants = [
            'washed-linen-throw' => [
                ['sku' => 'LTH-OAT-STD', 'label' => 'Oatmeal / Standard', 'price_override' => null, 'stock' => 10],
                ['sku' => 'LTH-COB-STD', 'label' => 'Cobalt / Standard', 'price_override' => 1990.00, 'stock' => 8],
            ],
            'insulated-water-bottle' => [
                ['sku' => 'IWB-500-BLK', 'label' => '500 ml / Matte Black', 'price_override' => 790.00, 'stock' => 24],
                ['sku' => 'IWB-750-COB', 'label' => '750 ml / Cobalt Blue', 'price_override' => 890.00, 'stock' => 30],
            ],
            'stoneware-mug' => [
                ['sku' => 'MUG-350-CRM', 'label' => '350 ml / Warm Cream', 'price_override' => null, 'stock' => 22],
                ['sku' => 'MUG-350-SL8', 'label' => '350 ml / Charcoal', 'price_override' => 540.00, 'stock' => 20],
            ],
        ];

        foreach ($demoVariants as $slug => $rows) {
            if (!isset($productIds[$slug])) {
                continue;
            }
            foreach ($rows as $row) {
                DB::table('product_variants')->insert([
                    'product_id' => $productIds[$slug],
                    'sku' => $row['sku'],
                    'label' => $row['label'],
                    'price_override' => $row['price_override'],
                    'stock' => $row['stock'],
                    'status' => 'active',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        DB::table('shippings')->insert(array(
            array(
                'type' => 'Standard Delivery (Metro)',
                'price' => 85.00,
                'status' => 'active',
                'created_at' => $now,
                'updated_at' => $now,
            ),
            array(
                'type' => 'Express Same-Day Delivery',
                'price' => 180.00,
                'status' => 'active',
                'created_at' => $now,
                'updated_at' => $now,
            ),
            array(
                'type' => 'Store Pickup',
                'price' => 0.00,
                'status' => 'active',
                'created_at' => $now,
                'updated_at' => $now,
            ),
        ));

        $postCategories = array(
            'guides' => 'Guides',
            'routines' => 'Routines',
            'studio-notes' => 'Studio Notes',
        );
        $postCatIds = array();
        foreach ($postCategories as $slug => $title) {
            $postCatIds[$slug] = DB::table('post_categories')->insertGetId(array(
                'title' => $title,
                'slug' => $slug,
                'status' => 'active',
                'created_at' => $now,
                'updated_at' => $now,
            ));
        }

        $postTags = array(
            'desk' => 'Desk',
            'home' => 'Home',
            'wellness' => 'Wellness',
            'chipipay' => 'ChiPipay',
        );
        $postTagIds = array();
        foreach ($postTags as $slug => $title) {
            $postTagIds[$slug] = DB::table('post_tags')->insertGetId(array(
                'title' => $title,
                'slug' => $slug,
                'status' => 'active',
                'created_at' => $now,
                'updated_at' => $now,
            ));
        }

        $posts = array(
            array(
                'title' => 'Five small upgrades for a calmer desk',
                'slug' => 'five-small-upgrades-for-a-calmer-desk',
                'summary' => 'You do not need a full office makeover. These five changes do most of the work.',
                'description' => '<p>A calmer desk is less about buying a new setup and more about removing friction. Start with the surface in front of you, then add only what earns its place.</p><h3>1. Clear the landing zone</h3><p>Keep one empty area roughly the size of a sheet of paper. That is where mail, keys, and the random things that arrive during the day go — and where they get dealt with at the end of the day.</p><h3>2. Put a light where your hands are</h3><p>An adjustable lamp aimed at the work surface is more useful than a bright ceiling light behind you. It reduces shadows on paper and keeps the screen from becoming the only light source in the room.</p><h3>3. Give cables a home</h3><p>A single tray or clip at the back edge of the desk stops cables from drifting across the surface. Coil the ones you use daily; store the rest.</p><h3>4. Keep one notebook open</h3><p>A notebook only helps if it is already open. Use it for the next three things, not for a perfect system. Close the loop at the end of the day.</p><h3>5. Add one thing you actually like</h3><p>A mug, a plant, a photograph. The desk is a place you sit for hours; a small object that makes you pause is not clutter if it earns the space.</p>',
                'quote' => 'A calmer desk starts with one clear surface, not a new shopping list.',
                'photo' => '/storage/photos/1/products/lined-notebook.svg',
                'tags' => 'desk,home',
                'category' => 'guides',
                'tag' => 'desk',
                'days_ago' => 6,
            ),
            array(
                'title' => 'How to build a reading corner that actually gets used',
                'slug' => 'how-to-build-a-reading-corner-that-actually-gets-used',
                'summary' => 'A good reading corner is mostly a comfortable chair, decent light, and a reason to leave your phone somewhere else.',
                'description' => '<p>Reading corners fail for a simple reason: they are designed to look good in photographs, not to be used at 9 p.m. when you are tired. Build the corner around the habit instead.</p><h3>Start with the chair</h3><p>Pick a chair you can sit in for thirty minutes without shifting. A wide seat and armrests matter more than the shape. If it is not comfortable, the corner will become decoration.</p><h3>Light the page, not the room</h3><p>A floor lamp behind one shoulder is usually enough. The light should reach the page without shining into your eyes. A warm bulb is easier on the eyes at night.</p><h3>Keep a throw within reach</h3><p>Small comfort matters. A light throw makes the corner usable in cooler months without turning up the thermostat.</p><h3>Put the phone in another room</h3><p>This is the part that actually works. If the phone is within reach, the book loses. Charge it somewhere else and keep a small basket for the things you carry in your pockets.</p><h3>Leave a book open</h3><p>A book lying face-down on the armrest is a better invitation than a perfectly arranged shelf. Keep the next read visible.</p>',
                'quote' => 'The corner gets used when the phone is somewhere else.',
                'photo' => '/storage/photos/1/products/linen-throw.svg',
                'tags' => 'home',
                'category' => 'guides',
                'tag' => 'home',
                'days_ago' => 4,
            ),
            array(
                'title' => 'A simple Sunday reset for the week ahead',
                'slug' => 'a-simple-sunday-reset-for-the-week-ahead',
                'summary' => 'Twenty focused minutes on Sunday can make the rest of the week feel less crowded.',
                'description' => '<p>This is not a cleaning schedule. It is a short reset that removes the small decisions that pile up on Monday morning.</p><h3>1. Clear the sink</h3><p>Empty the dishwasher, wash what is left, and wipe the counters. A clear kitchen makes the first meal of the week easier.</p><h3>2. Put one load of laundry away</h3><p>Not all of it. One load, folded and put away, is enough to take the edge off the week.</p><h3>3. Reset your desk</h3><p>Throw away receipts, return stray cups, and write down the first three tasks for Monday. Leave the notebook open.</p><h3>4. Pick two easy meals</h3><p>Choose meals you can make without thinking. Buy the ingredients on Sunday or Monday, not the same day you need them.</p><h3>5. Stop when the timer ends</h3><p>Twenty minutes is the point. The reset is meant to reduce friction, not become another project. When the timer goes, make tea and leave the rest for tomorrow.</p>',
                'quote' => 'A short reset on Sunday is worth more than a perfect plan you never start.',
                'photo' => '/storage/photos/1/products/cedar-citrus-candle.svg',
                'tags' => 'wellness,home',
                'category' => 'routines',
                'tag' => 'wellness',
                'days_ago' => 2,
            ),
            array(
                'title' => 'Why we keep the catalog small',
                'slug' => 'why-we-keep-the-catalog-small',
                'summary' => 'A short catalog is not a limitation. It is the product.',
                'description' => '<p>Most online stores grow by adding more. More categories, more colors, more variations, more reasons to scroll. We take the opposite approach: a small set of things we can stand behind.</p><p>A shorter catalog means we can describe each item properly, keep stock accurate, and pack an order without guessing. It also means you can compare three options instead of thirty.</p><p>When something stops earning its place, we remove it. When we add something, it has to solve a real problem in the same rooms and routines as the rest of the store.</p><p>That is the whole idea behind ChiPipay: fewer things, chosen carefully, used often.</p>',
                'quote' => 'Fewer things, chosen carefully, used often.',
                'photo' => '/storage/photos/1/products/stoneware-mug.svg',
                'tags' => 'chipipay',
                'category' => 'studio-notes',
                'tag' => 'chipipay',
                'days_ago' => 1,
            ),
        );

        foreach ($posts as $post) {
            $created = (clone $now)->subDays($post['days_ago']);
            DB::table('posts')->insert(array(
                'title' => $post['title'],
                'slug' => $post['slug'],
                'summary' => $post['summary'],
                'description' => $post['description'],
                'quote' => $post['quote'],
                'photo' => $post['photo'],
                'tags' => $post['tags'],
                'post_cat_id' => $postCatIds[$post['category']],
                'post_tag_id' => $postTagIds[$post['tag']],
                'added_by' => 1,
                'status' => 'active',
                'created_at' => $created,
                'updated_at' => $created,
            ));
        }

        $customerId = DB::table('users')->where('email', 'customer@chipipay.test')->value('id');
        if ($customerId) {
            $reviews = array(
                array('product' => 'stoneware-mug', 'rate' => 5, 'review' => 'The weight is right and the glaze has held up in the dishwasher.'),
                array('product' => 'washed-linen-throw', 'rate' => 5, 'review' => 'Soft after the first wash and not at all scratchy. It lives on the sofa now.'),
                array('product' => 'wireless-earbuds', 'rate' => 4, 'review' => 'Calls are clear and the case is small enough for a jacket pocket. Bass is modest.'),
                array('product' => 'insulated-water-bottle', 'rate' => 5, 'review' => 'Ice is still there at the end of a workday. No leaks in a bag.'),
            );

            foreach ($reviews as $review) {
                DB::table('product_reviews')->insert(array(
                    'user_id' => $customerId,
                    'product_id' => $productIds[$review['product']],
                    'rate' => $review['rate'],
                    'review' => $review['review'],
                    'status' => 'active',
                    'created_at' => $now,
                    'updated_at' => $now,
                ));
            }
        }
    }
}
