<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $products = [
            [
                'name' => 'الباب الاول',
                'image' => 'product1.jpg',
                'category_id' => 1
            ],
            [
                'name' => 'الباب الثاني',
                'image' => 'product2.jpg',
                'category_id' => 1
            ],
            [
                'name' => 'الباب الثالث',
                'image' => 'product3.jpg',
                'category_id' => 1
            ],
            [
                'name' => 'الشباك الاول',
                'image' => 'product2.jpg',
                'category_id' => 2
            ],
            [
                'name' => 'الشباك الثاني',
                'image' => 'product1.jpg',
                'category_id' => 2
            ],
            [
                'name' => 'الشباك الثالث',
                'image' => 'product3.jpg',
                'category_id' => 2
            ]
        ];


        foreach ($products as $product){

            $create_product = $product;

            if(isset($product['image']))
                unset($product['image']);

            $product = Product::create($product);

            if(isset($create_product['image']))
                $product->addMedia(public_path('assets/seeder_images/products/' . $create_product['image']))
                    ->preservingOriginal()
                    ->toMediaCollection('product_image');
        }
    }
}
