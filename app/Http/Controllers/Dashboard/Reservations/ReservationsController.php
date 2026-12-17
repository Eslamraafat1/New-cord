<?php

namespace App\Http\Controllers\Dashboard\Reservations;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Repositories\Reservations\ReservationsRepository;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Redirector;

class ReservationsController extends Controller
{
    protected $model;

    /**
     * ReservationsRepository
     *
     * @param ReservationsRepository $reservationsRepository
     */
    public function __construct(ReservationsRepository $reservationsRepository)
    {
        $this->model = $reservationsRepository;
    }

    /**
     * Display a listing of the reservations.
     *
     * @return Application|Factory|View
     */
    public function index()
    {
        # List reservations.
        $reservations = $this->model->get();

        return view('dashboard.reservations.index', compact('reservations'));
    }

    /**
     * Show the form for creating a new reservations.
     *
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param Request $request
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified reservations.
     *
     * @param Reservation $reservation
     *
     * @return Application|Factory|View
     */
    public function show(Reservation $reservation)
    {
        $this->model->update($reservation, ['show' => 2]);

        return view('dashboard.reservations.show', compact('reservation'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param  int  $id
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified reservation from storage.
     *
     * @param Reservation $reservation
     *
     * @return Application|RedirectResponse|Redirector
     */
    public function destroy(Reservation $reservation)
    {
        # delete reservations.
        if( !$this->model->delete($reservation) )
            return redirect()->back()->with('warning', __('messages.field_process'));

        return redirect()->route('reservations.index')->with('success', __('system.deleted'));
    }
}
