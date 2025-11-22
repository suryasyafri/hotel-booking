<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HotelSetting;
use App\Models\RoomType;
use App\Models\RoomTypePackage;
use Illuminate\Http\Request;

use Carbon\Carbon;
use Carbon\CarbonPeriod;

class RoomTypePackageController extends Controller
{
    public function index(int $roomType)
    {
        $roomType = RoomType::findOrFail($roomType);

        $packages = RoomTypePackage::where('room_type_id', $roomType->id)
            ->orderBy('name')
            ->get();

        return view('admin.room_types.packages.index', compact('roomType', 'packages'));
    }

    // Form tambah paket dari menu "Paket Kamar"
    public function createGlobal()
    {
        $roomTypes = RoomType::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('admin.packages.create', compact('roomTypes'));
    }

    // Simpan paket baru dari form global
    public function storeGlobal(Request $request)
    {
        $data = $request->validate([
            'room_type_id'        => ['required', 'exists:room_types,id'],
            'name'                => ['required', 'string', 'max:255'],
            'description'         => ['nullable', 'string'],
            'includes_breakfast'  => ['nullable', 'boolean'],
            'publish_price_total' => ['required', 'numeric', 'min:0'],
            'selling_price_total' => ['required', 'numeric', 'min:0'],
            'promo_label'         => ['nullable', 'string', 'max:255'],
            'min_nights'          => ['nullable', 'integer', 'min:1'],
            'max_nights'          => ['nullable', 'integer', 'min:1'],
            'valid_from'          => ['nullable', 'date'],
            'valid_until'         => ['nullable', 'date', 'after_or_equal:valid_from'],
            'is_active'           => ['nullable', 'boolean'],
        ]);

        $roomType = RoomType::findOrFail($data['room_type_id']);

        // Ambil VAT + service dari hotel_settings untuk hitung base_price_total
        $taxPercent     = (float) HotelSetting::get('tax_percent', 0);
        $servicePercent = (float) HotelSetting::get('service_charge_percent', 0);

        $finalNett       = (float) $data['selling_price_total']; // harga nett per malam (input FO)
        $combinedPercent = $taxPercent + $servicePercent;

        if ($combinedPercent > 0) {
            $basePrice = round($finalNett / (1 + $combinedPercent / 100), 2);
        } else {
            $basePrice = $finalNett;
        }

        // Generate kode unik paket per room_type (misal: SUP_1, SUP_2, dst.)
        $baseCode = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $roomType->name), 0, 3));
        if ($baseCode === '') {
            $baseCode = 'PKG';
        }

        $code = $baseCode;
        $i    = 1;
        while (
            RoomTypePackage::where('room_type_id', $roomType->id)
                ->where('code', $code)
                ->exists()
        ) {
            $code = $baseCode . '_' . $i;
            $i++;
        }

        $package = new RoomTypePackage();
        $package->room_type_id        = $roomType->id;
        $package->code                = $code;
        $package->name                = $data['name'];
        $package->description         = $data['description'] ?? null;
        $package->includes_breakfast  = !empty($data['includes_breakfast']);
        $package->publish_price_total = $data['publish_price_total'];
        $package->selling_price_total = $finalNett;
        $package->base_price_total    = $basePrice;
        $package->promo_label         = $data['promo_label'] ?? null;
        $package->min_nights          = $data['min_nights'] ?? null;
        $package->max_nights          = $data['max_nights'] ?? null;
        $package->valid_from          = $data['valid_from'] ?: null;
        $package->valid_until         = $data['valid_until'] ?: null;
        $package->is_active           = !empty($data['is_active']);
        $package->save();

        return redirect()
            ->route('admin.packages.index')
            ->with('success', 'Paket kamar baru berhasil ditambahkan.');
    }

    public function create(int $roomType)
    {
        $roomType = RoomType::findOrFail($roomType);

        return view('admin.room_types.packages.create', compact('roomType'));
    }

    public function store(int $roomType, Request $request)
    {
        $roomType = RoomType::findOrFail($roomType);

        $data = $request->validate([
            'name'                => ['required', 'string', 'max:150'],
            'description'         => ['nullable', 'string'],
            'includes_breakfast'  => ['nullable', 'boolean'],
            'publish_price_total' => ['required', 'numeric', 'min:0'],
            'selling_price_total' => ['required', 'numeric', 'min:0'],
            'promo_label'         => ['nullable', 'string', 'max:100'],
            'min_nights'          => ['nullable', 'integer', 'min:1'],
            'max_nights'          => ['nullable', 'integer', 'min:1'],
            'valid_from'          => ['nullable', 'date'],
            'valid_until'         => ['nullable', 'date', 'after_or_equal:valid_from'], // <-- di sini
            'is_active'           => ['nullable', 'boolean'],
        ]);

        $data['room_type_id']       = $roomType->id;
        $data['includes_breakfast'] = $request->boolean('includes_breakfast');
        $data['is_active']          = $request->boolean('is_active');

        // Hitung base_price_total dari selling_price_total berdasarkan VAT + service
        $taxPercent     = (float) HotelSetting::get('tax_percent', 0);
        $servicePercent = (float) HotelSetting::get('service_charge_percent', 0);
        $combined       = $taxPercent + $servicePercent;

        if ($combined > 0) {
            $data['base_price_total'] = round($data['selling_price_total'] / (1 + $combined / 100), 2);
        } else {
            $data['base_price_total'] = $data['selling_price_total'];
        }

        RoomTypePackage::create($data);

        return redirect()->route('admin.room_types.packages.index', $roomType->id)
            ->with('success', 'Paket kamar berhasil ditambahkan.');
    }

    public function edit(int $roomType, int $id)
    {
        $roomType = RoomType::findOrFail($roomType);
        $package  = RoomTypePackage::where('room_type_id', $roomType->id)->findOrFail($id);

        return view('admin.room_types.packages.edit', compact('roomType', 'package'));
    }

    public function update(int $roomType, int $id, Request $request)
    {
        $roomType = RoomType::findOrFail($roomType);
        $package  = RoomTypePackage::where('room_type_id', $roomType->id)->findOrFail($id);

        $data = $request->validate([
            'name'                => ['required', 'string', 'max:150'],
            'description'         => ['nullable', 'string'],
            'includes_breakfast'  => ['nullable', 'boolean'],
            'publish_price_total' => ['required', 'numeric', 'min:0'],
            'selling_price_total' => ['required', 'numeric', 'min:0'],
            'promo_label'         => ['nullable', 'string', 'max:100'],
            'min_nights'          => ['nullable', 'integer', 'min:1'],
            'max_nights'          => ['nullable', 'integer', 'min:1'],
            'valid_from'          => ['nullable', 'date'],
            'valid_until'         => ['nullable', 'date', 'after_or_equal:valid_from'], // <-- di sini
            'is_active'           => ['nullable', 'boolean'],
        ]);

        $data['includes_breakfast'] = $request->boolean('includes_breakfast');
        $data['is_active']          = $request->boolean('is_active');

        $taxPercent     = (float) HotelSetting::get('tax_percent', 0);
        $servicePercent = (float) HotelSetting::get('service_charge_percent', 0);
        $combined       = $taxPercent + $servicePercent;

        if ($combined > 0) {
            $data['base_price_total'] = round($data['selling_price_total'] / (1 + $combined / 100), 2);
        } else {
            $data['base_price_total'] = $data['selling_price_total'];
        }

        $package->update($data);

        return redirect()->route('admin.room_types.packages.index', $roomType->id)
            ->with('success', 'Paket kamar berhasil diperbarui.');
    }

    public function destroy(int $roomType, int $id)
    {
        $roomType = RoomType::findOrFail($roomType);
        $package  = RoomTypePackage::where('room_type_id', $roomType->id)->findOrFail($id);

        $package->delete();

        return redirect()->route('admin.room_types.packages.index', $roomType->id)
            ->with('success', 'Paket kamar dihapus.');
    }

    public function chooseRoomType()
    {
        // Ambil semua tipe kamar untuk ditampilkan sebagai list
        $roomTypes = RoomType::orderBy('name')->get();

        return view('admin.packages.index', compact('roomTypes'));
    }

    public function overview(Request $request)
    {
        $today = Carbon::today();

        // Untuk filter dropdown
        $roomTypes = RoomType::orderBy('name')->get();

        $query = RoomTypePackage::with('roomType');

        // Filter: status paket (current / all / inactive / expired)
        $status = $request->get('status', 'current'); // default: hanya paket yang sedang berjalan

        if ($status === 'current') {
            // Paket aktif & periode tanggal mencakup hari ini
            $query->where('is_active', true)
                ->where(function ($q) use ($today) {
                    $q->whereNull('valid_from')
                    ->orWhere('valid_from', '<=', $today);
                })
                ->where(function ($q) use ($today) {
                    $q->whereNull('valid_until')
                    ->orWhere('valid_until', '>=', $today);
                });
        } elseif ($status === 'inactive') {
            $query->where('is_active', false);
        } elseif ($status === 'expired') {
            $query->where('is_active', true)
                ->whereNotNull('valid_until')
                ->where('valid_until', '<', $today);
        }
        // kalau status = all → tidak ditambah filter

        // Filter tipe kamar (opsional)
        if ($request->filled('room_type_id')) {
            $query->where('room_type_id', $request->room_type_id);
        }

        // Filter include breakfast (opsional)
        if ($request->filled('includes_breakfast')) {
            if ($request->includes_breakfast === 'yes') {
                $query->where('includes_breakfast', true);
            } elseif ($request->includes_breakfast === 'no') {
                $query->where('includes_breakfast', false);
            }
        }

        $packages = $query
            ->orderBy('room_type_id')
            ->orderBy('selling_price_total')
            ->paginate(25)
            ->withQueryString();

        return view('admin.packages.index', compact(
            'packages',
            'roomTypes',
            'today',
            'status'
        ));
    }

    // List semua paket kamar (untuk menu sidebar "Paket Kamar")
    public function indexAll(Request $request)
    {
        // Ambil filter basic dulu
        $query = RoomTypePackage::with('roomType')
            ->orderBy('room_type_id')
            ->orderBy('name');

        // Filter: tipe kamar
        if ($request->filled('room_type_id')) {
            $query->where('room_type_id', $request->room_type_id);
        }

        // Filter: include breakfast
        if ($request->filled('includes_breakfast')) {
            if ($request->includes_breakfast === '1') {
                $query->where('includes_breakfast', true);
            } elseif ($request->includes_breakfast === '0') {
                $query->where('includes_breakfast', false);
            }
        }

        // Filter: aktif / nonaktif
        if ($request->filled('active')) {
            if ($request->active === '1') {
                $query->where('is_active', true);
            } elseif ($request->active === '0') {
                $query->where('is_active', false);
            }
        }

        // Pencarian nama paket / deskripsi
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'LIKE', "%{$q}%")
                    ->orWhere('description', 'LIKE', "%{$q}%");
            });
        }

        // Ambil semua paket yang memenuhi filter di atas
        $packages = $query->get();

        $roomTypes = RoomType::orderBy('name')->get();
        $today     = Carbon::today();

        // --------------------------
        //  STATUS PERIODE PAKET
        // --------------------------
        // status: current, upcoming, ended
        $getStatus = function (RoomTypePackage $pkg) use ($today) {
            $from  = $pkg->valid_from;
            $until = $pkg->valid_until;

            // Tanpa valid_from & valid_until -> anggap selalu "current"
            if (!$from && !$until) {
                return 'current';
            }

            // Kalau ada tanggal berakhir dan sudah lewat -> ended
            if ($until && $until->lt($today)) {
                return 'ended';
            }

            // Kalau ada tanggal mulai dan masih di masa depan -> upcoming
            if ($from && $from->gt($today)) {
                return 'upcoming';
            }

            // Selain itu (sudah mulai dan belum lewat) -> current
            return 'current';
        };

        // Filter status periode dari request (default: current)
        $periodFilter = $request->input('period', 'current'); // current|upcoming|ended|all

        if ($periodFilter !== 'all') {
            $packages = $packages->filter(function ($pkg) use ($periodFilter, $getStatus) {
                return $getStatus($pkg) === $periodFilter;
            });
        }

        // Urutkan: current -> upcoming -> ended
        $orderMap = [
            'current'  => 1,
            'upcoming' => 2,
            'ended'    => 3,
        ];

        $packages = $packages
            ->sortBy(function ($pkg) use ($orderMap, $getStatus) {
                $status = $getStatus($pkg);
                $statusWeight = $orderMap[$status] ?? 4;

                // Di dalam grup status, paket aktif duluan
                $activeWeight = $pkg->is_active ? 0 : 1;

                // Sedikit tambahan: urut per room_type lalu nama
                return sprintf(
                    '%02d-%02d-%06d-%s',
                    $statusWeight,
                    $activeWeight,
                    $pkg->room_type_id,
                    $pkg->name
                );
            })
            ->values(); // reset index

        return view('admin.packages.index', compact('packages', 'roomTypes', 'periodFilter'));
    }

    /**
     * Toggle aktif/nonaktif paket (is_active).
     */
    public function toggleActive(int $roomTypeId, int $id)
    {
        $package = RoomTypePackage::where('room_type_id', $roomTypeId)->findOrFail($id);

        $package->is_active = ! $package->is_active;
        $package->save();

        return back()->with('success', 'Status paket berhasil diperbarui.');
    }

    /**
     * Duplikat paket untuk room type yang sama.
     */
    public function duplicate(int $roomTypeId, int $id)
    {
        $package = RoomTypePackage::where('room_type_id', $roomTypeId)->findOrFail($id);

        $copy = $package->replicate();

        // Ubah nama biar kelihatan ini hasil duplikat
        $copy->name = $package->name . ' (Copy)';

        // Default: nonaktif dulu, supaya FO edit dulu sebelum dipakai
        $copy->is_active = false;

        // === Generate kode baru yang unik per room_type ===
        $baseCode = $package->code ?: 'PKG';
        $newCode  = $baseCode;
        $counter  = 1;

        // selama masih ada kombinasi (room_type_id, code) yang sama → tambah suffix
        while (
            RoomTypePackage::where('room_type_id', $roomTypeId)
                ->where('code', $newCode)
                ->exists()
        ) {
            $newCode = $baseCode . '_' . $counter;
            $counter++;
        }

        $copy->code = $newCode;

        // (opsional) kalau mau reset masa berlaku promo:
        // $copy->valid_from  = null;
        // $copy->valid_until = null;

        $copy->save();

        return back()->with('success', 'Paket berhasil diduplikasi. Silakan edit sebelum diaktifkan.');
    }


}
