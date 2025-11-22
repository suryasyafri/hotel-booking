<?php

namespace App\Http\Controllers;

use App\Models\RoomType;
use Carbon\Carbon;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    // Daftar semua tipe kamar
    public function index()
    {
        $today = Carbon::today()->toDateString();

        $roomTypes = RoomType::with([
                'packages' => function ($q) use ($today) {
                    $q->where('is_active', true)
                      ->where(function ($qq) use ($today) {
                          $qq->whereNull('valid_from')
                             ->orWhere('valid_from', '<=', $today);
                      })
                      ->where(function ($qq) use ($today) {
                          $qq->whereNull('valid_until')
                             ->orWhere('valid_until', '>=', $today);
                      });
                },
                'galleryCategories.activeItems' => function ($q) {
                    $q->where('is_active', true);
                },
            ])
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('rooms.index', compact('roomTypes'));
    }

    // Detail satu tipe kamar
    public function show(int $id)
    {
        $today = Carbon::today()->toDateString();

        $roomType = RoomType::with([
                'packages' => function ($q) use ($today) {
                    $q->where('is_active', true)
                      ->where(function ($qq) use ($today) {
                          $qq->whereNull('valid_from')
                             ->orWhere('valid_from', '<=', $today);
                      })
                      ->where(function ($qq) use ($today) {
                          $qq->whereNull('valid_until')
                             ->orWhere('valid_until', '>=', $today);
                      })
                      ->orderBy('selling_price_total');
                },
                'galleryCategories.activeItems' => function ($q) {
                    $q->where('is_active', true);
                },
                'galleryItems' => function ($q) {
                    $q->where('is_active', true);
                },
            ])
            ->where('is_active', true)
            ->findOrFail($id);

        return view('rooms.show', compact('roomType'));
    }

    public function home(Request $request)
    {
        // Ambil beberapa tipe kamar aktif untuk ditampilkan di homepage
        $featuredRoomTypes = RoomType::where('is_active', true)
            ->with(['packages' => function ($q) {
                $q->where('is_active', true)
                  ->orderBy('selling_price_total', 'asc');
            }])
            ->orderBy('id', 'asc')
            ->take(3)
            ->get();

        // Default nilai form (kalau user datang dari hasil booking/search sebelumnya)
        $checkIn  = $request->query('check_in');
        $checkOut = $request->query('check_out');
        $guests   = $request->query('guests', 1);

        return view('home', compact(
            'featuredRoomTypes',
            'checkIn',
            'checkOut',
            'guests'
        ));
    }
}
