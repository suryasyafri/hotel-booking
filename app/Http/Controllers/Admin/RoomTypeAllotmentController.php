<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RoomType;
use App\Models\RoomTypeAllotment;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RoomTypeAllotmentController extends Controller
{
    public function index(int $roomType, Request $request)
    {
        $roomType = RoomType::findOrFail($roomType);

        $year  = (int) $request->query('year', Carbon::now()->year);
        $month = (int) $request->query('month', Carbon::now()->month);

        $start = Carbon::create($year, $month, 1);
        $end   = $start->copy()->endOfMonth();

        $allotments = RoomTypeAllotment::where('room_type_id', $roomType->id)
            ->whereBetween('date', [$start->toDateString(), $end->toDateString()])
            ->orderBy('date')
            ->get()
            ->keyBy(fn ($a) => $a->date->format('Y-m-d'));

        return view('admin.room_types.allotments.index', [
            'roomType'   => $roomType,
            'year'       => $year,
            'month'      => $month,
            'start'      => $start,
            'end'        => $end,
            'allotments' => $allotments,
        ]);
    }

    public function generate(int $roomTypeId, Request $request)
    {
        $request->validate([
            'date_from'       => 'required|date',
            'date_to'         => 'required|date|after_or_equal:date_from',
            'allotment_total' => 'required|integer|min:0',
        ]);

        $roomType = RoomType::findOrFail($roomTypeId);

        $from  = Carbon::parse($request->date_from)->startOfDay();
        $to    = Carbon::parse($request->date_to)->startOfDay();
        $today = Carbon::today();

        // 1) Kalau seluruh rentang di masa lalu -> tolak
        if ($to->lt($today)) {
            return back()->with('error', 'Tidak bisa membuat / mengubah allotment untuk tanggal yang sudah lewat.');
        }

        // 2) Kalau dari-nya melewati hari ini, geser ke hari ini
        if ($from->lt($today)) {
            $from = $today;
        }

        DB::beginTransaction();

        try {
            $period = CarbonPeriod::create($from, $to);

            foreach ($period as $date) {
                // Safety check: kalau masih ada tanggal lewat, skip
                if ($date->lt($today)) {
                    continue;
                }

                $allotment = RoomTypeAllotment::firstOrNew([
                    'room_type_id' => $roomType->id,
                    'date'         => $date->toDateString(),
                ]);

                $sold = $allotment->allotment_sold ?? 0;
                $newTotal = max($sold, (int) $request->allotment_total);

                $allotment->allotment_total = $newTotal;
                $allotment->save();
            }

            DB::commit();

            return back()->with('success', 'Allotment berhasil digenerate / diperbarui.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menyimpan allotment.');
        }
    }

    public function update(int $roomTypeId, int $id, Request $request)
    {
        $request->validate([
            'allotment_total' => 'required|integer|min:0',
        ]);

        $allotment = RoomTypeAllotment::where('room_type_id', $roomTypeId)
            ->findOrFail($id);

        $today = Carbon::today();

        // Kalau tanggal allotment sudah lewat -> tidak boleh diubah
        if ($allotment->date->lt($today)) {
            return back()->with('error', 'Allotment untuk tanggal yang sudah lewat tidak dapat diubah.');
        }

        $sold = $allotment->allotment_sold ?? 0;
        $newTotal = max($sold, (int) $request->allotment_total);

        $allotment->allotment_total = $newTotal;
        $allotment->save();

        return back()->with('success', 'Allotment berhasil diperbarui.');
    }

    public function chooseRoomType()
    {
        // Semua tipe kamar (bisa difilter aktif saja kalau mau)
        $roomTypes = RoomType::orderBy('name')->get();

        return view('admin.allotments.index', compact('roomTypes'));
    }
}
