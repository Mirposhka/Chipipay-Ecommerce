<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CouponSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $now = now();

        $data = array(
            array(
                'code' => 'WELCOME10',
                'type' => 'percent',
                'value' => '10',
                'status' => 'active',
                'created_at' => $now,
                'updated_at' => $now,
            ),
            array(
                'code' => 'SAVE5',
                'type' => 'fixed',
                'value' => '5',
                'status' => 'active',
                'created_at' => $now,
                'updated_at' => $now,
            ),
        );

        DB::table('coupons')->insertOrIgnore($data);
    }
}
