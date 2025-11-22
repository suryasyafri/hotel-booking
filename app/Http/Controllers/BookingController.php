<?php

namespace App\Http\Controllers;

use App\Models\RoomType;
use App\Models\RoomTypeAllotment;
use App\Models\RoomTypePackage;
use App\Models\Guest;
use App\Models\Reservation;
use App\Models\ReservationDate;
use App\Models\HotelSetting;

use App\Mail\ReservationConfirmed;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;

use Carbon\Carbon;
use Carbon\CarbonPeriod;

use PDF; // alias Dompdf

class BookingController extends Controller
{
    // Langkah 1: form pilih tanggal
    public function index()
    {
        return view('booking.search');
    }

    // Langkah 2: hasil ketersediaan kamar
    public function search(Request $request)
    {
        $request->validate([
            'check_in'  => ['required', 'date'],
            'check_out' => ['required', 'date', 'after:check_in'],
            'guests'    => ['required', 'integer', 'min:1'],
        ]);

        $checkIn  = Carbon::parse($request->check_in)->startOfDay();
        $checkOut = Carbon::parse($request->check_out)->startOfDay();
        $nights   = $checkIn->diffInDays($checkOut);

        // Periode tanggal menginap (tiap malam)
        $period    = CarbonPeriod::create($checkIn, $checkOut->copy()->subDay());
        $lastNight = $checkOut->copy()->subDay();

        // Ambil room type + paket aktif yang (secara tanggal) mungkin cocok
        $roomTypes = RoomType::where('is_active', true)
            ->with(['packages' => function ($q) use ($checkIn, $lastNight) {
                $q->where('is_active', true)
                // valid_from <= tanggal check-in ATAU null
                ->where(function ($qq) use ($checkIn) {
                    $qq->whereNull('valid_from')
                        ->orWhereDate('valid_from', '<=', $checkIn->toDateString());
                })
                // valid_until >= malam terakhir ATAU null
                ->where(function ($qq) use ($lastNight) {
                    $qq->whereNull('valid_until')
                        ->orWhereDate('valid_until', '>=', $lastNight->toDateString());
                });
            }])
            ->get();

        $availableRoomTypes = [];

        foreach ($roomTypes as $roomType) {

            // 1) Cek allotment tiap tanggal
            $isAvailable = true;

            foreach ($period as $date) {
                $allotment = RoomTypeAllotment::where('room_type_id', $roomType->id)
                    ->whereDate('date', $date->toDateString())
                    ->first();

                // Kalau belum ada baris allotment → anggap 0
                if (!$allotment || ($allotment->allotment_total - $allotment->allotment_sold) < 1) {
                    $isAvailable = false;
                    break;
                }
            }

            if (! $isAvailable) {
                continue;
            }

            // 2) Filter paket berdasarkan min_nights / max_nights
            $validPackages = $roomType->packages->filter(function (RoomTypePackage $pkg) use ($nights) {
                if ($pkg->min_nights && $nights < $pkg->min_nights) {
                    return false;
                }
                if ($pkg->max_nights && $nights > $pkg->max_nights) {
                    return false;
                }
                return true;
            });

            if ($validPackages->count() > 0) {
                $availableRoomTypes[] = [
                    'room_type' => $roomType,
                    'packages'  => $validPackages,
                ];
            }
        }

        return view('booking.results', [
            'availableRoomTypes' => $availableRoomTypes,
            'checkIn'            => $checkIn->toDateString(),
            'checkOut'           => $checkOut->toDateString(),
            'nights'             => $nights,
            'guests'             => $request->guests,
        ]);
    }


