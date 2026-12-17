<?php

namespace Database\Seeders;

use App\Models\ContactUs;
use Illuminate\Database\Seeder;

class ContactUsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        ContactUs::create([
            'name' => 'mohamed nagi',
            'phone' => '01116232128',
            'email' => 'admin@admin.com',
            'message' => 'انا معجب بالموقع جدا',
        ]);
    }
}
