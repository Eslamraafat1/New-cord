<?php

namespace App\Http\Controllers\Dashboard\Depuzzle;

use App\Http\Controllers\Controller;
use App\Models\Depuzzle\Campaign;
use App\Models\Depuzzle\LogoPiece;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class LogoPieceController extends Controller
{
    public function save(Request $request, Campaign $campaign)
    {
        $request->validate([
            'pieces'             => ['required', 'array', 'size:3'],
            'pieces.*.position'  => ['required', 'integer', 'min:1', 'max:3'],
            'pieces.*.image'     => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp,svg', 'max:12288'],
            'missing_position'   => ['required', 'integer', 'min:1', 'max:3'],
        ]);

        $positions = collect($request->input('pieces'))
            ->pluck('position')
            ->map(fn ($v) => (int) $v)
            ->sort()
            ->values()
            ->all();
        if ($positions !== [1, 2, 3]) {
            return back()
                ->with('error', 'Pieces must cover positions 1, 2, and 3 exactly.')
                ->withInput();
        }

        $missingPosition = (int) $request->input('missing_position');

        DB::transaction(function () use ($request, $campaign, $missingPosition) {
            foreach ($request->input('pieces') as $index => $row) {
                $position = (int) $row['position'];
                $existing = $campaign->logoPieces()->where('position', $position)->first();

                $assetPath = $existing?->asset_path;

                if ($request->hasFile("pieces.{$index}.image")) {
                    if ($existing?->asset_path) {
                        Storage::disk('public')->delete($existing->asset_path);
                    }
                    $assetPath = $request->file("pieces.{$index}.image")->store('depuzzle/logo-pieces', 'public');
                }

                if (! $assetPath) {
                    continue;
                }

                LogoPiece::updateOrCreate(
                    ['campaign_id' => $campaign->id, 'position' => $position],
                    [
                        'asset_path' => $assetPath,
                        'is_missing' => $position === $missingPosition,
                    ],
                );
            }

            $campaign->logoPieces()->update(['is_missing' => false]);
            $campaign->logoPieces()->where('position', $missingPosition)->update(['is_missing' => true]);
        });

        return redirect()
            ->route('dashboard.depuzzle.campaigns.edit', $campaign)
            ->with('success', 'Logo pieces saved.');
    }
}
