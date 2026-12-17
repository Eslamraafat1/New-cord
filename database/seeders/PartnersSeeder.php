<?php

namespace Database\Seeders;

use App\Models\Partner;
use Illuminate\Database\Seeder;

class PartnersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $partners = [
            [
                'name' => 'anjum',
                'image' => 'anjum.jpeg',
            ],
            [
                'name' => 'makeen',
                'image' => 'makeen.jpeg',
            ],
            [
                'name' => 'ministry of health',
                'image' => 'ministry_of_health.jpeg',
            ],
            [
                'name' => 'ministry of housing',
                'image' => 'ministry_of_housing.jpeg',
            ],
            [
                'name' => 'ministry of interior',
                'image' => 'ministry_of_interior.jpeg',
            ],
            [
                'name' => 'ministry of municipal and rural affairs',
                'image' => 'ministry_of_municipal_and_rural_affairs.jpeg',
            ],
            [
                'name' => 'ministry of municipal and rural affairs for housing',
                'image' => 'ministry_of_municipal_and_rural_affairs_for_housing.jpeg',
            ],
            [
                'name' => 'nhc',
                'image' => 'nhc.jpeg',
            ],
            [
                'name' => 'ridah helth',
                'image' => 'ridah_helth.jpeg',
            ],
            [
                'name' => 'riyadh',
                'image' => 'riyadh.jpeg',
            ],
            [
                'name' => 'seven plus',
                'image' => 'seven_plus.jpeg',
            ],
        ];


        foreach ($partners as $partner){

            $create_partner = $partner;

            if(isset($partner['image']))
                unset($partner['image']);

            $partner = Partner::create($partner);

            if(isset($create_partner['image']))
                $partner->addMedia(public_path('assets/seeder_images/partners/' . $create_partner['image']))
                    ->preservingOriginal()
                    ->toMediaCollection('partner_image');
        }
    }
}
