<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        if (DB::table('settings')->exists()) {
            return;
        }

        $data = array(
            'description' => "ChiPipay is a small everyday-goods store built around a simple idea: the things you use daily should be well made, fairly priced, and easy to live with.\n\nWe keep the catalog tight — a few thoughtful picks for the home, your desk, and your routine — so choosing takes less time and returns are rare. Every order is packed by hand and tracked from our door to yours.",
            'short_des' => "Thoughtful everyday essentials for home, desk, and routine. A tight catalog, fair prices, and delivery you can count on.",
            'photo' => "/storage/photos/1/products/linen-throw.svg",
            'logo' => "/images/logo.png",
            'address' => "18 Harbor Lane, Unit 3, Portside",
            'email' => "support@chipipay.com",
            'phone' => "+1 555 010 1234",
            'created_at' => now(),
            'updated_at' => now(),
        );
        DB::table('settings')->insert($data);
    }
}
