<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HotelSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HotelSettingController extends Controller
{
    /**
     * Helper untuk ambil value setting berdasarkan key.
     */
    protected function getSetting(string $key, $default = null)
    {
        $row = HotelSetting::where('key', $key)->first();
        return $row ? $row->value : $default;
    }

    /**
     * Helper untuk menyimpan setting (create/update).
     */
    protected function setSetting(string $key, $value): void
    {
        HotelSetting::updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );
    }

    /**
     * Form edit pengaturan hotel.
     */
    public function edit()
    {
        $settings = [
            'hotel_name'               => $this->getSetting('hotel_name', ''),
            'hotel_address'            => $this->getSetting('hotel_address', ''),
            'hotel_phone'              => $this->getSetting('hotel_phone', ''),
            'hotel_email_reservation'  => $this->getSetting('hotel_email_reservation', ''),
            'hotel_email_notification' => $this->getSetting('hotel_email_notification', ''),

            'tax_percent'              => $this->getSetting('tax_percent', 0),
            'service_charge_percent'   => $this->getSetting('service_charge_percent', 0),

            'hotel_logo_path'          => $this->getSetting('hotel_logo_path', null),
            'hotel_favicon_path'       => $this->getSetting('hotel_favicon_path', null),
        ];

        return view('admin.settings.hotel', compact('settings'));
    }

    /**
     * Proses simpan pengaturan hotel.
     */
    public function update(Request $request)
    {
        $data = $request->validate([
            'hotel_name'               => ['required', 'string', 'max:255'],
            'hotel_address'            => ['nullable', 'string', 'max:1000'],
            'hotel_phone'              => ['nullable', 'string', 'max:100'],
            'hotel_email_reservation'  => ['nullable', 'email', 'max:255'],
            'hotel_email_notification' => ['nullable', 'email', 'max:255'],

            'tax_percent'              => ['nullable', 'numeric', 'min:0', 'max:100'],
            'service_charge_percent'   => ['nullable', 'numeric', 'min:0', 'max:100'],

            'hotel_logo'               => ['nullable', 'image', 'max:2048'],    // 2MB
            'hotel_favicon'            => ['nullable', 'image', 'max:1024'],    // 1MB
        ]);

        // Simpan value teks/angka
        $this->setSetting('hotel_name', $data['hotel_name']);
        $this->setSetting('hotel_address', $data['hotel_address'] ?? '');
        $this->setSetting('hotel_phone', $data['hotel_phone'] ?? '');
        $this->setSetting('hotel_email_reservation', $data['hotel_email_reservation'] ?? '');
        $this->setSetting('hotel_email_notification', $data['hotel_email_notification'] ?? '');

        $this->setSetting('tax_percent', $data['tax_percent'] ?? 0);
        $this->setSetting('service_charge_percent', $data['service_charge_percent'] ?? 0);

        // Upload logo (opsional)
        if ($request->hasFile('hotel_logo')) {
            $path = $request->file('hotel_logo')->store('hotel/logo', 'public');
            $this->setSetting('hotel_logo_path', $path);
        }

        // Upload favicon (opsional)
        if ($request->hasFile('hotel_favicon')) {
            $path = $request->file('hotel_favicon')->store('hotel/favicon', 'public');
            $this->setSetting('hotel_favicon_path', $path);
        }

        return redirect()
            ->route('admin.settings.hotel.edit')
            ->with('success', 'Pengaturan hotel berhasil disimpan.');
    }
}
