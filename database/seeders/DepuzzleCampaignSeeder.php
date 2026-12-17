<?php

namespace Database\Seeders;

use App\Models\Depuzzle\Campaign;
use App\Models\Depuzzle\LogoPiece;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class DepuzzleCampaignSeeder extends Seeder
{
    public function run(): void
    {
        $campaign = Campaign::updateOrCreate(
            ['slug' => 'demo-depuzzle'],
            [
                'name'         => 'Demo De-Puzzle',
                'name_en'      => 'Demo De-Puzzle',
                'name_ar'      => 'لعبة البازل التجريبية',
                'max_attempts' => 2,
                'is_active'    => true,
                'starts_at'    => null,
                'ends_at'      => null,
            ],
        );

        /* --- Reward options --- */
        $campaign->pieces()->delete();

        $rewardOptions = [
            [
                'label'                => 'Reward A',
                'discount_percentage'  => 10,
                'bonus_type'           => 'none',
                'bonus_payload'        => null,
                'bonus_description_en' => null,
                'bonus_description_ar' => null,
                'sort_order'           => 1,
            ],
            [
                'label'                => 'Reward B',
                'discount_percentage'  => 25,
                'bonus_type'           => 'video',
                'bonus_payload'        => ['url' => 'https://example.com/bonus-video'],
                'bonus_description_en' => 'Free marketing strategy video',
                'bonus_description_ar' => 'فيديو مجاني عن استراتيجيات التسويق',
                'sort_order'           => 2,
            ],
            [
                'label'                => 'Reward C',
                'discount_percentage'  => 50,
                'bonus_type'           => 'coupon',
                'bonus_payload'        => ['code' => 'DEPUZZLE50'],
                'bonus_description_en' => 'Coupon code: DEPUZZLE50',
                'bonus_description_ar' => 'كود خصم: DEPUZZLE50',
                'sort_order'           => 3,
            ],
        ];
        foreach ($rewardOptions as $r) {
            $campaign->pieces()->create($r + ['is_active' => true]);
        }

        /* --- Logo pieces (3 SVG placeholders, middle one is missing) --- */
        $campaign->logoPieces()->delete();

        $disk = Storage::disk('public');
        $disk->makeDirectory('depuzzle/logo-pieces');

        $colors = [
            1 => ['#062842', 'A'],
            2 => ['#c3622a', 'B'],
            3 => ['#c3622a', 'C'],
        ];
        $missingPosition = 2;

        foreach ($colors as $position => [$color, $label]) {
            $svg = $this->makeSvgPiece($color, $label, $position);
            $relativePath = "depuzzle/logo-pieces/demo-{$position}.svg";
            $disk->put($relativePath, $svg);

            LogoPiece::create([
                'campaign_id' => $campaign->id,
                'position'    => $position,
                'asset_path'  => $relativePath,
                'is_missing'  => $position === $missingPosition,
            ]);
        }
    }

    private function makeSvgPiece(string $hexColor, string $label, int $position): string
    {
        $textColor = $hexColor === '#c3622a' ? '#062842' : '#ffffff';
        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 200">
  <rect width="200" height="200" rx="24" fill="{$hexColor}"/>
  <text x="100" y="112" font-family="system-ui, sans-serif" font-size="72"
        font-weight="800" fill="{$textColor}" text-anchor="middle">{$label}</text>
  <text x="100" y="165" font-family="system-ui, sans-serif" font-size="16"
        fill="{$textColor}" opacity="0.75" text-anchor="middle">piece {$position}</text>
</svg>
SVG;
    }
}
