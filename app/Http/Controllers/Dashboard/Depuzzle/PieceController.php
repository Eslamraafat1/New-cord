<?php

namespace App\Http\Controllers\Dashboard\Depuzzle;

use App\Http\Controllers\Controller;
use App\Models\Depuzzle\Campaign;
use App\Models\Depuzzle\Piece;
use Illuminate\Http\Request;

class PieceController extends Controller
{
    public function store(Request $request, Campaign $campaign)
    {
        $data = $this->validateData($request);
        $data['campaign_id'] = $campaign->id;
        Piece::create($data);

        return redirect()
            ->route('dashboard.depuzzle.campaigns.edit', $campaign)
            ->with('success', 'Piece added.');
    }

    public function update(Request $request, Campaign $campaign, Piece $piece)
    {
        abort_unless($piece->campaign_id === $campaign->id, 404);

        $data = $this->validateData($request);
        $piece->update($data);

        return redirect()
            ->route('dashboard.depuzzle.campaigns.edit', $campaign)
            ->with('success', 'Piece updated.');
    }

    public function destroy(Campaign $campaign, Piece $piece)
    {
        abort_unless($piece->campaign_id === $campaign->id, 404);
        $piece->delete();

        return redirect()
            ->route('dashboard.depuzzle.campaigns.edit', $campaign)
            ->with('success', 'Piece removed.');
    }

    private function validateData(Request $request): array
    {
        $data = $request->validate([
            'label'                => ['required', 'string', 'max:64'],
            'discount_percentage'  => ['required', 'integer', 'min:0', 'max:100'],
            'bonus_type'           => ['required', 'in:none,video,ebook,coupon,free_service'],
            'bonus_description_en' => ['nullable', 'string', 'max:500'],
            'bonus_description_ar' => ['nullable', 'string', 'max:500'],
            'bonus_url'            => ['nullable', 'url', 'max:500'],
            'bonus_code'           => ['nullable', 'string', 'max:120'],
            'sort_order'           => ['nullable', 'integer', 'min:0', 'max:255'],
            'is_active'            => ['sometimes', 'boolean'],
        ]);

        $payload = [];
        if (! empty($data['bonus_url']))  $payload['url']  = $data['bonus_url'];
        if (! empty($data['bonus_code'])) $payload['code'] = $data['bonus_code'];

        return [
            'label'                => $data['label'],
            'discount_percentage'  => $data['discount_percentage'],
            'bonus_type'           => $data['bonus_type'],
            'bonus_payload'        => $payload ?: null,
            'bonus_description_en' => $data['bonus_description_en'] ?? null,
            'bonus_description_ar' => $data['bonus_description_ar'] ?? null,
            'sort_order'           => $data['sort_order'] ?? 0,
            'is_active'            => (bool) $request->input('is_active', true),
        ];
    }
}
