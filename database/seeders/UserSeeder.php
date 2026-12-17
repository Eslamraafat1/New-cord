<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        User::create([
            'name' => 'user admin',
            'username' => 'admin',
            'phone' => '01030692151',
            'email' => 'admin@admin.com',
            'hidden' => 1,
            'password' => '12345678',
        ]);
    }
}
