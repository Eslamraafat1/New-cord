<?php

namespace App\Http\Controllers\Dashboard\Depuzzle;

use App\Http\Controllers\Controller;
use App\Models\Depuzzle\Attempt;
use App\Models\Depuzzle\Campaign;
use App\Models\Depuzzle\GameSession;
use App\Models\Depuzzle\Lead;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CampaignController extends Controller
{
    public function resetSessions(Request $request)
    {
        $leads = Lead::count();
        $attempts = Attempt::count();
        $sessions = GameSession::count();

        Lead::query()->delete();
        Attempt::query()->delete();
        GameSession::query()->delete();

        return back()->with('success',
            "Cleared {$sessions} sessions, {$attempts} attempts, and {$leads} leads."
        );
    }

    public function index()
    {
        $campaigns = Campaign::withCount(['pieces', 'sessions'])->orderByDesc('id')->paginate(20);
        return view('dashboard.depuzzle.campaigns.index', compact('campaigns'));
    }

    public function create()
    {
        return view('dashboard.depuzzle.campaigns.create');
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        $data['name'] = $data['name_en'];
        $data['slug'] = $this->uniqueSlug($data['name_en']);
        $campaign = Campaign::create($data);

        return redirect()
            ->route('dashboard.depuzzle.campaigns.edit', $campaign)
            ->with('success', 'Campaign created. Now add 3 pieces.');
    }

    public function edit(Campaign $campaign)
    {
        $campaign->load('pieces');
        return view('dashboard.depuzzle.campaigns.edit', compact('campaign'));
    }

    public function update(Request $request, Campaign $campaign)
    {
        $data = $this->validateData($request);
        $data['name'] = $data['name_en'];
        $campaign->update($data);

        return redirect()
            ->route('dashboard.depuzzle.campaigns.edit', $campaign)
            ->with('success', 'Campaign updated.');
    }

    public function destroy(Campaign $campaign)
    {
        $campaign->delete();
        return redirect()
            ->route('dashboard.depuzzle.campaigns.index')
            ->with('success', 'Campaign deleted.');
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'name_en'      => ['required', 'string', 'min:2', 'max:120'],
            'name_ar'      => ['required', 'string', 'min:2', 'max:120'],
            'max_attempts' => ['required', 'integer', 'min:1', 'max:10'],
            'is_active'    => ['sometimes', 'boolean'],
            'starts_at'    => ['nullable', 'date'],
            'ends_at'      => ['nullable', 'date', 'after_or_equal:starts_at'],
        ]) + ['is_active' => (bool) $request->input('is_active', false)];
    }

    private function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'campaign';
        $slug = $base;
        $i = 1;
        while (Campaign::where('slug', $slug)->exists()) {
            $slug = $base . '-' . (++$i);
        }
        return $slug;
    }
}
