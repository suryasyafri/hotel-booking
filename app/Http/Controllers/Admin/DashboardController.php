<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today()->toDateString();

        // Statistik sederhana
        $totalReservationsToday = Reservation::whereDate('created_at', $today)->count();
        $arrivalToday           = Reservation::whereDate('check_in_date', $today)->count();
        $inHouseToday           = Reservation::where('status_reservation', 'checked_in')
            ->whereDate('check_in_date', '<=', $today)
            ->whereDate('check_out_date', '>', $today)
            ->count();
        $unpaidCount            = Reservation::where('payment_status', 'unpaid')->count();

        return view('admin.dashboard', compact(
            'today',
            'totalReservationsToday',
            'arrivalToday',
            'inHouseToday',
            'unpaidCount'
        ));
    }
}