    public function showBookingForm(Request $request)
    {
        $roomTypeId = $request->query('room_type_id');
        $packageId  = $request->query('package_id');
        $checkIn    = $request->query('check_in');
        $checkOut   = $request->query('check_out');

        $roomType       = null;
        $packages       = collect();
        $selectedPackage= null;
        $nights         = null;
        $totalPrice     = null;

        $checkInDate  = null;
        $checkOutDate = null;
        $lastNight    = null;

        // Hitung malam kalau tanggal lengkap & valid
        if ($checkIn && $checkOut) {
            try {
                $checkInDate  = Carbon::parse($checkIn)->startOfDay();
                $checkOutDate = Carbon::parse($checkOut)->startOfDay();

                if ($checkOutDate->lte($checkInDate)) {
                    // fallback: anggap tanggal tidak valid
                    $checkInDate = $checkOutDate = null;
                } else {
                    $nights   = $checkInDate->diffInDays($checkOutDate);
                    $lastNight= $checkOutDate->copy()->subDay();
                }
            } catch (\Throwable $e) {
                $checkInDate = $checkOutDate = null;
            }
        }

        if ($roomTypeId) {
            // Ambil tipe kamar + paket aktif
            $roomType = RoomType::with(['packages' => function ($q) {
                $q->where('is_active', true);
            }])->findOrFail($roomTypeId);

            $packages = $roomType->packages;

            // Jika tanggal menginap ada → filter paket yang masa berlakunya cocok
            if ($checkInDate && $checkOutDate && $lastNight) {
                $packages = $packages->filter(function (RoomTypePackage $pkg) use ($checkInDate, $lastNight, $nights) {

                    // Filter tanggal berlaku
                    if ($pkg->valid_from && $pkg->valid_from->gt($checkInDate)) {
                        return false;
                    }
                    if ($pkg->valid_until && $pkg->valid_until->lt($lastNight)) {
                        return false;
                    }

                    // Filter minimal / maksimal malam
                    if ($pkg->min_nights && $nights < $pkg->min_nights) {
                        return false;
                    }
                    if ($pkg->max_nights && $nights > $pkg->max_nights) {
                        return false;
                    }

                    return true;
                });

                // Kalau setelah difilter tidak ada paket → balikan pesan
                if ($packages->count() === 0) {
                    return redirect()
                        ->route('booking.index')
                        ->with('error', 'Maaf, tidak ada paket yang berlaku untuk tanggal menginap yang dipilih.');
                }
            }

            // Pilih paket
            if ($packageId) {
                $selectedPackage = $packages->firstWhere('id', (int) $packageId);
            }

            // Kalau tidak ada / tidak ketemu → pakai paket termurah dari list yang sudah difilter
            if (! $selectedPackage && $packages->count()) {
                $selectedPackage = $packages->sortBy('selling_price_total')->first();
            }
        }

        // Hitung total harga kalau ada paket + nights
        if ($selectedPackage && $nights) {
            $totalPrice = $nights * $selectedPackage->selling_price_total;
        }

        return view('booking.form', compact(
            'roomType',
            'packages',
            'selectedPackage',
            'checkIn',
            'checkOut',
            'nights',
            'totalPrice'
        ));
    }    

