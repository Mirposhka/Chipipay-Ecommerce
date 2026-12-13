<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $password = Hash::make('password');

        $data = array(
            array(
                'name' => 'ChiPipay Admin',
                'email' => 'admin@chipipay.test',
                'password' => $password,
                'role' => 'admin',
                'status' => 'active'
            ),
            array(
                'name' => 'Demo Customer',
                'email' => 'customer@chipipay.test',
                'password' => $password,
                'role' => 'user',
                'status' => 'active'
            ),
            array(
                'name' => 'Sofia Reyes',
                'email' => 'sofia@chipipay.test',
                'password' => $password,
                'role' => 'user',
                'status' => 'active'
            ),
            array(
                'name' => 'Marco Santos',
                'email' => 'marco@chipipay.test',
                'password' => $password,
                'role' => 'user',
                'status' => 'active'
            ),
        );

        DB::table('users')->insertOrIgnore($data);

        // Keep existing demo accounts from earlier seeds consistent.
        DB::table('users')->whereNull('created_at')->update(array(
            'created_at' => now(),
            'updated_at' => now(),
        ));
    }
}
