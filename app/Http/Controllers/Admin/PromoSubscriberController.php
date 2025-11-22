<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PromoSubscriber;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PromoSubscriberController extends Controller
{
    public function index(Request $request)
    {
        // Validasi input filter
        $request->validate([
            'q'       => ['nullable', 'string', 'max:100'],
            'channel' => ['nullable', Rule::in(['email', 'whatsapp', 'both'])],
            'status'  => ['nullable', Rule::in(['active', 'inactive'])],
        ]);

        $q       = $request->input('q');
        $channel = $request->input('channel');
        $status  = $request->input('status');

        $subscribers = PromoSubscriber::query()
            ->latest()
            ->when($q, function ($query, $q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('full_name', 'like', "%{$q}%")
                        ->orWhere('email', 'like', "%{$q}%")
                        ->orWhere('phone', 'like', "%{$q}%");
                });
            })
            ->when($channel, function ($query, $channel) {
                $query->where('preferred_channel', $channel);
            })
            ->when($status, function ($query, $status) {
                if ($status === 'active') {
                    $query->where('is_active', true)
                        ->where('accepts_promo', true);
                } else {
                    // inactive = salah satu false
                    $query->where(function ($q) {
                        $q->where('is_active', false)
                        ->orWhere('accepts_promo', false);
                    });
                }
            })
            ->paginate(20)
            ->withQueryString(); // supaya q/channel/status ikut di pagination

        return view('admin.promo_subscribers.index', compact(
            'subscribers',
            'q',
            'channel',
            'status'
        ));
    }


    public function export(Request $request)
    {
        // Sama seperti index: pakai filter yang sama
        $request->validate([
            'q'       => ['nullable', 'string', 'max:100'],
            'channel' => ['nullable', Rule::in(['email', 'whatsapp', 'both'])],
            'status'  => ['nullable', Rule::in(['active', 'inactive'])],
        ]);

        $q       = $request->input('q');
        $channel = $request->input('channel');
        $status  = $request->input('status');

        $fileName = 'promo_subscribers_' . now()->format('Ymd_His') . '.csv';

        $query = PromoSubscriber::query()
            ->latest()
            ->when($q, function ($query, $q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('full_name', 'like', "%{$q}%")
                        ->orWhere('email', 'like', "%{$q}%")
                        ->orWhere('phone', 'like', "%{$q}%");
                });
            })
            ->when($channel, function ($query, $channel) {
                $query->where('preferred_channel', $channel);
            })
            ->when($status, function ($query, $status) {
                if ($status === 'active') {
                    $query->where('is_active', true)
                        ->where('accepts_promo', true);
                } else {
                    $query->where(function ($q) {
                        $q->where('is_active', false)
                        ->orWhere('accepts_promo', false);
                    });
                }
            });

        $callback = function () use ($query) {
            $handle = fopen('php://output', 'w');

            // Header kolom CSV
            fputcsv($handle, [
                'Full Name',
                'Email',
                'Phone',
                'Preferred Channel',
                'Is Active',
                'Accepts Promo',
                'Source',
                'Created At',
            ]);

            // Stream per chunk biar irit memori
            $query->chunk(500, function ($subscribers) use ($handle) {
                foreach ($subscribers as $sub) {
                    fputcsv($handle, [
                        $sub->full_name,
                        $sub->email,
                        $sub->phone,
                        $sub->preferred_channel,
                        $sub->is_active ? 1 : 0,
                        $sub->accepts_promo ? 1 : 0,
                        $sub->source,
                        optional($sub->created_at)->format('Y-m-d H:i:s'),
                    ]);
                }
            });

            fclose($handle);
        };

        return response()->streamDownload($callback, $fileName, [
            'Content-Type' => 'text/csv',
        ]);
    }


    public function toggle(PromoSubscriber $subscriber)
    {
        $subscriber->update([
            'is_active' => ! $subscriber->is_active,
            'accepts_promo' => ! $subscriber->is_active,
        ]);

        return back()->with('success', 'Status promo tamu berhasil diperbarui.');
    }
}
