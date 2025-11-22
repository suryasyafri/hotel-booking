<?php

namespace App\Http\Controllers;

use App\Models\PromoSubscriber;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PromoController extends Controller
{
    // Tampilkan form
    public function showForm()
    {
        return view('pages.promo_register');
    }

    // Proses submit form
    public function submit(Request $request)
    {
        $validated = $request->validate([
            'full_name'         => ['required', 'string', 'max:100'],
            'email'             => [
                'required',
                'email',
                'max:150',
                Rule::unique('promo_subscribers', 'email'),
            ],
            'phone'             => ['nullable', 'string', 'max:30'],
            'preferred_channel' => ['required', Rule::in(['email', 'whatsapp', 'both'])],
            'accepts_promo'     => ['accepted'], // harus dicentang
        ], [
            'accepts_promo.accepted' => 'Anda harus menyetujui untuk menerima informasi promo.',
            'email.unique'           => 'Email ini sudah terdaftar dalam daftar promo.',
        ]);

        PromoSubscriber::create([
            'full_name'         => $validated['full_name'],
            'email'             => $validated['email'],
            'phone'             => $validated['phone'] ?? null,
            'preferred_channel' => $validated['preferred_channel'],
            'accepts_promo'     => true,
            'is_active'         => true,
            'source'            => 'website_form',
        ]);

        return redirect()
            ->route('promo.register')
            ->with('success', 'Terima kasih! Anda berhasil terdaftar untuk menerima promo & penawaran spesial.');
    }
}
