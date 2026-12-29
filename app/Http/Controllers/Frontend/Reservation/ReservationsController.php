<?php

namespace App\Http\Controllers\Frontend\Reservation;

use App\Http\Controllers\Controller;
use App\Support\SiteParts;
use App\Http\Requests\Reservations\ReservationsRequest;
use App\Models\Hotel;
use App\Repositories\Reservations\ReservationsRepository;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class ReservationsController extends Controller
{
    /**
     * Add new reservation
     *
     * @param ReservationsRequest $request
     *
     * @return Application|Factory|View|\Illuminate\Foundation\Application|RedirectResponse
     */
    public function store(ReservationsRequest $request)
    {
        if( !app(ReservationsRepository::class)->create( $request->validated() ) )
            return redirect()->back()->with('error', SiteParts::message('error'));

        return redirect()->back()->with('success', SiteParts::message('success'));
    }
}
