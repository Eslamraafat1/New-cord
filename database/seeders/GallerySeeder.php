<?php

namespace Database\Seeders;

use App\Models\Gallery;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $galleries = [
            [
                'title' => 'first',
                'image' => 'gallery-1.jpg',
            ],
            [
                'title' => 'second',
                'image' => 'gallery-2.jpg',
            ],
            [
                'title' => 'third',
                'image' => 'gallery-3.jpg',
            ],
            [
                'title' => 'fourth',
                'image' => 'gallery-4.jpg',
            ],
            [
                'title' => 'fourth',
                'image' => 'gallery-5.jpg',
            ],
            [
                'title' => 'six image',
                'image' => 'gallery-6.jpg',
            ]
        ];


        foreach ($galleries as $gallery){

            $create_gallery = $gallery;

            if(isset($gallery['image']))
                unset($gallery['image']);

            $gallery = Gallery::create($gallery);

            if(isset($create_gallery['image']))
                $gallery->addMedia(public_path('assets/seeder_images/galleries/' . $create_gallery['image']))
                    ->preservingOriginal()
                    ->toMediaCollection('gallery_image');
        }
    }
}
