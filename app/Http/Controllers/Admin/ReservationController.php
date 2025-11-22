<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\RoomTypeAllotment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReservationController extends Controller
{
    // List reservasi + filter
    public function index(Request $request)
    {
        $query = Reservation::with(['guest', 'roomType'])
            ->orderByDesc('created_at');

        // Filter status reservasi
        if ($request->filled('status')) {
            $query->where('status_reservation', $request->status);
        }

        // Filter status pembayaran
        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        // Filter tanggal check-in (dari)
        if ($request->filled('check_in_from')) {
            $query->whereDate('check_in_date', '>=', $request->check_in_from);
        }

        // Filter tanggal check-in (sampai)
        if ($request->filled('check_in_to')) {
            $query->whereDate('check_in_date', '<=', $request->check_in_to);
        }

        // Pencarian teks (kode reservasi / nama tamu / email)
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('reservation_code', 'LIKE', "%{$q}%")
                    ->orWhereHas('guest', function ($g) use ($q) {
                        $g->where('full_name', 'LIKE', "%{$q}%")
                          ->orWhere('email', 'LIKE', "%{$q}%");
                    });
            });
        }

        $reservations = $query->paginate(20)->withQueryString();

        $statusOptions = [
            'pending'     => 'Pending',
            'confirmed'   => 'Confirmed',
            'checked_in'  => 'Checked In',
            'checked_out' => 'Checked Out',
            'canceled'    => 'Canceled',
            'no_show'     => 'No Show',
        ];

        $paymentStatusOptions = [
            'unpaid'   => 'Unpaid',
            'pending'  => 'Pending',
            'paid'     => 'Paid',
            'failed'   => 'Failed',
            'refunded' => 'Refunded',
        ];

        return view('admin.reservations.index', compact(
            'reservations',
            'statusOptions',
            'paymentStatusOptions'
        ));
    }

    // Detail satu reservasi
    public function show(int $id)
    {
        $reservation = Reservation::with(['guest', 'roomType', 'package', 'dates'])
            ->findOrFail($id);

        $statusOptions = [
            'pending'     => 'Pending',
            'confirmed'   => 'Confirmed',
            'checked_in'  => 'Checked In',
            'checked_out' => 'Checked Out',
            'canceled'    => 'Canceled',
            'no_show'     => 'No Show',
        ];

        $paymentStatusOptions = [
            'unpaid'   => 'Unpaid',
            'pending'  => 'Pending',
            'paid'     => 'Paid',
            'failed'   => 'Failed',
            'refunded' => 'Refunded',
        ];

        return view('admin.reservations.show', compact(
            'reservation',
            'statusOptions',
            'paymentStatusOptions'
        ));
    }

    // Ubah status reservasi + adjust allotment kalau dibatalkan/no show
    public function updateStatus(int $id, Request $request)
    {
        $request->validate([
            'status_reservation' => 'required|in:pending,confirmed,checked_in,checked_out,canceled,no_show',
        ]);

        $newStatus = $request->status_reservation;

        $reservation = Reservation::with('dates')->findOrFail($id);
        $oldStatus   = $reservation->status_reservation;

        // jumlah kamar di reservasi ini (fallback 1 kalau null)
        $roomQty = max(1, (int) $reservation->room_quantity);

        // aturan transisi (sama seperti sebelumnya)
        $allowedTransitions = [
            'pending'     => ['pending', 'confirmed', 'checked_in', 'canceled', 'no_show'],
            'confirmed'   => ['confirmed', 'checked_in', 'canceled', 'no_show'],
            'checked_in'  => ['checked_in', 'checked_out'],
            'checked_out' => ['checked_out'],
            'canceled'    => ['canceled'],
            'no_show'     => ['no_show'],
        ];

        $statusLabels = [
            'pending'     => 'Pending',
            'confirmed'   => 'Confirmed',
            'checked_in'  => 'Checked In',
            'checked_out' => 'Checked Out',
            'canceled'    => 'Canceled',
            'no_show'     => 'No Show',
        ];

        if (
            !isset($allowedTransitions[$oldStatus]) ||
            !in_array($newStatus, $allowedTransitions[$oldStatus], true)
        ) {
            $oldLabel = $statusLabels[$oldStatus] ?? $oldStatus;
            $newLabel = $statusLabels[$newStatus] ?? $newStatus;

            return back()->with('error', 'Perubahan status dari "' . $oldLabel . '" ke "' . $newLabel . '" tidak diperbolehkan.');
        }

        DB::beginTransaction();

        try {
            // Kembalikan allotment kalau dari confirmed -> canceled/no_show
            if ($oldStatus === 'confirmed' && in_array($newStatus, ['canceled', 'no_show'], true)) {

                foreach ($reservation->dates as $resDate) {
                    $allotment = RoomTypeAllotment::where('room_type_id', $reservation->room_type_id)
                        ->whereDate('date', $resDate->date->toDateString())
                        ->lockForUpdate()
                        ->first();

                    if ($allotment && $allotment->allotment_sold > 0) {
                        // Kurangi sesuai jumlah kamar, tapi jangan lebih besar dari sold (aman untuk data lama)
                        $decrement = min($roomQty, $allotment->allotment_sold);
                        $allotment->allotment_sold -= $decrement;
                        $allotment->save();
                    }
                }
            }

            $reservation->status_reservation = $newStatus;
            $reservation->save();

            DB::commit();

            // ==== REDIRECT: balik ke frontdesk kalau asalnya dari frontdesk ====
            $from      = $request->input('from');
            $dateQuery = $request->input('date');

            if ($from === 'frontdesk') {
                $redirectUrl = route('admin.frontdesk.index', ['date' => $dateQuery]);
            } else {
                $redirectUrl = route('admin.reservations.show', $reservation->id);
            }

            return redirect($redirectUrl)->with('success', 'Status reservasi berhasil diperbarui.');

        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal memperbarui status reservasi.');
        }
    }

    // Ubah status pembayaran
    public function updatePaymentStatus(int $id, Request $request)
    {
        $request->validate([
            'payment_status' => 'required|in:unpaid,pending,paid,failed,refunded',
        ]);

        $newPay = $request->payment_status;

        $reservation = Reservation::findOrFail($id);

        $oldPay  = $reservation->payment_status ?: 'unpaid';
        $resStatus = $reservation->status_reservation ?: 'pending';

        $paymentTransitions = [
            'unpaid'   => ['unpaid', 'pending,', 'paid', 'failed'],
            'pending'  => ['pending', 'paid', 'failed'],
            'paid'     => ['paid', 'refunded'],
            'failed'   => ['failed', 'pending', 'paid'],
            'refunded' => ['refunded'],
        ];

        $paymentLabels = [
            'unpaid'   => 'Unpaid',
            'pending'  => 'Pending',
            'paid'     => 'Paid',
            'failed'   => 'Failed',
            'refunded' => 'Refunded',
        ];

        if (
            !isset($paymentTransitions[$oldPay]) ||
            !in_array($newPay, $paymentTransitions[$oldPay], true)
        ) {
            $oldLabel = $paymentLabels[$oldPay] ?? $oldPay;
            $newLabel = $paymentLabels[$newPay] ?? $newPay;

            return back()->with('error', 'Perubahan status pembayaran dari "' . $oldLabel . '" ke "' . $newLabel . '" tidak diperbolehkan.');
        }

        // aturan tambahan berdasar status reservasi
        if (in_array($resStatus, ['canceled', 'no_show']) && in_array($newPay, ['pending', 'paid'])) {
            return back()->with('error', 'Reservasi sudah dibatalkan / no-show. Gunakan status pembayaran "unpaid" atau "refunded".');
        }

        if ($resStatus === 'checked_out' && in_array($newPay, ['unpaid', 'pending', 'failed'])) {
            return back()->with('error', 'Reservasi sudah checked-out. Status pembayaran sebaiknya "paid" atau "refunded".');
        }

        $reservation->payment_status = $newPay;
        $reservation->save();

        // ==== REDIRECT: balik ke frontdesk kalau asalnya dari frontdesk ====
        $from = $request->input('from');
        $dateQuery = $request->input('date');

        if ($from === 'frontdesk') {
            $redirectUrl = route('admin.frontdesk.index', ['date' => $dateQuery]);
        } else {
            $redirectUrl = route('admin.reservations.show', $reservation->id);
        }

        return redirect($redirectUrl)->with('success', 'Status pembayaran berhasil diperbarui.');
    }


}
