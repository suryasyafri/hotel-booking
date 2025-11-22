<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReportController extends Controller
{
    /**
     * Laporan harian:
     * - Kedatangan (Arrivals)
     * - Keberangkatan (Departures)
     * - In House (tamu yang sedang menginap)
     */
    public function daily(Request $request)
    {
        $date = $request->input('date')
            ? Carbon::parse($request->input('date'))->startOfDay()
            : Carbon::today();

        $dateStr = $date->toDateString();

        // Status yang dianggap "aktif" (bukan batal / no show)
        $activeStatuses = ['pending', 'confirmed', 'checked_in', 'checked_out'];

        $baseQuery = Reservation::with(['guest', 'roomType', 'package'])
            ->whereIn('status_reservation', $activeStatuses);

        // Kedatangan hari ini
        $arrivals = (clone $baseQuery)
            ->whereDate('check_in_date', $dateStr)
            ->orderBy('check_in_date')
            ->get();

        // Keberangkatan hari ini
        $departures = (clone $baseQuery)
            ->whereDate('check_out_date', $dateStr)
            ->orderBy('check_out_date')
            ->get();

        // In house = sudah check-in (atau confirmed) dan belum check-out
        $inHouse = (clone $baseQuery)
            ->whereDate('check_in_date', '<=', $dateStr)
            ->whereDate('check_out_date', '>', $dateStr)
            ->get();

        // Ringkasan angka
        $summary = [
            'arrivals_count'   => $arrivals->count(),
            'departures_count' => $departures->count(),
            'inhouse_count'    => $inHouse->count(),
        ];

        return view('admin.reports.daily', [
            'date'     => $date,
            'arrivals' => $arrivals,
            'departures' => $departures,
            'inHouse'  => $inHouse,
            'summary'  => $summary,
        ]);
    }
}