    public function submit(Request $request)
    {
        // Langsung gunakan logika lengkap yang sudah ada di processCheckout
        return $this->processCheckout($request);
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'package_id' => ['required', 'integer', 'exists:room_type_packages,id'],
            'check_in'   => ['required', 'date'],
            'check_out'  => ['required', 'date', 'after:check_in'],
            'guests'     => ['required', 'integer', 'min:1'],
        ]);

        $checkIn  = Carbon::parse($request->check_in);
        $checkOut = Carbon::parse($request->check_out);
        $nights   = $checkIn->diffInDays($checkOut);

        $package = RoomTypePackage::with('roomType')->findOrFail($request->package_id);
        $roomType = $package->roomType;

        return view('booking.checkout', [
            'package'   => $package,
            'roomType'  => $roomType,
            'checkIn'   => $checkIn,
            'checkOut'  => $checkOut,
            'nights'    => $nights,
            'guests'    => $request->guests,
        ]);
    }

    public function processCheckout(Request $request)
    {
        $request->validate([
            'package_id' => ['required', 'integer', 'exists:room_type_packages,id'],
            'check_in'   => ['required', 'date'],
            'check_out'  => ['required', 'date', 'after:check_in'],
            'guests'     => ['required', 'integer', 'min:1'],

            'full_name'  => ['required', 'string', 'max:150'],
            'phone'      => ['nullable', 'string', 'max:30'],
            'email'      => ['required', 'email', 'max:150'],
            'arrival_time' => ['nullable', 'string', 'max:20'],
            'special_request' => ['nullable', 'string', 'max:1000'],
            'bed_preference'  => ['nullable', 'in:no_preference,single_or_double,twin'],
        ]);

        $checkIn  = Carbon::parse($request->check_in)->startOfDay();
        $checkOut = Carbon::parse($request->check_out)->startOfDay();
        $nights   = $checkIn->diffInDays($checkOut);

        $package  = RoomTypePackage::with('roomType')->findOrFail($request->package_id);
        $roomType = $package->roomType;

        // ---------- CEK MASA BERLAKU PAKET + MIN/MAX NIGHTS ----------
        $lastNight = $checkOut->copy()->subDay();
        $from      = $package->valid_from;
        $until     = $package->valid_until;

        $periodError = null;

        // 1) Cek tanggal berlaku
        if ($from && $from->gt($checkIn)) {
            $periodError = 'Paket ini hanya berlaku untuk menginap mulai ' . $from->format('d-m-Y') . ' atau sesudahnya.';
        }

        if (! $periodError && $until && $until->lt($lastNight)) {
            $periodError = 'Paket ini sudah tidak berlaku untuk tanggal menginap yang dipilih.';
        }

        // 2) Cek minimal / maksimal malam
        if (! $periodError && $package->min_nights && $nights < $package->min_nights) {
            $periodError = 'Minimal lama menginap untuk paket ini adalah ' . $package->min_nights . ' malam.';
        }

        if (! $periodError && $package->max_nights && $nights > $package->max_nights) {
            $periodError = 'Maksimal lama menginap untuk paket ini adalah ' . $package->max_nights . ' malam.';
        }

        if ($periodError) {
            return back()->withErrors([
                'availability' => $periodError,
            ])->withInput();
        }

        // Periode tanggal menginap
        $period = CarbonPeriod::create($checkIn, $checkOut->copy()->subDay());

        // Konfigurasi pajak & service dari hotel_settings
        $taxPercent     = (float) HotelSetting::get('tax_percent', 0);
        $servicePercent = (float) HotelSetting::get('service_charge_percent', 0);

        $publishPerNight = $package->publish_price_total;
        $finalPerNight   = $package->selling_price_total; // nett per malam per kamar

        // Hitung base price per malam (sebelum pajak & service)
        $combinedPercent = $taxPercent + $servicePercent;
        if ($combinedPercent > 0) {
            $basePerNight = round($finalPerNight / (1 + $combinedPercent / 100), 2);
        } else {
            $basePerNight = $finalPerNight;
        }

        // JUMLAH KAMAR
        $roomQty = max(1, (int) $request->room_quantity);

        // Hitung total untuk semua kamar & semua malam
        $subtotal       = $basePerNight * $nights * $roomQty;
        $discountAmount = 0; // nanti kalau ada voucher bisa diisi

        $taxAmount     = round($basePerNight * $nights * $roomQty * $taxPercent / 100, 2);
        $serviceAmount = round($basePerNight * $nights * $roomQty * $servicePercent / 100, 2);

        // Total nett yang dibayar tamu
        $finalPrice = $finalPerNight * $nights * $roomQty;

        // Bed preference
        $bedPreference = 'no_preference';
        if ($roomType->allow_bed_preference && $request->bed_preference) {
            $bedPreference = $request->bed_preference;
        }

        // Untuk versi sekarang: semua tamu dianggap dewasa
        $adultCount = (int) $request->guests;
        $childCount = 0;

        DB::beginTransaction();

        try {
            // Cek allotment sekali lagi dengan room_quantity
            foreach ($period as $date) {
                $allotment = RoomTypeAllotment::where('room_type_id', $roomType->id)
                    ->whereDate('date', $date->toDateString())
                    ->lockForUpdate()
                    ->first();

                if (
                    ! $allotment ||
                    ($allotment->allotment_total - $allotment->allotment_sold) < $roomQty
                ) {
                    DB::rollBack();
                    return back()->withErrors([
                        'availability' => 'Maaf, jumlah kamar yang diminta tidak tersedia untuk tanggal yang dipilih. Silakan kurangi jumlah kamar atau pilih tanggal lain.',
                    ])->withInput();
                }
            }

            // Simpan guest
            $guest = Guest::create([
                'full_name' => $request->full_name,
                'phone'     => $request->phone,
                'email'     => $request->email,
                'id_number' => null,
                'address'   => null,
            ]);

            // Generate kode reservasi
            $reservationCode = 'RES-' . now()->format('YmdHis') . '-' . Str::upper(Str::random(4));

            // Simpan reservation (untuk semua kamar sekaligus, disimpan di room_quantity)
            $reservation = Reservation::create([
                'reservation_code' => $reservationCode,
                'locale'           => 'id',
                'user_id'          => null,
                'guest_id'         => $guest->id,
                'room_type_id'     => $roomType->id,
                'room_type_package_id' => $package->id,
                'room_quantity'    => $roomQty,

                'package_name_snapshot' => $package->name,

                'publish_price_per_night' => $publishPerNight,
                'base_price_per_night'    => $basePerNight,
                'final_price_per_night'   => $finalPerNight,

                'check_in_date' => $checkIn->toDateString(),
                'check_out_date'=> $checkOut->toDateString(),
                'nights'        => $nights,

                'adult_count'   => $adultCount,
                'child_count'   => $childCount,
                'bed_preference'=> $bedPreference,

                'subtotal'              => $subtotal,
                'discount_amount'       => $discountAmount,
                'tax_amount'            => $taxAmount,
                'service_charge_amount' => $serviceAmount,
                'final_price'           => $finalPrice,

                'status_reservation' => 'confirmed',
                'booking_source'     => 'website',

                'arrival_time'    => $request->arrival_time,
                'special_request' => $request->special_request,
                'internal_note'   => null,

                'payment_method'  => 'pay_at_hotel',
                'payment_status'  => 'unpaid',

                'hold_until'  => null,
                'proof_file'  => null,

                'client_ip'   => $request->ip(),
                'user_agent'  => $request->userAgent(),
            ]);

            // Simpan reservation_dates dan update allotment_sold berdasarkan jumlah kamar
            foreach ($period as $date) {
                ReservationDate::create([
                    'reservation_id' => $reservation->id,
                    'room_type_id'   => $roomType->id,
                    'date'           => $date->toDateString(),
                ]);

                $allotment = RoomTypeAllotment::where('room_type_id', $roomType->id)
                    ->whereDate('date', $date->toDateString())
                    ->lockForUpdate()
                    ->first();

                $allotment->allotment_sold += $roomQty;
                $allotment->save();
            }

            DB::commit();

            // Kirim email ke tamu & hotel (sudah ada di kode kamu tadi)
            try {
                if ($guest->email) {
                    Mail::to($guest->email)->send(new ReservationConfirmed($reservation));
                }

                $hotelNotificationEmail = HotelSetting::get('hotel_email_notification', null);
                if ($hotelNotificationEmail) {
                    Mail::to($hotelNotificationEmail)->send(new ReservationConfirmed($reservation));
                }
            } catch (\Throwable $mailException) {
                // abaikan error email untuk sementara
            }

            return redirect()->route('reservation.show', ['code' => $reservationCode]);

        } catch (\Throwable $e) {
            DB::rollBack();

            return back()->withErrors([
                'general' => 'Terjadi kesalahan saat menyimpan reservasi. Silakan coba lagi.',
            ])->withInput();
        }
    }


    public function showReservation(string $code)
    {
        $reservation = Reservation::with(['guest', 'roomType', 'package'])
            ->where('reservation_code', $code)
            ->firstOrFail();

        return view('booking.reservation_detail', [
            'reservation' => $reservation,
        ]);
    }

    public function downloadReservationPdf(string $code)
    {
        $reservation = Reservation::with(['guest', 'roomType', 'package'])
            ->where('reservation_code', $code)
            ->firstOrFail();

        $hotelName       = HotelSetting::get('hotel_name', 'Hotel');
        $hotelAddress    = HotelSetting::get('hotel_address', '');
        $hotelPhone      = HotelSetting::get('hotel_phone', '');
        $hotelEmail      = HotelSetting::get('hotel_email_reservation', '');
        $taxPercent      = (float) HotelSetting::get('tax_percent', 0);
        $servicePercent  = (float) HotelSetting::get('service_charge_percent', 0);
        $logoSettingPath = HotelSetting::get('hotel_logo_path', null); // contoh: "hotel_logo/logo.png"

        // Siapkan path absolut untuk Dompdf
        $logoPath = null;
        if ($logoSettingPath) {
            $candidate = public_path('storage/' . $logoSettingPath);

            if (file_exists($candidate)) {
                $logoPath = $candidate; // ini sudah ABSOLUTE path, langsung dipakai di <img src="">
            }
        }

        $pdf = PDF::loadView('booking.reservation_pdf', [
            'reservation'    => $reservation,
            'hotelName'      => $hotelName,
            'hotelAddress'   => $hotelAddress,
            'hotelPhone'     => $hotelPhone,
            'hotelEmail'     => $hotelEmail,
            'taxPercent'     => $taxPercent,
            'servicePercent' => $servicePercent,
            'logoPath'       => $logoPath,
        ]);

        $fileName = 'Reservation-' . $reservation->reservation_code . '.pdf';

        return $pdf->download($fileName);
    }



}
