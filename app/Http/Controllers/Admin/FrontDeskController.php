<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Carbon\Carbon;

class FrontDeskController extends Controller
{
    public function index(Request $request)
    {
        // Tanggal yang dipilih front desk (default: hari ini)
        $dateStr = $request->query('date');

        try {
            $date = $dateStr
                ? Carbon::parse($dateStr)->startOfDay()
                : Carbon::today();
        } catch (\Throwable $e) {
            $date = Carbon::today();
        }

        $dateString = $date->toDateString();

        // ARRIVALS (kedatangan hari ini): check_in = tanggal, status pending/confirmed
        $arrivals = Reservation::with(['guest', 'roomType'])
            ->whereDate('check_in_date', $dateString)
            ->whereIn('status_reservation', ['pending', 'confirmed'])
            ->orderBy('check_in_date')
            ->orderBy('created_at')
            ->get();

        // IN-HOUSE: status checked_in dan masih menginap di tanggal ini
        $inHouse = Reservation::with(['guest', 'roomType'])
            ->where('status_reservation', 'checked_in')
            ->whereDate('check_in_date', '<=', $dateString)
            ->whereDate('check_out_date', '>', $dateString)
            ->orderBy('check_in_date')
            ->get();

        // DEPARTURES (check-out hari ini): check_out = tanggal, status masih checked_in
        $departures = Reservation::with(['guest', 'roomType'])
            ->where('status_reservation', 'checked_in')
            ->whereDate('check_out_date', $dateString)
            ->orderBy('check_out_date')
            ->get();

        return view('admin.frontdesk.index', [
            'date'       => $date,
            'arrivals'   => $arrivals,
            'inHouse'    => $inHouse,
            'departures' => $departures,
        ]);
    }
}
