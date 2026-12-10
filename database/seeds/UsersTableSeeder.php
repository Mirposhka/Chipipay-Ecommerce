<?php

use Illuminate\Database\Seeder;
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
        $data=array(
            array(
                'name'=>'CodeAstro',
                'email'=>'admin@mail.com',
                'password'=>'$2y$12$j9/4H.zFYI7Xb3ReOemaMOArGz7C88ID8s3BGAaYk4DlrI4M71WAW',
                'role'=>'admin',
                'status'=>'active'
            ),
            array(
                'name'=>'Customer A',
                'email'=>'customer@mail.com',
                'password'=>'$2y$12$j9/4H.zFYI7Xb3ReOemaMOArGz7C88ID8s3BGAaYk4DlrI4M71WAW',
                'role'=>'user',
                'status'=>'active'
            ),
        );

        DB::table('users')->insert($data);
    }
}
