<?php

namespace App\Http\Controllers\Frontend\Depuzzle;

use App\Http\Controllers\Controller;
use App\Models\Depuzzle\Campaign;
use App\Services\Depuzzle\GameService;
use Illuminate\Http\Request;
use Throwable;

class PageController extends Controller
{
    public function __construct(private readonly GameService $game) {}

    public function index(Request $request)
    {
        // Locale is already resolved by LocaleMiddleware from the URL prefix.
        // Forcing 'ar' here used to render the English /depuzzle route in Arabic
        // and produced a broken language-switch link (/uzzle).
        $campaign = Campaign::currentlyActive();
        $initialState = null;

        if ($campaign) {
            try {
                $session = $this->game->getOrCreateSession($request);
                $initialState = $this->game->buildStatePayload($session);
            } catch (Throwable $e) {
                report($e);
                $initialState = null;
            }
        }

        return view('frontend.depuzzle.play', [
            'campaign'     => $campaign,
            'initialState' => $initialState,
        ]);
    }
}
