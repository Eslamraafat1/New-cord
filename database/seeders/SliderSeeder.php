<?php

namespace Database\Seeders;

use App\Models\Slider;;
use Illuminate\Database\Seeder;

class SliderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $sliders = [
            [
                'title'  => 'شركة وان للصناعة',
                'description'  => 'شركة وان متخصصة في تصنيع منتجات نوافذ وابواب UPVC',
                'image' => 'sLider_door.png',
                'background_image' => 'slider_door_background.jpg'
            ],
            [
                'title'  => 'شركة وان للصناعة',
                'description'  => 'نضمن عند اختيارك وان منتجات متينة وقوية',
                'image' => 'slider_window.png',
                'background_image' => 'slider_window_background.jpg'
            ]
        ];


        foreach ($sliders as $slider){

            $create_slider = $slider;

            if(isset($slider['image']))
                unset($slider['image']);

            if(isset($slider['background_image']))
                unset($slider['background_image']);

            $slider = Slider::create($slider);

            if(isset($create_slider['image']))
                $slider->addMedia(public_path('assets/seeder_images/sliders/' . $create_slider['image']))
                    ->preservingOriginal()
                    ->toMediaCollection('slider_image');

            if(isset($create_slider['background_image']))
                $slider->addMedia(public_path('assets/seeder_images/sliders/' . $create_slider['background_image']))
                    ->preservingOriginal()
                    ->toMediaCollection('slider_background_image');
        }
    }
}
