<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $categories = [
            [
                'name' => 'WPC',
                'image' => 'wpc_door.png',
            ],
            [
                'name' => 'UPVC',
                'image' => 'upvc_window.png',
            ]
        ];


        foreach ($categories as $category){

            $create_category = $category;

            if(isset($category['image']))
                unset($category['image']);

            $category = Category::create($category);


            if(isset($create_category['image']))
                $category->addMedia(public_path('assets/seeder_images/categories/' . $create_category['image']))
                    ->preservingOriginal()
                    ->toMediaCollection('category_image');

        }
    }
}
