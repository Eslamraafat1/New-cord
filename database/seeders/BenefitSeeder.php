<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Benefit;
use Illuminate\Database\Seeder;

class BenefitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $benefits = [
            [
                'image' => 'anti_insect_icon.png',
                'title' => 'آمنة من الحشرات',
                'description' => 'منتجاتنا آمنة من دخول الحشرات آليها أو تآكلها او نفوذ الحشرات من خلالها.'
            ],
            [
                'image' => 'isolutions_for_noise.png',
                'title' => 'عزل كامل',
                'description' => 'منتجاتنا تتميز بأنها عازلة للحرارة والبرودة، وعازلة للضوضاء.'
            ],
            [
                'image' => 'high_quality_icon.png',
                'title' => 'عمر افتراضي طويل',
                'description' => 'تمتاز أبواب ونوافذ وان المصنعة من UPVC & WPC بأنها ذات عمر افتراضي طويل يصل إلى 50 عام.'
            ],
            [
                'image' => 'isolutions_for_noise.png',
                'title' => 'أمان من الحرائق',
                'description' => 'منتجاتنا آمنة ضد الحرائق والحرارة بشكل كامل.'
            ],
            [
                'image' => 'water_proof_icon.png',
                'title' => 'مانعة تسريبات',
                'description' => 'منتجاتنا مانعة لتسرب الماء والأتربة من خلالها.'
            ]
        ];


        foreach ($benefits as $benefit){

            $create_benefit = $benefit;

            if(isset($benefit['image']))
                unset($benefit['image']);

            $benefit = Benefit::create($benefit);

            if(isset($create_benefit['image']))
                $benefit->addMedia(public_path('assets/seeder_images/benefits/' . $create_benefit['image']))
                    ->preservingOriginal()
                    ->toMediaCollection('benefit_image');
        }
    }
}
